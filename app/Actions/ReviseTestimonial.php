<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\TestimonialEventKindEnum;
use App\Enums\TestimonialModerationStatusEnum;
use App\Enums\TestimonialPublicationStatusEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\TestimonialIsRefused;
use App\Helpers\TestimonialAvailability;
use App\Helpers\TestimonialContent;
use App\Helpers\TestimonialPhotoWriter;
use App\Jobs\LogUserAction;
use App\Models\Testimonial;
use App\Models\TestimonialEvent;
use App\Models\User;
use App\Notifications\TestimonialRemovalRequested;
use App\Notifications\TestimonialSubmitted;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Edit a testimonial and send it for review again, with a new agreement for the new words. A
 * testimonial that was approved loses that approval. A published one stays on the website until an
 * administrator removes it, so it goes to the removal queue as it is and the edited words become a
 * new pending testimonial, which cannot be published before that removal is confirmed.
 */
class ReviseTestimonial
{
    private TestimonialContent $content;

    private Testimonial $revised;

    private ?string $previousPhotoPath = null;

    private bool $publishedVersionLeaves = false;

    public function __construct(
        private readonly User $user,
        private readonly Testimonial $testimonial,
        private readonly string $displayName,
        private readonly string $body,
        private readonly ?string $website,
        private readonly ?UploadedFile $photo,
        private readonly bool $removePhoto,
        private readonly bool $consent,
    ) {}

    public function execute(): Testimonial
    {
        $this->validate();
        $this->revise();
        $this->removePreviousPhoto();
        $this->log();
        $this->notify();

        return $this->revised;
    }

    private function validate(): void
    {
        $this->user->authorize('update', $this->testimonial);

        if (! $this->consent) {
            throw new TestimonialIsRefused(__('Agree to the publication of your testimonial to send it again.'));
        }

        $this->content = TestimonialContent::from($this->displayName, $this->body, $this->website);
    }

    private function revise(): void
    {
        DB::transaction(function (): void {
            User::query()->whereKey($this->user->id)->lockForUpdate()->firstOrFail();

            $current = Testimonial::query()->lockForUpdate()->findOrFail($this->testimonial->id);

            $this->user->authorize('update', $current);

            $this->publishedVersionLeaves = $current->isPublished();

            $this->revised = $this->publishedVersionLeaves
                ? $this->replacePublishedVersion($current)
                : $this->reviseInPlace($current);

            if ($this->photo !== null) {
                $this->storePhoto();
            } elseif ($this->removePhoto) {
                $this->previousPhotoPath = $this->revised->photo_path;
                $this->revised->update(['photo_disk' => null, 'photo_path' => null]);
            }

            TestimonialEvent::query()->create([
                'testimonial_id' => $this->revised->id,
                'kind' => TestimonialEventKindEnum::Resubmitted,
                'actor_name' => null,
            ]);
        });
    }

    private function reviseInPlace(Testimonial $current): Testimonial
    {
        $current->update([
            ...$this->words(),
            'moderation_status' => TestimonialModerationStatusEnum::Pending,
            'resubmitted_from' => $current->moderation_status === TestimonialModerationStatusEnum::Pending
                ? $current->resubmitted_from
                : $current->moderation_status,
            'rejection_reason' => null,
            'version' => $current->version + 1,
            ...$this->agreement(),
        ]);

        return $current;
    }

    private function replacePublishedVersion(Testimonial $published): Testimonial
    {
        $published->update([
            'publication_status' => TestimonialPublicationStatusEnum::RemovalRequested,
            'consent_revoked_at' => now(),
            'withdrawn_at' => now(),
        ]);

        TestimonialEvent::query()->create([
            'testimonial_id' => $published->id,
            'kind' => TestimonialEventKindEnum::Withdrawn,
            'actor_name' => null,
        ]);

        $revised = Testimonial::query()->create([
            'user_id' => $this->user->id,
            ...$this->words(),
            'moderation_status' => TestimonialModerationStatusEnum::Pending,
            'publication_status' => TestimonialPublicationStatusEnum::Unpublished,
            'resubmitted_from' => TestimonialModerationStatusEnum::Approved,
            'approved_at' => $published->approved_at,
            'version' => $published->version + 1,
            ...$this->agreement(),
        ]);

        $this->copyPhoto($published, $revised);

        return $revised;
    }

    private function copyPhoto(Testimonial $from, Testimonial $to): void
    {
        if (! $from->hasPhoto() || $this->photo !== null || $this->removePhoto) {
            return;
        }

        $disk = Storage::disk((string) $from->photo_disk);
        $path = Testimonial::directoryFor($to->uuid).'/'.basename((string) $from->photo_path);

        $disk->copy((string) $from->photo_path, $path);

        DB::afterRollBack(fn (): bool => $disk->delete($path));

        $to->update(['photo_disk' => $from->photo_disk, 'photo_path' => $path]);
    }

    private function storePhoto(): void
    {
        try {
            $this->previousPhotoPath = TestimonialPhotoWriter::store($this->revised, $this->photo);
        } catch (Throwable $exception) {
            throw new TestimonialIsRefused(__('The photo could not be read. Use a JPG, PNG or WebP image of at most 2 MB.'), 0, $exception);
        }
    }

    /** @return array{display_name: string, body: string, website: string|null} */
    private function words(): array
    {
        return [
            'display_name' => $this->content->displayName,
            'body' => $this->content->body,
            'website' => $this->content->website,
        ];
    }

    /** @return array<string, mixed> */
    private function agreement(): array
    {
        return [
            'consent_destination' => Testimonial::DESTINATION,
            'submitted_at' => now(),
            'consented_at' => now(),
            'consent_revoked_at' => null,
        ];
    }

    private function removePreviousPhoto(): void
    {
        if ($this->previousPhotoPath === null) {
            return;
        }

        try {
            Storage::disk((string) ($this->revised->photo_disk ?? $this->testimonial->photo_disk))->delete($this->previousPhotoPath);
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::TestimonialRevised,
            parameters: ['destination' => Testimonial::DESTINATION],
            loggable: $this->revised,
        );
    }

    private function notify(): void
    {
        $administrators = TestimonialAvailability::administrators()
            ->reject(fn (User $administrator): bool => $administrator->id === $this->user->id);

        Notification::send($administrators, new TestimonialSubmitted(
            reference: $this->revised->reference,
            displayName: $this->content->displayName,
            body: $this->content->body,
            isResubmission: true,
            url: route('admin.testimonials.show', $this->revised),
        ));

        if ($this->publishedVersionLeaves) {
            Notification::send($administrators, new TestimonialRemovalRequested(
                reference: $this->testimonial->reference,
                displayName: $this->testimonial->display_name,
                accountDeleted: false,
                url: route('admin.testimonials.index', ['view' => 'removals']),
            ));
        }
    }
}
