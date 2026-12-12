<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'date' => '2026-12-12',
    'entries' => [
        [
            'id' => 'dashboard-expanded-sections',
            'kind' => 'Added',
            'group' => 'Your profile',
            'title' => 'Read and set the open dashboard sections',
            'summary' => 'A new endpoint, PUT /me/dashboard-sections, sets which sections of the vault dashboard side column stay open, and the user object returns the choice as dashboard_expanded_sections. Every section starts closed.',
            'why' => 'The dashboard now keeps what needs attention, the people to keep in touch with, the favourites and the people recently viewed in a side column, and somebody who opens a section on one device expects it open on the next.',
            'breaking' => false,
            'changes' => [
                ['field' => 'dashboard_expanded_sections', 'change' => 'Added', 'endpoints' => ['GET /me', 'PUT /me', 'PUT /me/contact-list-view', 'PUT /me/dashboard-sections', 'PUT /me/welcome', 'PUT /me/full-access-offer', 'PUT /me/timezone', 'POST /me/photo']],
            ],
            'example' => [
                'label' => 'PUT me/dashboard-sections',
                'after' => '{ "expanded": ["attention", "favourites"] }',
            ],
        ],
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
