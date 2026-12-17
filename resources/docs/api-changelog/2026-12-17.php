<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'date' => '2026-12-17',
    'entries' => [
        [
            'id' => 'last-in-touch-follows-user-was-there',
            'kind' => 'Changed',
            'group' => 'Life events',
            'title' => 'Last in touch follows “I was there” alone',
            'summary' => 'A life event now moves last_interaction_at for its participants exactly when its user_was_there is true and its day has come, whatever its nature. A nature\'s updates_last_in_touch keeps its name and its place in every request and answer, but only says whether the interface starts “I was there” on, and changing it no longer works Last in touch out again. Life events recorded before “I was there” existed, of a nature with updates_last_in_touch false and without the key owner\'s contact among their participants, now hold user_was_there false, so their contacts keep the date they had.',
            'why' => 'A life event the key owner said they were at could leave Last in touch unchanged because of its nature, such as a wedding they attended.',
            'breaking' => false,
            'changes' => [
                ['field' => 'last_interaction_at', 'change' => 'Changed', 'endpoints' => ['GET /vaults/{vault}/contacts', 'GET /vaults/{vault}/contacts/{contact}']],
                ['field' => 'updates_last_in_touch', 'change' => 'Changed', 'endpoints' => ['GET /life-event-types', 'GET /life-event-types/{lifeEventType}', 'POST /life-event-types', 'PUT /life-event-types/{lifeEventType}']],
            ],
        ],
    ],
];
