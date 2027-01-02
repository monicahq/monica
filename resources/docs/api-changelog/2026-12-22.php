<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'date' => '2026-12-22',
    'entries' => [
        [
            'id' => 'life-event-relation-entity-type',
            'kind' => 'Changed',
            'group' => 'Life event types',
            'title' => 'A relation field of a life event type can point at an entity type',
            'summary' => 'settings.relation_target now takes entity: followed by the id of an entity type. A field sent back with its key may say entity alone to keep the type it has. A target that names no entity type of the account answers 422.',
            'why' => 'The endpoint only understood a number the API never gives out, and answered 500 to anything else.',
            'breaking' => false,
            'changes' => [
                ['field' => 'settings.relation_target', 'change' => 'Changed', 'endpoints' => ['PUT /life-event-types/{lifeEventType}/fields']],
            ],
        ],
    ],
];
