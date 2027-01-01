<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\MeasurementEnum;
use App\Enums\TestimonialPublicationStatusEnum;
use App\Exceptions\AccountDeletionFailed;
use App\Exceptions\ProviderUnreachable;
use App\Helpers\Measurement;
use App\Helpers\TestimonialAvailability;
use App\Models\Account;
use App\Models\AccountExport;
use App\Models\AccountImport;
use App\Models\File;
use App\Models\SupportAttachment;
use App\Models\Testimonial;
use App\Models\User;
use App\Notifications\TestimonialRemovalRequested;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\RefreshToken;
use Laravel\Pennant\Feature;
use RuntimeException;
use Stripe\Subscription as StripeSubscription;
use Throwable;

/**
 * Delete an account and everything under it, every file it wrote on any disk included. The person
 * owning it, and an administrator, both delete through here, so neither leaves behind what the other
 * removes.
 *
 * Every subscription Stripe still holds open is stopped there first, an unpaid or incomplete one
 * included, and the deletion is refused outright when Stripe does not answer: deleting anyway would
 * leave somebody being charged with no account to show them what for. The period already paid for is
 * not refunded, and the deletion warning says so. Stripe cannot be rolled back, so a subscription
 * stopped before a failed deletion stays stopped, and the next attempt finds it so.
 *
 * Everything in the database goes in one transaction, and the files on disk only after it has
 * committed, so a failed deletion changes nothing. The records that point at a template version, a
 * contact, an entity or a published listing version, and that the database refuses to orphan, are
 * removed first and in this order, because the cascade from the account removes both sides of those
 * links in an order MySQL does not promise.
 *
 * The testimonials of the person are the one thing that does not simply go with the account. An
 * unpublished one is deleted with its photo. A published one waits, with no link left to the
 * account, in the queue of the administrators until it is off the website.
 */
class DestroyAccount
{
    private ?User $user;

    public function __construct(
        private readonly Account $account,
        private readonly bool $byAdministrator = false,
    ) {}

    public function execute(): void
    {
        $this->user = $this->account->userIncludingDeleted;

        $this->stopTheSubscription();

        $directories = $this->directoriesHoldingFiles();
        $publishedTestimonials = $this->publishedTestimonials();

        $this->destroy();

        $this->notifyAboutTestimonials($publishedTestimonials);

        Measurement::count(MeasurementEnum::AccountDeleted, ['requested_by' => $this->byAdministrator ? 'administrator' : 'owner']);

        $this->removeFiles($directories);
    }

    private function stopTheSubscription(): void
    {
        $subscription = $this->account->subscription();

        if ($subscription === null) {
            return;
        }

        if ($subscription->ended()) {
            return;
        }

        if (in_array($subscription->stripe_status, [StripeSubscription::STATUS_CANCELED, StripeSubscription::STATUS_INCOMPLETE_EXPIRED], true)) {
            return;
        }

        try {
            $subscription->cancelNow();
        } catch (Exception $exception) {
            throw new ProviderUnreachable(__('We could not reach Stripe to stop your subscription, so nothing was deleted. Please try again in a moment.'), 0, $exception);
        }
    }

    /** @return list<array{disk: string, directory: string}> */
    private function directoriesHoldingFiles(): array
    {
        $accountDisks = File::query()
            ->where('account_id', $this->account->id)
            ->pluck('disk')
            ->merge(AccountExport::query()->where('account_id', $this->account->id)->pluck('disk'))
            ->merge(AccountImport::query()->where('account_id', $this->account->id)->pluck('disk'))
            ->unique();

        $supportDisks = SupportAttachment::query()
            ->where('account_id', $this->account->id)
            ->distinct()
            ->pluck('disk');

        $directories = [];

        foreach ($this->unpublishedTestimonials() as $testimonial) {
            $directories[] = ['disk' => (string) $testimonial->photo_disk, 'directory' => Testimonial::directoryFor($testimonial->uuid)];
        }

        foreach ($accountDisks as $disk) {
            $directories[] = ['disk' => (string) $disk, 'directory' => File::directoryFor($this->account->id, null)];
        }

        foreach ($supportDisks as $disk) {
            $directories[] = ['disk' => (string) $disk, 'directory' => SupportAttachment::directoryFor($this->account->id)];
        }

        return $directories;
    }

    /** @return Collection<int, Testimonial> */
    private function unpublishedTestimonials(): Collection
    {
        if ($this->user === null) {
            return new Collection;
        }

        return Testimonial::query()
            ->where('user_id', $this->user->id)
            ->where('publication_status', TestimonialPublicationStatusEnum::Unpublished)
            ->whereNotNull('photo_path')
            ->get();
    }

    private function destroy(): void
    {
        try {
            DB::transaction(function (): void {
                $this->settleTestimonials();

                DB::table('marketplace_installations')
                    ->whereIn('marketplace_listing_id', DB::table('marketplace_listings')->where('account_id', $this->account->id)->select('id'))
                    ->delete();

                foreach (['field_values', 'vault_default_templates', 'record_snapshots', 'contacts', 'entities'] as $table) {
                    DB::table($table)->where('account_id', $this->account->id)->delete();
                }

                if ($this->user !== null) {
                    RefreshToken::query()
                        ->whereIn('access_token_id', $this->user->oauthAccessTokens()->select('id'))
                        ->delete();

                    $this->user->tokens()->delete();
                }

                $this->destroySessions();
                Feature::for($this->account)->forget(Feature::stored());

                $this->account->delete();
            });
        } catch (Throwable $exception) {
            report($exception);

            throw new AccountDeletionFailed(__('Something went wrong, so nothing was deleted. Please try again in a moment.'), 0, $exception);
        }
    }

    /**
     * The testimonials on the website that nobody has asked to remove yet, which the administrators
     * have to be told about.
     *
     * @return Collection<int, Testimonial>
     */
    private function publishedTestimonials(): Collection
    {
        if ($this->user === null) {
            return new Collection;
        }

        return Testimonial::query()
            ->where('user_id', $this->user->id)
            ->where('publication_status', TestimonialPublicationStatusEnum::Published)
            ->get();
    }

    /**
     * Delete the testimonials that never reached the website, and hand the others to the
     * administrators with no link to this account left.
     */
    private function settleTestimonials(): void
    {
        if ($this->user === null) {
            return;
        }

        Testimonial::query()
            ->where('user_id', $this->user->id)
            ->where('publication_status', TestimonialPublicationStatusEnum::Unpublished)
            ->delete();

        foreach (Testimonial::query()->where('user_id', $this->user->id)->get() as $testimonial) {
            $testimonial->update([
                'user_id' => null,
                'publication_status' => TestimonialPublicationStatusEnum::RemovalRequested,
                'consent_revoked_at' => $testimonial->consent_revoked_at ?? now(),
                'withdrawn_at' => $testimonial->withdrawn_at ?? now(),
                'author_deleted_at' => now(),
            ]);
        }
    }

    /** @param  Collection<int, Testimonial>  $testimonials */
    private function notifyAboutTestimonials(Collection $testimonials): void
    {
        foreach ($testimonials as $testimonial) {
            Notification::send(TestimonialAvailability::administrators(), new TestimonialRemovalRequested(
                reference: $testimonial->reference,
                displayName: $testimonial->display_name,
                accountDeleted: true,
                url: route('admin.testimonials.index', ['view' => 'removals']),
            ));
        }
    }

    private function destroySessions(): void
    {
        if ($this->user === null || config('session.driver') !== 'database') {
            return;
        }

        DB::table((string) config('session.table'))->where('user_id', $this->user->id)->delete();
    }

    /** @param  list<array{disk: string, directory: string}>  $directories */
    private function removeFiles(array $directories): void
    {
        try {
            if ($this->user?->hasPhoto() === true) {
                foreach (User::photoPixelSizes() as $pixels) {
                    Storage::disk()->delete($this->user->photoVariantPath($pixels));
                }
            }
        } catch (Throwable $exception) {
            report(new RuntimeException("The photo of the deleted account {$this->account->id} could not be removed from the disk.", 0, $exception));
        }

        foreach ($directories as $directory) {
            try {
                Storage::disk($directory['disk'])->deleteDirectory($directory['directory']);
            } catch (Throwable $exception) {
                report(new RuntimeException("The files of the deleted account {$this->account->id} could not be removed from the disk {$directory['disk']}.", 0, $exception));
            }
        }
    }
}
