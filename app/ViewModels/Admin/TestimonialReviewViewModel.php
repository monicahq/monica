<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Admin;

use App\Enums\TestimonialModerationStatusEnum;
use App\Enums\TestimonialPublicationStatusEnum;
use App\Helpers\TestimonialQueue;
use App\Models\Testimonial;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Auth\Access\Response;

/**
 * One testimonial as an administrator reads it: the words as they would appear, who wrote them,
 * the decision that is open, what goes on the website, and what happened to it.
 */
class TestimonialReviewViewModel
{
    public function __construct(
        private readonly User $administrator,
        private readonly Testimonial $testimonial,
        private readonly TestimonialQueue $queue,
    ) {}

    public function testimonial(): Testimonial
    {
        return $this->testimonial;
    }

    public function backUrl(): string
    {
        return route('admin.testimonials.index', ['view' => $this->queue->view]);
    }

    public function viewLabel(): string
    {
        return match ($this->queue->view) {
            TestimonialQueue::APPROVED => __('Approved'),
            TestimonialQueue::PUBLISHED => __('Published'),
            TestimonialQueue::REJECTED => __('Rejected'),
            TestimonialQueue::REMOVALS => __('Removal requests'),
            default => __('Pending review'),
        };
    }

    public function authorName(): string
    {
        return $this->testimonial->user->first_name ?? $this->testimonial->display_name;
    }

    public function isPending(): bool
    {
        return $this->testimonial->moderation_status === TestimonialModerationStatusEnum::Pending
            && $this->testimonial->publication_status === TestimonialPublicationStatusEnum::Unpublished;
    }

    public function isApprovedAndUnpublished(): bool
    {
        return $this->testimonial->moderation_status === TestimonialModerationStatusEnum::Approved
            && $this->testimonial->publication_status === TestimonialPublicationStatusEnum::Unpublished;
    }

    public function isInTheRemovalQueue(): bool
    {
        return $this->testimonial->isInTheRemovalQueue();
    }

    public function description(): string
    {
        $testimonial = $this->testimonial;

        return match (true) {
            $testimonial->isInTheRemovalQueue() => __('Its author took back their agreement. Remove it from :destination, then confirm the removal.', ['destination' => Testimonial::DESTINATION]),
            $testimonial->isPublished() => __('Published on :date. It is on :destination.', ['date' => $this->date($testimonial->published_at), 'destination' => Testimonial::DESTINATION]),
            $this->isApprovedAndUnpublished() => __('Approved on :date. It is ready to be added to :destination.', ['date' => $this->date($testimonial->approved_at), 'destination' => Testimonial::DESTINATION]),
            $testimonial->moderation_status === TestimonialModerationStatusEnum::Rejected => __('Rejected on :date. Its author can edit it and send it again.', ['date' => $this->date($testimonial->rejected_at)]),
            default => __('Read it as it would appear. You can approve or reject it, but you cannot change the wording: only its author can.'),
        };
    }

    public function publication(): Response
    {
        return $this->administrator->inspect('publish', $this->testimonial);
    }

    /** The block the administrator copies, and nothing of the author. */
    public function forTheWebsite(): string
    {
        return json_encode($this->testimonial->forTheWebsite(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }

    /** @return list<array{label: string, value: string, detail: string|null}> */
    public function details(): array
    {
        $testimonial = $this->testimonial;
        $user = $testimonial->user;

        return [
            ['label' => __('Associated user'), 'value' => $user->name ?? __('Account deleted'), 'detail' => $user?->email],
            ['label' => __('Display name'), 'value' => $testimonial->display_name, 'detail' => null],
            ['label' => __('Website'), 'value' => $testimonial->website ?? __('None'), 'detail' => null],
            ['label' => __('Photo'), 'value' => $testimonial->hasPhoto() ? $testimonial->photoFileName() : __('None'), 'detail' => $testimonial->hasPhoto() && ! $testimonial->isPublished() ? __('kept private until published') : null],
            ['label' => __('Submitted'), 'value' => $this->moment($testimonial->submitted_at), 'detail' => null],
            ['label' => __('Consent given'), 'value' => __(':moment, for :destination', ['moment' => $this->moment($testimonial->consented_at), 'destination' => $testimonial->consent_destination]), 'detail' => $testimonial->consent_revoked_at === null ? null : __('Withdrawn on :date', ['date' => $this->date($testimonial->consent_revoked_at)])],
            ['label' => __('Moderation'), 'value' => $this->moderationLine(), 'detail' => null],
            ['label' => __('Publication'), 'value' => __($testimonial->publication_status->label()), 'detail' => null],
            ['label' => __('Rejection reason'), 'value' => $testimonial->rejection_reason ?? __('None'), 'detail' => null],
            ['label' => __('Published on'), 'value' => $testimonial->published_at === null ? __('Not yet') : $this->date($testimonial->published_at), 'detail' => null],
            ['label' => __('Withdrawn on'), 'value' => $testimonial->withdrawn_at === null ? __('Not withdrawn') : $this->date($testimonial->withdrawn_at), 'detail' => null],
        ];
    }

    /** @return list<array{title: string, text: string, when: string}> */
    public function activity(): array
    {
        return $this->testimonial->events()->get()
            ->map(fn ($event): array => [
                'title' => __($event->kind->label()),
                'text' => $event->actor_name === null
                    ? __('By its author, for the version submitted.')
                    : __('By :name.', ['name' => $event->actor_name]),
                'when' => $this->date($event->created_at, 'D MMM, HH:mm'),
            ])
            ->reverse()
            ->values()
            ->all();
    }

    private function moderationLine(): string
    {
        $testimonial = $this->testimonial;

        return match ($testimonial->moderation_status) {
            TestimonialModerationStatusEnum::Approved => __('Approved on :date', ['date' => $this->date($testimonial->approved_at)]),
            TestimonialModerationStatusEnum::Rejected => __('Rejected on :date', ['date' => $this->date($testimonial->rejected_at)]),
            TestimonialModerationStatusEnum::Pending => __($testimonial->moderation_status->label()),
        };
    }

    private function moment(?CarbonInterface $moment): string
    {
        return $moment?->setTimezone($this->administrator->timezone)->isoFormat('LLL') ?? '';
    }

    private function date(?CarbonInterface $moment, string $format = 'LL'): string
    {
        return $moment?->setTimezone($this->administrator->timezone)->isoFormat($format) ?? '';
    }
}
