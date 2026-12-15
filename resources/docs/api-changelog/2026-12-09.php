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
        [
            'id' => 'me-preferences',
            'kind' => 'Added',
            'group' => 'Your profile',
            'title' => 'Change your language, formats and links',
            'summary' => 'A new endpoint changes the language, the clock, the date and number formats and the links of the user, as the Preferences screen does. A field left out keeps its value, and a format sent as null follows the language again. The user object now also says how links are written, in uses_readable_addresses.',
            'why' => 'The mobile apps manage the preferences of the account, and the API could only change the time zone and the list of vaults.',
            'breaking' => false,
            'changes' => [
                ['field' => 'locale, time_format, date_format, number_format, uses_readable_addresses', 'change' => 'Added', 'endpoints' => ['PUT /me/preferences']],
                ['field' => 'uses_readable_addresses', 'change' => 'Added', 'endpoints' => ['GET /me', 'PUT /me', 'PUT /me/preferences', 'PUT /me/timezone', 'PUT /me/vault-list', 'PUT /me/contact-list-view', 'PUT /me/welcome', 'PUT /me/full-access-offer', 'PUT /me/email', 'POST /me/photo', 'DELETE /me/photo']],
            ],
        ],
        [
            'id' => 'languages-and-time-zones',
            'kind' => 'Added',
            'group' => 'Templates',
            'title' => 'List languages and time zones',
            'summary' => 'Two new endpoints list what the Preferences screen offers: the languages of the instance, each with the date and number formats it follows, and the time zones of its search, each with its city and its country in the language of the request.',
            'why' => 'A client choosing a language or a time zone needed the same lists as the web, without copying them.',
            'breaking' => false,
            'changes' => [
                ['field' => 'languages', 'change' => 'Added', 'endpoints' => ['GET /languages']],
                ['field' => 'timezones', 'change' => 'Added', 'endpoints' => ['GET /timezones']],
            ],
        ],
    ],
];
