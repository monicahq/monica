<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Admin;

use App\Enums\SupportCategoryEnum;
use App\Enums\SupportMessageKindEnum;
use App\Enums\SupportRequestStatusEnum;
use App\Helpers\PageSize;
use App\Helpers\SupportMarkdown;
use App\Helpers\SupportQueue;
use App\Models\SupportMessage;
use App\Models\SupportRequest;
use Illuminate\Pagination\LengthAwarePaginator;

class SupportQueueViewModel
{
    public const int PER_PAGE = 50;

    public function __construct(
        private readonly SupportQueue $queue,
        private readonly int|string $size = self::PER_PAGE,
    ) {}

    public function queue(): SupportQueue
    {
        return $this->queue;
    }

    public function clearFiltersUrl(): string
    {
        return route('admin.support.index', ['view' => $this->queue->view]);
    }

    public function size(): int|string
    {
        return $this->size;
    }

    public function defaultSize(): int
    {
        return self::PER_PAGE;
    }

    /** @return list<array{key: string, label: string, count: int, url: string, selected: bool}> */
    public function views(): array
    {
        $counts = $this->queue->counts();
        $labels = [];

        foreach (SupportRequestStatusEnum::cases() as $status) {
            $labels[$status->value] = __($status->administratorLabel());
        }

        $labels[SupportQueue::ALL] = __('All');

        return array_map(fn (string $key): array => [
            'key' => $key,
            'label' => $labels[$key],
            'count' => $counts[$key],
            'url' => route('admin.support.index', [...$this->queue->parameters(), 'view' => $key]),
            'selected' => $key === $this->queue->view,
        ], array_keys($labels));
    }

    /** @return list<array{value: string, label: string}> */
    public function categoryOptions(): array
    {
        return [
            ['value' => '', 'label' => __('All categories')],
            ...array_map(fn (SupportCategoryEnum $category): array => ['value' => $category->value, 'label' => __($category->shortLabel())], SupportCategoryEnum::cases()),
        ];
    }

    /** @return list<array{value: string, label: string}> */
    public function linkedOptions(): array
    {
        return [
            ['value' => '', 'label' => __('Linked or not')],
            ['value' => 'yes', 'label' => __('Linked to an issue')],
            ['value' => 'no', 'label' => __('Not linked yet')],
        ];
    }

    /** @return list<array{value: string, label: string}> */
    public function ageOptions(): array
    {
        return [
            ['value' => '', 'label' => __('Any age')],
            ['value' => 'day', 'label' => __('Under 24 hours')],
            ['value' => 'week', 'label' => __('1 to 7 days')],
            ['value' => 'old', 'label' => __('Older than 7 days')],
        ];
    }

    /** @return LengthAwarePaginator<int, SupportRequest> */
    public function requests(): LengthAwarePaginator
    {
        return once(fn (): LengthAwarePaginator => PageSize::paginate(
            $this->queue->query()->with(['user', 'account.orders', 'account.subscriptions', 'messages']),
            $this->size,
        )->withQueryString());
    }

    /** @return list<array{uuid: string, url: string, reference: string, subject: string, categoryLabel: string, lastLine: string, hasDraft: bool, name: string, access: string, age: string}> */
    public function rows(): array
    {
        return collect($this->requests()->items())
            ->map(function (SupportRequest $supportRequest): array {
                $last = $supportRequest->messages->last(fn (SupportMessage $message): bool => $message->kind !== SupportMessageKindEnum::Note);
                $lastLine = match (true) {
                    $last === null => '',
                    $last->kind === SupportMessageKindEnum::Reply => __('Support: :body', ['body' => SupportMarkdown::plainText($last->body)]),
                    default => SupportMarkdown::plainText($last->body),
                };

                return [
                    'uuid' => $supportRequest->uuid,
                    'url' => route('admin.support.show', [...$this->queue->parameters(), 'supportRequest' => $supportRequest->uuid]),
                    'reference' => $supportRequest->reference,
                    'subject' => $supportRequest->subject,
                    'categoryLabel' => __($supportRequest->category->shortLabel()),
                    'lastLine' => $lastLine,
                    'hasDraft' => (bool) $supportRequest->reply_draft_exists,
                    'name' => $supportRequest->user->name ?? __('Deleted user'),
                    'access' => __($supportRequest->account->accessKind()?->label() ?? 'Free plan'),
                    'age' => $supportRequest->created_at->diffForHumans(),
                ];
            })
            ->values()
            ->all();
    }

    public function countLine(): string
    {
        return trans_choice(':count request|:count requests', $this->requests()->total());
    }

    public function emptyTitle(): string
    {
        if ($this->queue->hasFilters()) {
            return __('Nothing matches these filters');
        }

        return $this->queue->view === SupportRequestStatusEnum::ToHandle->value ? __('Nothing to handle') : __('Nobody here yet');
    }

    public function emptyBody(): string
    {
        if ($this->queue->hasFilters()) {
            return __('Clear the filters or try another view.');
        }

        return $this->queue->view === SupportRequestStatusEnum::ToHandle->value
            ? __('New requests, and replies from people you were waiting on, land here.')
            : __('Requests move here when their status changes.');
    }
}
