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
 * The Keep in touch entry of a vault dashboard: whether it is offered, and how many people it may be
 * time to reconnect with.
 */
class VaultDashboardKeepInTouch
{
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
