<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'date' => '2026-12-23',
    'entries' => [
        [
            'id' => 'notification-channel-proof-destination',
            'kind' => 'Changed',
            'group' => 'Notification channels',
            'title' => 'A new destination has to be proved before anything is sent to it',
            'summary' => 'Asking for a code with a destination other than the one saved now throws away the proof and switches the channel off. Confirm the code, then switch the channel on again. A request answered with 422 leaves the destination as it was.',
            'why' => 'The destination was saved even when the request was refused, and it kept the proof given for the previous one.',
            'breaking' => false,
            'changes' => [
                ['field' => 'destination', 'change' => 'Changed', 'endpoints' => ['POST /notification-channels/{channel}/proof']],
            ],
        ],
        [
            'id' => 'sensitive-fields-scope-on-writes',
            'kind' => 'Changed',
            'group' => 'Contacts',
            'title' => 'Writing a sensitive field needs the sensitive fields scope',
            'summary' => 'A key without the sensitive-fields scope, a connected assistant included, now gets 422 when it writes or clears a sensitive field, or a repeating field holding one. Leaving the field out keeps what it holds. The same key gets 422 when it stops marking a field as sensitive, publishes a version that does, or moves records to a version or a template that would show such a value.',
            'why' => 'Such a key could overwrite values it was not allowed to read, learn whether a value existed, or make a sensitive field readable by changing its template.',
            'breaking' => true,
            'impact' => 'An integration that writes sensitive fields needs a key holding the scope. One that sends every field back should leave out those whose is_hidden is true.',
            'changes' => [
                ['field' => 'fields', 'change' => 'Changed', 'endpoints' => ['PUT /vaults/{vault}/contacts/{contact}/sections/{section}', 'POST /vaults/{vault}/entity-types/{entityType}/entities', 'PUT /vaults/{vault}/entities/{entity}', 'POST /vaults/{vault}/life-events', 'PUT /vaults/{vault}/life-events/{lifeEvent}', 'POST /vaults/{vault}/groups/{group}/life-events']],
                ['field' => 'is_sensitive', 'change' => 'Changed', 'endpoints' => ['PUT /templates/{template}/versions/{version}/sections/{section}/fields/{field}']],
            ],
        ],
    ],
];
