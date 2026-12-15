<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\DashboardSectionEnum;
use App\Models\User;

/**
 * Remember which sections of the vault dashboard side column the user keeps
 * expanded, so every dashboard opens them the same way on every device.
 */
class UpdateDashboardSections
{
    /** @param list<DashboardSectionEnum> $expanded */
    public function __construct(
        private readonly User $user,
        private readonly array $expanded,
    ) {}

    public function execute(): User
    {
        $values = $this->ordered();

        if (($this->user->dashboard_expanded_sections ?? []) === $values) {
            return $this->user;
        }

        $this->user->dashboard_expanded_sections = $values;
        $this->user->save();

        return $this->user;
    }

    /** @return list<string> */
    private function ordered(): array
    {
        return array_values(array_map(
            fn (DashboardSectionEnum $section): string => $section->value,
            array_filter(
                DashboardSectionEnum::cases(),
                fn (DashboardSectionEnum $section): bool => in_array($section, $this->expanded, true),
            ),
        ));
    }
}
