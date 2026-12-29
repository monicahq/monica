<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'date' => '2026-12-29',
    'entries' => [
        [
            'id' => 'life-event-end-date-on-writes',
            'kind' => 'Added',
            'group' => 'Life events',
            'title' => 'A life event can be recorded over several days',
            'summary' => 'Recording or changing a life event takes ended_on, its last day. Left out of a change, it keeps the saved one, and null removes it. While the period runs, the Last in touch date of its participants follows it each day, up to the last one.',
            'why' => 'A trip or a conference could be read with an end date, but only an import could write one.',
            'changes' => [
                ['field' => 'ended_on', 'change' => 'Added', 'endpoints' => ['POST /vaults/{vault}/life-events', 'PUT /vaults/{vault}/life-events/{lifeEvent}', 'POST /vaults/{vault}/groups/{group}/life-events']],
            ],
        ],
    ],
];
