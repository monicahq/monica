<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Vaults;

use App\Enums\KeepInTouchStatusEnum;
use App\Enums\KeepInTouchViewEnum;
use App\Enums\RhythmFrequencyEnum;
use App\Helpers\KeepInTouchList;
use App\Helpers\KeepInTouchSchedule;
use App\Helpers\PageSize;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class VaultKeepInTouchViewModel
{
    public const int PER_PAGE = 20;

    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
        private readonly KeepInTouchViewEnum $view,
        private readonly int|string $size = self::PER_PAGE,
    ) {}

    public function user(): User
    {
        return $this->user;
    }

    public function vault(): Vault
    {
        return $this->vault;
    }

    public function view(): KeepInTouchViewEnum
    {
        return $this->view;
    }

    public function title(): string
    {
        return __('Keep in touch');
    }

    public function size(): int|string
    {
        return $this->size;
    }

    public function defaultSize(): int
    {
        return self::PER_PAGE;
    }

    /** @return list<array{label: string, url: string, count: int, countLabel: string, selected: bool}> */
    public function tabs(): array
    {
        return array_map(function (KeepInTouchViewEnum $view): array {
            $count = KeepInTouchList::view($this->schedules(), $view)->count();

            return [
                'label' => match ($view) {
                    KeepInTouchViewEnum::NeedsAttention => __('Needs attention'),
                    KeepInTouchViewEnum::Upcoming => __('Upcoming'),
                    KeepInTouchViewEnum::All => __('All'),
                },
                'url' => route($view->routeName(), $this->vault),
                'count' => $count,
                'countLabel' => trans_choice(':count person|:count people', $count),
                'selected' => $view === $this->view,
            ];
        }, KeepInTouchViewEnum::cases());
    }

    /**
     * The counters under the title: who needs attention, who comes up later, who is snoozed.
     *
     * @return list<string>
     */
    public function summary(): array
    {
        $statuses = $this->schedules()->map(fn (KeepInTouchSchedule $schedule): KeepInTouchStatusEnum => $schedule->status());

        return [
            trans_choice(':count needs attention|:count need attention', $statuses->filter(fn (KeepInTouchStatusEnum $status): bool => $status->needsAttention())->count()),
            trans_choice(':count upcoming|:count upcoming', $statuses->filter(fn (KeepInTouchStatusEnum $status): bool => $status === KeepInTouchStatusEnum::Upcoming)->count()),
            trans_choice(':count snoozed|:count snoozed', $statuses->filter(fn (KeepInTouchStatusEnum $status): bool => $status === KeepInTouchStatusEnum::Snoozed)->count()),
        ];
    }

    /** @return LengthAwarePaginator<int, KeepInTouchRow> */
    public function rows(): LengthAwarePaginator
    {
        return once(function (): LengthAwarePaginator {
            $listed = KeepInTouchList::view($this->schedules(), $this->view);
            $perPage = $this->size === PageSize::ALL ? max(1, $listed->count()) : (int) $this->size;
            $page = KeepInTouchList::page($listed, $perPage);

            return $page->setCollection($page->getCollection()->map(
                fn (KeepInTouchSchedule $schedule): KeepInTouchRow => new KeepInTouchRow(schedule: $schedule, user: $this->user),
            ));
        });
    }

    public function holdsNoRhythm(): bool
    {
        return $this->schedules()->isEmpty();
    }

    public function emptyTitle(): string
    {
        if ($this->holdsNoRhythm()) {
            return __('Nobody to keep in touch with yet');
        }

        return match ($this->view) {
            KeepInTouchViewEnum::NeedsAttention => __('You’re all caught up'),
            KeepInTouchViewEnum::Upcoming => __('Nothing coming up'),
            KeepInTouchViewEnum::All => __('Nobody to keep in touch with yet'),
        };
    }

    public function emptyLine(): string
    {
        if ($this->holdsNoRhythm()) {
            return __('Open a contact and choose Keep in touch to say how often you would like to reconnect. People appear here when it is time.');
        }

        return match ($this->view) {
            KeepInTouchViewEnum::NeedsAttention => __('Nobody is waiting for you to reconnect. Monica will show people here when it is time.'),
            default => __('Everybody you keep in touch with needs attention now.'),
        };
    }

    public function peopleUrl(): string
    {
        return route('contacts.index', $this->vault);
    }

    /** @return list<array{value: string, label: string}> */
    public function frequencies(): array
    {
        $predefined = array_filter(RhythmFrequencyEnum::cases(), fn (RhythmFrequencyEnum $frequency): bool => $frequency !== RhythmFrequencyEnum::Days);

        return array_values(array_map(fn (RhythmFrequencyEnum $frequency): array => [
            'value' => $frequency->value,
            'label' => __($frequency->label()),
        ], $predefined));
    }

    /** @return Collection<int, KeepInTouchSchedule> */
    private function schedules(): Collection
    {
        return once(fn (): Collection => new KeepInTouchList($this->user)->schedules($this->vault));
    }
}
