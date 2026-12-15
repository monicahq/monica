<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\ContactGroupingEnum;

class ReservedAddressWords
{
    /**
     * The words a vault may not be addressed by.
     *
     * `vaults/new` is declared before `vaults/{vault}`, so a vault whose name reduced to `new`
     * would never be reached: the router would hand the address to the screen that creates one.
     * Taking the next spelling instead costs the vault a number and keeps it reachable.
     *
     * @return list<string>
     */
    public static function forVault(): array
    {
        return ['new'];
    }

    /**
     * The words a contact may not be addressed by.
     *
     * `contacts/new` is the same story. Every grouping the contact list answers to sits in the place
     * a contact's own address would sit, and that route is declared first too, so all of them are
     * spent. `me` is fixed by the API route resolving the contact that stands for the account holder,
     * which is declared above `contacts/{contact}` so that the literal wins. `statistics` and
     * `template-changes` are fixed by the statistics of the people of a vault and by changing their
     * template many at a time, both declared above it for the same reason. `deletion` and
     * `categories` are fixed by the routes acting on several contacts of the list at once.
     *
     * @return list<string>
     */
    public static function forContact(): array
    {
        return [
            'new',
            'me',
            'resolve',
            'statistics',
            'template-changes',
            'deletion',
            'categories',
            'import',
            ...ContactGroupingEnum::values(),
        ];
    }

    /**
     * The words a group may not be addressed by. `groups/new` is declared before `groups/{group}`.
     *
     * @return list<string>
     */
    public static function forGroup(): array
    {
        return ['new'];
    }
}
