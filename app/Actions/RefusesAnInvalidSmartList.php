<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Helpers\FilterDefinition;
use App\Helpers\FilterScope;
use App\Models\SmartList;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Validation\ValidationException;

/**
 * The checks a smart list passes before it is written: its name, its description, its icon, its
 * templates and its conditions.
 *
 * Shared by the two actions that write a list, so that a list cannot be created under one rule and
 * then saved under another.
 */
trait RefusesAnInvalidSmartList
{
    /**
     * @param  list<string>|null  $templateIds
     * @param  array<string, mixed>  $definition
     */
    private function refuseAnInvalidSmartList(
        User $user,
        Vault $vault,
        string $name,
        ?string $description,
        ?string $icon,
        ?array $templateIds,
        array $definition,
        bool $reachesSensitiveFields,
    ): void {
        if ($name === '') {
            throw ValidationException::withMessages(['name' => __('Give the list a name.')]);
        }

        if (mb_strlen($name) > 255) {
            throw ValidationException::withMessages(['name' => __('Keep the name under 255 characters.')]);
        }

        if ($description !== null && mb_strlen($description) > 1000) {
            throw ValidationException::withMessages(['description' => __('Keep the description under 1,000 characters.')]);
        }

        if ($icon !== null && ! in_array($icon, SmartList::ICONS, true)) {
            throw ValidationException::withMessages(['icon' => __('Choose one of the icons offered.')]);
        }

        if ($templateIds === []) {
            throw ValidationException::withMessages(['template_ids' => __('Choose at least one template, or every template.')]);
        }

        new FilterDefinition(
            tree: $definition,
            scope: new FilterScope(user: $user, vault: $vault, templateUuids: $templateIds, reachesSensitiveFields: $reachesSensitiveFields),
        )->ensureSavable();
    }
}
