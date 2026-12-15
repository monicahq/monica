<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Admin;

use App\Enums\TestimonialModerationStatusEnum;
use App\Helpers\PageSize;
use App\Helpers\TestimonialQueue;
use App\Models\Testimonial;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * What the administrators see of the testimonials: five views of the queue, each with its count
 * where something waits, and one row for every testimonial in the view they are in.
 */
class TestimonialQueueViewModel
{
    public const int PER_PAGE = 50;

    public function __construct(
        private readonly User $administrator,
        private readonly TestimonialQueue $queue,
        private readonly int|string $size = self::PER_PAGE,
    ) {}

    public function queue(): TestimonialQueue
    {
        return $this->queue;
    }

    public function size(): int|string
    {
        return $this->size;
    }

    public function defaultSize(): int
    {
        return self::PER_PAGE;
    }

    /** @return list<array{key: string, label: string, count: int|null, countLabel: string|null, url: string, selected: bool}> */
    public function views(): array
    {
        $counts = $this->queue->counts();
        $labels = [
            TestimonialQueue::PENDING => __('Pending review'),
            TestimonialQueue::APPROVED => __('Approved'),
            TestimonialQueue::PUBLISHED => __('Published'),
            TestimonialQueue::REJECTED => __('Rejected'),
            TestimonialQueue::REMOVALS => __('Removal requests'),
        ];

        return array_map(function (string $key) use ($counts, $labels): array {
            $counted = in_array($key, [TestimonialQueue::PENDING, TestimonialQueue::REMOVALS], true) && $counts[$key] > 0;

            return [
                'key' => $key,
                'label' => $labels[$key],
                'count' => $counted ? $counts[$key] : null,
                'countLabel' => $counted ? trans_choice(':count testimonial to handle|:count testimonials to handle', $counts[$key]) : null,
                'url' => route('admin.testimonials.index', ['view' => $key]),
                'selected' => $key === $this->queue->view,
            ];
        }, TestimonialQueue::VIEWS);
    }

    public function viewLabel(): string
    {
        return collect($this->views())->firstWhere('selected', true)['label'] ?? '';
    }

    public function countLine(): string
    {
        $total = $this->requests()->total();

        return match ($this->queue->view) {
            TestimonialQueue::PENDING => trans_choice('[0,*]:count waiting, oldest first. Approving does not publish: that is a separate step.', $total),
            TestimonialQueue::REMOVALS => trans_choice('[0,*]:count to confirm, oldest first.', $total),
            default => trans_choice(':count testimonial, oldest first.|:count testimonials, oldest first.', $total),
        };
    }

    public function removalBanner(): bool
    {
        return $this->queue->view === TestimonialQueue::REMOVALS && $this->requests()->total() > 0;
    }

    public function emptyTitle(): string
    {
        return match ($this->queue->view) {
            TestimonialQueue::PENDING => __('Nothing is waiting for review'),
            TestimonialQueue::REMOVALS => __('No removal is waiting'),
            default => __('No testimonial here'),
        };
    }

    public function emptyBody(): string
    {
        return match ($this->queue->view) {
            TestimonialQueue::PENDING => __('A testimonial somebody shares appears here until you approve or reject it.'),
            TestimonialQueue::REMOVALS => __('A testimonial its author withdraws after publication waits here until you confirm it is off the website.'),
            default => __('Testimonials in this view will appear here.'),
        };
    }

    /** @return LengthAwarePaginator<int, Testimonial> */
    public function requests(): LengthAwarePaginator
    {
        return once(fn (): LengthAwarePaginator => PageSize::paginate(
            $this->queue->query()->with('user'),
            $this->size,
        )->withQueryString());
    }

    /** @return list<array{uuid: string, url: string, name: string, account: string, body: string, label: string|null, labelTone: string, meta: string, isRemoval: bool, deleted: bool}> */
    public function rows(): array
    {
        return collect($this->requests()->items())
            ->map(fn (Testimonial $testimonial): array => $this->row($testimonial))
            ->values()
            ->all();
    }

    /** @return array{uuid: string, url: string, name: string, account: string, body: string, label: string|null, labelTone: string, meta: string, isRemoval: bool, deleted: bool} */
    private function row(Testimonial $testimonial): array
    {
        $deleted = $testimonial->user === null;
        $isRemoval = $testimonial->isInTheRemovalQueue();

        [$label, $tone] = match (true) {
            $isRemoval && $deleted => [__('Account deleted'), 'neutral'],
            $isRemoval => [__('Removal requested'), 'warning'],
            $this->queue->view !== TestimonialQueue::PENDING => [null, 'neutral'],
            $testimonial->resubmitted_from === TestimonialModerationStatusEnum::Approved => [__('Edited after approval'), 'warning'],
            $testimonial->resubmitted_from === TestimonialModerationStatusEnum::Rejected => [__('Resubmitted'), 'neutral'],
            default => [__('New'), 'neutral'],
        };

        return [
            'uuid' => $testimonial->uuid,
            'url' => route('admin.testimonials.show', ['testimonial' => $testimonial->uuid, 'view' => $this->queue->view]),
            'name' => $testimonial->display_name,
            'account' => $deleted ? __('Account: deleted') : __('Account: :name · :email', ['name' => $testimonial->user->name, 'email' => $testimonial->user->email]),
            'body' => $testimonial->body,
            'label' => $label,
            'labelTone' => $tone,
            'meta' => $this->meta($testimonial, $deleted),
            'isRemoval' => $isRemoval,
            'deleted' => $deleted,
        ];
    }

    private function meta(Testimonial $testimonial, bool $deleted): string
    {
        if ($testimonial->isInTheRemovalQueue()) {
            return __(':event on :date · published since :since', [
                'event' => $deleted ? __('Account deleted') : __('Withdrawn'),
                'date' => $this->date($deleted ? $testimonial->author_deleted_at : $testimonial->withdrawn_at),
                'since' => $this->date($testimonial->published_at),
            ]);
        }

        return match ($testimonial->resubmitted_from) {
            TestimonialModerationStatusEnum::Rejected => __('Resubmitted on :date · not approved on :before', [
                'date' => $this->date($testimonial->submitted_at),
                'before' => $this->date($testimonial->rejected_at, 'D MMMM'),
            ]),
            TestimonialModerationStatusEnum::Approved => __('Edited on :date · approved on :before', [
                'date' => $this->date($testimonial->submitted_at),
                'before' => $this->date($testimonial->approved_at, 'D MMMM'),
            ]),
            default => __('Submitted on :date', ['date' => $this->date($testimonial->submitted_at)]),
        };
    }

    private function date(?CarbonInterface $moment, string $format = 'LL'): string
    {
        return $moment?->setTimezone($this->administrator->timezone)->isoFormat($format) ?? '';
    }
}
