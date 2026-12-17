<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'date' => '2026-12-15',
    'entries' => [
        [
            'id' => 'groups-vcard',
            'kind' => 'Added',
            'group' => 'Groups',
            'title' => 'Get a group as a vCard',
            'summary' => 'A new endpoint, GET /vaults/{vault}/groups/{group}/vcard, returns the card of a group followed by the card of every current member, the same file the group page downloads. Values of sensitive fields are left out unless the key carries the sensitive fields scope.',
            'why' => 'The group page could already download its people as one vCard file, and an app should be able to do the same without asking for each contact one by one.',
            'breaking' => false,
            'changes' => [
                ['field' => 'vcard', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/groups/{group}/vcard']],
            ],
        ],
    ],
];
