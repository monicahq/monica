<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'date' => '2026-12-31',
    'entries' => [
        [
            'id' => 'support-queue-newest-first',
            'kind' => 'Changed',
            'group' => 'Support administration',
            'title' => 'The support queue lists the newest requests first',
            'summary' => 'The support requests of the instance are now listed by the date they were opened, the newest first, in every view and under every filter. They were listed the oldest first.',
            'why' => 'Administrators asked to see the latest requests without going to the end of the list.',
            'breaking' => true,
            'impact' => 'An integration that takes the first request as the one waiting the longest now gets the latest one. Read the last page to find the oldest requests.',
            'changes' => [
                ['field' => 'order', 'change' => 'Changed', 'endpoints' => ['GET /admin/support-requests']],
            ],
        ],
    ],
];
