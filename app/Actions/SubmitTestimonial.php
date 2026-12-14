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
use App\Notifications\TestimonialSubmitted;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Throwable;

/**
 * Share a testimonial about Monica. It starts pending and unpublished, records the agreement of its
 * author to publish exactly this text on the website, and emails every other active administrator
 * that it waits for review. Each user has one live testimonial: one waiting for its removal from
 * the website does not count, but it keeps the new one from being published.
 */
class SubmitTestimonial
{
    private TestimonialContent $content;

    private Testimonial $testimonial;

    public function __construct(
        private readonly User $user,
        private readonly string $displayName,
        private readonly string $body,
        private readonly ?string $website,
        private readonly ?UploadedFile $photo,
        private readonly bool $consent,
    ) {}

    public function execute(): Testimonial
    {
        $this->validate();
        $this->create();
        $this->log();
        $this->notify();

        return $this->testimonial;
    }

    private function validate(): void
    {
        if (! TestimonialAvailability::isEnabled()) {
            throw new TestimonialIsRefused(__('Testimonials are switched off on this instance.'));
        }

        if (! $this->consent) {
            throw new TestimonialIsRefused(__('Agree to the publication of your testimonial to share it.'));
        }

        $this->content = TestimonialContent::from($this->displayName, $this->body, $this->website);
    }

    private function create(): void
    {
        DB::transaction(function (): void {
            User::query()->whereKey($this->user->id)->lockForUpdate()->firstOrFail();

            $alreadyHasOne = Testimonial::query()
                ->where('user_id', $this->user->id)
                ->where('publication_status', '!=', TestimonialPublicationStatusEnum::RemovalRequested)
                ->exists();

            if ($alreadyHasOne) {
                throw new TestimonialIsRefused(__('You have already shared a testimonial. Edit it, or withdraw it to share another.'));
            }

            $this->testimonial = Testimonial::query()->create([
                'user_id' => $this->user->id,
                'display_name' => $this->content->displayName,
                'body' => $this->content->body,
                'website' => $this->content->website,
                'moderation_status' => TestimonialModerationStatusEnum::Pending,
                'publication_status' => TestimonialPublicationStatusEnum::Unpublished,
                'version' => 1,
                'consent_destination' => Testimonial::DESTINATION,
                'submitted_at' => now(),
                'consented_at' => now(),
            ]);

            if ($this->photo !== null) {
                $this->storePhoto();
            }

            TestimonialEvent::query()->create([
                'testimonial_id' => $this->testimonial->id,
                'kind' => TestimonialEventKindEnum::Submitted,
                'actor_name' => null,
            ]);
        });
    }

    private function storePhoto(): void
    {
        try {
            TestimonialPhotoWriter::store($this->testimonial, $this->photo);
        } catch (Throwable $exception) {
            throw new TestimonialIsRefused(__('The photo could not be read. Use a JPG, PNG or WebP image of at most 2 MB.'), 0, $exception);
        }
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::TestimonialSubmitted,
            parameters: ['destination' => Testimonial::DESTINATION],
            loggable: $this->testimonial,
        );
    }

    private function notify(): void
    {
        $administrators = TestimonialAvailability::administrators()
            ->reject(fn (User $administrator): bool => $administrator->id === $this->user->id);

        Notification::send($administrators, new TestimonialSubmitted(
            reference: $this->testimonial->reference,
            displayName: $this->content->displayName,
            body: $this->content->body,
            isResubmission: false,
            url: route('admin.testimonials.show', $this->testimonial),
        ));
    }
}
