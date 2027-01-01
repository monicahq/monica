<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'date' => '2027-01-01',
    'entries' => [
        [
            'id' => 'life-event-time-of-day',
            'kind' => 'Added',
            'group' => 'Life events',
            'title' => 'The time of day of a life event can be written',
            'summary' => 'Recording or changing a life event now takes happened_at_time, the time of day it happened, as hours and minutes on a 24 hour clock. Left out of a change, it keeps what is stored, and null clears it. Life events of the same day are now listed by that time, and one without a time comes as the latest of its day.',
            'why' => 'The time was already returned, but nothing could write it, and several events of one day came in the order they were recorded.',
            'breaking' => false,
            'changes' => [
                ['field' => 'happened_at_time', 'change' => 'Added', 'endpoints' => ['POST /vaults/{vault}/life-events', 'PUT /vaults/{vault}/life-events/{lifeEvent}', 'POST /vaults/{vault}/groups/{group}/life-events']],
                ['field' => 'order', 'change' => 'Changed', 'endpoints' => ['GET /vaults/{vault}/life-events', 'GET /vaults/{vault}/groups/{group}/life-events']],
            ],
        ],
    ],
];
