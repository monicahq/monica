<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\DashboardSectionEnum;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Open or close one section of the vault dashboard side column, leaving the
 * others as the user left them. The user is read again under a lock, so two
 * sections opened at the same moment both stay open.
 */
class UpdateDashboardSection
{
    public function __construct(
        private readonly User $user,
        private readonly DashboardSectionEnum $section,
        private readonly bool $isExpanded,
    ) {}

    public function execute(): User
    {
        return DB::transaction(function (): User {
            $user = User::query()->lockForUpdate()->findOrFail($this->user->id);

            $others = array_values(array_filter(
                $user->expandedDashboardSections(),
                fn (DashboardSectionEnum $expanded): bool => $expanded !== $this->section,
            ));

            return new UpdateDashboardSections(
                user: $user,
                expanded: $this->isExpanded ? [...$others, $this->section] : $others,
            )->execute();
        });
    }
}
