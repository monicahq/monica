<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'date' => '2026-12-09',
    'entries' => [
        [
            'id' => 'keep-in-touch-board-lanes',
            'kind' => 'Added',
            'group' => 'Keep in touch',
            'title' => 'List one lane of the Keep in touch board',
            'summary' => 'A new endpoint lists the contacts of a vault sorted by rhythm, one lane at a time: undecided for the contacts without a rhythm, one lane per frequency, and days for a number of days of your own. It answers a page of the lane and how many people every lane holds, and takes a query to narrow them by name or nickname.',
            'why' => 'The application now shows every contact of a vault on a board, one column per rhythm, and the API could only list the contacts that already had one.',
            'breaking' => false,
            'changes' => [
                ['field' => 'lane', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/keep-in-touch/lanes/{lane}']],
            ],
        ],
    ],
];
