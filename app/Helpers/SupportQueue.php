<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\SupportCategoryEnum;
use App\Enums\SupportRequestStatusEnum;
use App\Models\SupportRequest;
use Illuminate\Database\Eloquent\Builder;

/**
 * The administrators' support queue as a query: one view, the filters over it, and the count of
 * every view under the same filters. The admin screen, the API and the MCP server all read the
 * queue through it, so they always agree on what a filter means.
 */
class SupportQueue
{
    public const string ALL = 'all';

    public readonly string $view;

    public readonly string $search;

    public readonly string $category;

    public readonly string $user;

    public readonly string $age;

    public readonly string $linked;

    public function __construct(
        string $view = '',
        string $search = '',
        string $category = '',
        string $user = '',
        string $age = '',
        string $linked = '',
    ) {
        $this->view = in_array($view, [...SupportRequestStatusEnum::values(), self::ALL], true) ? $view : SupportRequestStatusEnum::ToHandle->value;
        $this->search = mb_trim($search);
        $this->category = in_array($category, SupportCategoryEnum::values(), true) ? $category : '';
        $this->user = ctype_digit($user) ? $user : '';
        $this->age = in_array($age, ['day', 'week', 'old'], true) ? $age : '';
        $this->linked = in_array($linked, ['yes', 'no'], true) ? $linked : '';
    }

    public function hasFilters(): bool
    {
        return $this->search !== '' || $this->category !== '' || $this->user !== '' || $this->age !== '' || $this->linked !== '';
    }

    /** @return array<string, string> */
    public function parameters(): array
    {
        return array_filter([
            'view' => $this->view,
            'q' => $this->search,
            'category' => $this->category,
            'user' => $this->user,
            'age' => $this->age,
            'linked' => $this->linked,
        ], fn (string $value): bool => $value !== '');
    }

    /** @return Builder<SupportRequest> */
    public function query(): Builder
    {
        return $this->filtered()
            ->withExists('replyDraft')
            ->when($this->view !== self::ALL, fn (Builder $query): Builder => $query->where('status', $this->view))
            ->orderByDesc('created_at')
            ->orderByDesc('id');
    }

    /** @return array<string, int> */
    public function counts(): array
    {
        $counts = [];

        foreach (SupportRequestStatusEnum::cases() as $status) {
            $counts[$status->value] = $this->filtered()->where('status', $status->value)->count();
        }

        $counts[self::ALL] = $this->filtered()->count();

        return $counts;
    }

    /** @return Builder<SupportRequest> */
    private function filtered(): Builder
    {
        $search = $this->search;

        return SupportRequest::query()
            ->when($this->category !== '', fn (Builder $query): Builder => $query->where('category', $this->category))
            ->when($this->user !== '', fn (Builder $query): Builder => $query->where('user_id', (int) $this->user))
            ->when($this->age === 'day', fn (Builder $query): Builder => $query->where('created_at', '>=', now()->subDay()))
            ->when($this->age === 'week', fn (Builder $query): Builder => $query->whereBetween('created_at', [now()->subDays(7), now()->subDay()]))
            ->when($this->age === 'old', fn (Builder $query): Builder => $query->where('created_at', '<', now()->subDays(7)))
            ->when($this->linked === 'yes', fn (Builder $query): Builder => $query->whereHas('activeIssueLinks'))
            ->when($this->linked === 'no', fn (Builder $query): Builder => $query->whereDoesntHave('activeIssueLinks'))
            ->when($search !== '', fn (Builder $query): Builder => $query->where(function (Builder $query) use ($search): void {
                $number = (int) preg_replace('/\D/', '', $search);

                $query->whereLike('subject', "%{$search}%")
                    ->orWhereHas('messages', fn (Builder $messages): Builder => $messages->whereLike('body', "%{$search}%"))
                    ->orWhereHas('user', fn (Builder $users): Builder => $users
                        ->whereLike('first_name', "%{$search}%")
                        ->orWhereLike('last_name', "%{$search}%")
                        ->orWhereLike('email', "%{$search}%"));

                if ($number > 0) {
                    $query->orWhere('number', $number);
                }
            }));
    }
}
