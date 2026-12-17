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
        [
            'id' => 'me-uses-gravatar',
            'kind' => 'Added',
            'group' => 'Your profile',
            'title' => 'Choose whether contacts without a photo use Gravatar',
            'summary' => 'The user object gains uses_gravatar, false until it is turned on, and Change your preferences takes it. While it is true, a contact without a photo is drawn with the Gravatar of one of their email addresses rather than their initials.',
            'why' => 'The Preferences screen offers the choice, and everything the screen does has to be doable through the API.',
            'breaking' => false,
            'changes' => [
                ['field' => 'uses_gravatar', 'change' => 'Added', 'endpoints' => ['GET /me', 'PUT /me', 'PUT /me/preferences']],
            ],
        ],
        [
            'id' => 'contacts-avatar-always-an-image',
            'kind' => 'Changed',
            'group' => 'Contacts',
            'title' => 'The picture of a contact is always an image',
            'summary' => 'Get the picture of a contact now answers the photo, else the Gravatar when uses_gravatar is on, else an SVG of the initials, with an X-Avatar-Source header saying which. It no longer answers 404 for a contact without a photo. Every contact gains avatar_url, the address of that picture.',
            'why' => 'An app can draw every contact from one address without knowing whether a photo, a Gravatar or the initials stand behind it.',
            'breaking' => true,
            'impact' => 'An integration that read a 404 from Get the picture of a contact as "draw the initials" now receives an image. Read X-Avatar-Source, or the avatar field of the contact, which stays null without a photo.',
            'changes' => [
                ['field' => 'avatar_url', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/contacts', 'GET /vaults/{vault}/contacts/{contact}']],
                ['field' => 'avatar', 'change' => 'Changed', 'endpoints' => ['GET /vaults/{vault}/contacts/{contact}/avatar']],
            ],
        ],
    ],
];
