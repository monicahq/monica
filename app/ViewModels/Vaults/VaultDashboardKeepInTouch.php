<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Vaults;

use App\Enums\KeepInTouchStatusEnum;
use App\Enums\KeepInTouchViewEnum;
use App\Helpers\KeepInTouchList;
use App\Helpers\KeepInTouchSchedule;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Support\Collection;

/**
 * The Keep in touch section of a vault dashboard: whether it is offered, how many people it may be
 * time to reconnect with, and the first of them.
 */
class VaultDashboardKeepInTouch
{
    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
    ) {}

    /**
     * Whether anybody in the vault has a rhythm. Without one the section is not drawn at all.
     */
    public function isOffered(bool $expanded = false): bool
    {
        return $expanded
            ? $this->schedules()->isNotEmpty()
            : new KeepInTouchList($this->user)->hasRhythms($this->vault);
    }

    public function count(): int
    {
        return $this->needingAttention()->count();
    }

    /**
     * The people it is most time to reconnect with, one line each for the side column.
     *
     * @return list<array{name: string, avatarUrl: string|null, url: string, line: string, isUrgent: bool}>
     */
    public function people(int $limit): array
    {
        return $this->needingAttention()
            ->take($limit)
            ->map(function (KeepInTouchSchedule $schedule): array {
                $row = new KeepInTouchRow(schedule: $schedule, user: $this->user);

                return [
                    'name' => $row->name(),
                    'avatarUrl' => $row->avatarUrl(),
                    'url' => $row->url(),
                    'line' => $row->standing(),
                    'isUrgent' => $row->status() === KeepInTouchStatusEnum::Overdue,
                ];
            })
            ->values()
            ->all();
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
