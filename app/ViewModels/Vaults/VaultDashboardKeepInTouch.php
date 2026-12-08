<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Vaults;

use App\Enums\KeepInTouchViewEnum;
use App\Helpers\KeepInTouchList;
use App\Helpers\KeepInTouchSchedule;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Support\Collection;

/**
 * The Keep in touch tab of a vault dashboard: the first people it may be time to reconnect with, the
 * longest waiting first, and how many there are in all.
 */
class VaultDashboardKeepInTouch
{
    public const int SHOWN = 5;

    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
    ) {}

    /**
     * Whether anybody in the vault has a rhythm. Without one the tab is not drawn at all.
     */
    public function isOffered(): bool
    {
        return $this->schedules()->isNotEmpty();
    }

    public function count(): int
    {
        return $this->needingAttention()->count();
    }

    /** @return Collection<int, KeepInTouchRow> */
    public function rows(): Collection
    {
        return $this->needingAttention()
            ->take(self::SHOWN)
            ->map(fn (KeepInTouchSchedule $schedule): KeepInTouchRow => new KeepInTouchRow(schedule: $schedule, user: $this->user))
            ->values();
    }

    public function moreLine(): ?string
    {
        $more = $this->count() - self::SHOWN;

        if ($more <= 0) {
            return null;
        }

        return trans_choice(':count more person|:count more people', $more);
    }

    public function url(): string
    {
        return route(KeepInTouchViewEnum::NeedsAttention->routeName(), $this->vault);
    }

    /** @return Collection<int, KeepInTouchSchedule> */
    private function needingAttention(): Collection
    {
        return once(fn (): Collection => KeepInTouchList::view($this->schedules(), KeepInTouchViewEnum::NeedsAttention));
    }

    /** @return Collection<int, KeepInTouchSchedule> */
    private function schedules(): Collection
    {
        return once(fn (): Collection => new KeepInTouchList($this->user)->schedules($this->vault));
    }
}
