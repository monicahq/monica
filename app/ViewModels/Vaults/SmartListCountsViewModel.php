<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Vaults;

use App\Exceptions\FilterTimedOut;
use App\Helpers\FilterQuery;
use App\Models\SmartList;
use App\Models\User;
use App\Models\Vault;

/**
 * How many people each smart list of a vault holds, asked for after the page has drawn so the
 * column beside every screen never waits on them. A list on hold, or one too slow to count, shows
 * a warning instead of a number.
 */
class SmartListCountsViewModel
{
    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
    ) {}

    /** @return list<array{id: string, count: int|null, warning: string|null}> */
    public function counts(): array
    {
        return $this->vault->smartLists()->get()
            ->map(function (SmartList $smartList): array {
                $definition = $smartList->definitionFor($this->user);

                if ($definition->isOnHold()) {
                    return ['id' => $smartList->uuid, 'count' => null, 'warning' => __('On hold: a condition needs correcting.')];
                }

                try {
                    $count = FilterQuery::withinTimeLimit(fn (): int => new FilterQuery(definition: $definition)->contacts()->count());
                } catch (FilterTimedOut) {
                    return ['id' => $smartList->uuid, 'count' => null, 'warning' => __('Too slow to count right now.')];
                }

                return ['id' => $smartList->uuid, 'count' => $count, 'warning' => null];
            })
            ->values()
            ->all();
    }
}
