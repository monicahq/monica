<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Testimonials;

use App\Enums\TestimonialModerationStatusEnum;
use App\Enums\TestimonialPublicationStatusEnum;
use App\Helpers\TestimonialAvailability;
use App\Models\Testimonial;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Auth\Access\Response;

/**
 * What the author of a testimonial sees: the form while they have none, and otherwise the
 * testimonial as it would appear, where it stands, and what they may still do with it.
 */
class TestimonialViewModel
{
    public function __construct(
        private readonly User $user,
    ) {}

    public function user(): User
    {
        return $this->user;
    }

    /** The newest one the user wrote, which is the one that counts. */
    public function testimonial(): ?Testimonial
    {
        return once(fn (): ?Testimonial => Testimonial::query()
            ->where('user_id', $this->user->id)
            ->latest('id')
            ->first());
    }

    public function isOffered(): bool
    {
        return TestimonialAvailability::isOffered();
    }

    public function isEnabled(): bool
    {
        return TestimonialAvailability::isEnabled();
    }

    /** Whether the screen has anything to show: a testimonial, or a switched on feature. */
    public function isVisible(): bool
    {
        return $this->testimonial() !== null || $this->isOffered();
    }

    /** Whether an earlier, published version still waits to be removed from the website. */
    public function earlierVersionAwaitsRemoval(): bool
    {
        $testimonial = $this->testimonial();

        if ($testimonial === null || $testimonial->isInTheRemovalQueue()) {
            return false;
        }

        return Testimonial::query()
            ->where('user_id', $this->user->id)
            ->where('publication_status', TestimonialPublicationStatusEnum::RemovalRequested)
            ->exists();
    }

    public function editability(): Response
    {
        return $this->user->inspect('update', $this->testimonial());
    }

    /** @return array{display_name: string, body: string, website: string|null} */
    public function form(): array
    {
        $testimonial = $this->testimonial();

        if ($testimonial?->isInTheRemovalQueue()) {
            $testimonial = null;
        }

        return [
            'display_name' => old('display_name', $testimonial->display_name ?? $this->user->name),
            'body' => old('body', $testimonial->body ?? ''),
            'website' => old('website', $testimonial->website ?? null),
        ];
    }

    public function hasPhoto(): bool
    {
        return $this->testimonial()?->hasPhoto() === true;
    }

    /**
     * The author's own wording for where the testimonial stands, as a headline and a sentence.
     *
     * @return array{tone: string, title: string, text: string}|null
     */
    public function standing(): ?array
    {
        $testimonial = $this->testimonial();

        if ($testimonial === null) {
            return null;
        }

        if ($testimonial->isInTheRemovalQueue()) {
            return [
                'tone' => 'warning',
                'title' => __('Waiting to be removed'),
                'text' => __('You took back your agreement on :date. It is queued for removal from :destination, and it is deleted along with your photo once that is done.', [
                    'date' => $this->date($testimonial->withdrawn_at),
                    'destination' => Testimonial::DESTINATION,
                ]),
            ];
        }

        return match ($testimonial->moderation_status) {
            TestimonialModerationStatusEnum::Rejected => [
                'tone' => 'danger',
                'title' => __('Not approved'),
                'text' => __('Reason: :reason', ['reason' => $testimonial->rejection_reason]),
            ],
            TestimonialModerationStatusEnum::Approved => [
                'tone' => 'success',
                'title' => __('Approved'),
                'text' => __('Your testimonial was approved on :date. Thank you for taking the time.', ['date' => $this->date($testimonial->approved_at)]),
            ],
            TestimonialModerationStatusEnum::Pending => [
                'tone' => 'info',
                'title' => __('Waiting for review'),
                'text' => __('You will get an email as soon as there is a decision.'),
            ],
        };
    }

    /**
     * The four steps from submission to the website, each done, current or still to come.
     *
     * @return list<array{label: string, detail: string, state: string}>
     */
    public function steps(): array
    {
        $testimonial = $this->testimonial();

        if ($testimonial === null) {
            return [];
        }

        $rejected = $testimonial->moderation_status === TestimonialModerationStatusEnum::Rejected;
        $approved = $testimonial->moderation_status === TestimonialModerationStatusEnum::Approved;
        $published = $testimonial->isPublished() || $testimonial->isInTheRemovalQueue();

        return [
            [
                'label' => __('Submitted'),
                'detail' => $this->date($testimonial->submitted_at),
                'state' => 'done',
            ],
            [
                'label' => __('In review'),
                'detail' => match (true) {
                    $rejected => __('Not approved on :date', ['date' => $this->date($testimonial->rejected_at)]),
                    $approved => __('Reviewed :date', ['date' => $this->date($testimonial->approved_at)]),
                    default => __('Waiting for a decision'),
                },
                'state' => $approved || $rejected ? 'done' : 'current',
            ],
            [
                'label' => __('Approved'),
                'detail' => $approved ? $this->date($testimonial->approved_at) : __('Not yet'),
                'state' => $published || $approved ? 'done' : 'todo',
            ],
            [
                'label' => __('Published'),
                'detail' => $published ? $this->date($testimonial->published_at) : __('Not yet'),
                'state' => $published ? 'done' : ($approved ? 'current' : 'todo'),
            ],
        ];
    }

    public function agreementLine(): string
    {
        $testimonial = $this->testimonial();

        return __('Your agreement was recorded on :date at :time, for publication on :destination.', [
            'date' => $this->date($testimonial?->consented_at),
            'time' => $testimonial?->consented_at->setTimezone($this->user->timezone)->isoFormat('LT'),
            'destination' => $testimonial->consent_destination ?? Testimonial::DESTINATION,
        ]);
    }

    public function submittedOn(): string
    {
        return $this->date($this->testimonial()?->submitted_at);
    }

    private function date(?CarbonInterface $moment): string
    {
        if ($moment === null) {
            return '';
        }

        return $moment->setTimezone($this->user->timezone)->isoFormat('LL');
    }
}
