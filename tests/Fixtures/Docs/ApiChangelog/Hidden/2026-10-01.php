<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'date' => '2026-10-01',
    'entries' => [
        [
            'id' => 'group-budget',
            'kind' => 'Added',
            'group' => 'Groups',
            'title' => 'Adds a budget to the group object',
            'summary' => 'The Party planning committee can now record how much Angela allowed.',
            'why' => 'Oscar asked for one.',
            'changes' => [
                ['field' => 'budget', 'change' => 'Added', 'endpoints' => []],
            ],
        ],
    ],
];
