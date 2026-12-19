<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'date' => '2026-12-19',
    'entries' => [
        [
            'id' => 'search-marks-partial-contacts',
            'kind' => 'Added',
            'group' => 'Search',
            'title' => 'A partial contact is marked in search results',
            'summary' => 'Every record Search a vault returns gains partial, true only for a partial contact and false for every other record.',
            'why' => 'A result holding only part of a contact has to be told apart from a complete one.',
            'breaking' => false,
            'changes' => [
                ['field' => 'partial', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/search']],
            ],
        ],
    ],
];
