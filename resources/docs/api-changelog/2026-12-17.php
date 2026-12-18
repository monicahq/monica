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
            'id' => 'calendars-discovery',
            'kind' => 'Added',
            'group' => 'Calendars',
            'title' => 'List calendars, the months of a year and the days a date comes round',
            'summary' => 'Three endpoints describe the calendars a recurring date can be written in: List calendars, Get the months of a year (with its leap month and the number of days of each month) and List the days a date comes round, which gives the Gregorian equivalent and the next days a date falls on.',
            'why' => 'A client writing a date in another calendar needs the months and days that calendar offers, and the Gregorian days the date falls on.',
            'breaking' => false,
            'changes' => [
                ['field' => 'calendars', 'change' => 'Added', 'endpoints' => ['GET /calendars', 'GET /calendars/{calendar}/years/{year}', 'GET /calendars/{calendar}/occurrences']],
            ],
        ],
        [
            'id' => 'recurring-dates-in-other-calendars',
            'kind' => 'Added',
            'group' => 'Contacts',
            'title' => 'Write a recurring date in another calendar',
            'summary' => 'Every write taking field values gains calendars, keyed by field, and takes a date in another calendar as an object of year, month, day and is_leap_month. The input of a recurring date gains calendar, calendar_date and next_occurrence_on, and entities and life events gain input on each field. Writing to a life event also takes year_is_unknown and month_is_unknown.',
            'why' => 'A birthday kept in the Chinese, Korean, Hebrew, Islamic or Persian calendar falls on a different Gregorian day each year.',
            'breaking' => false,
            'impact' => 'An integration that does not send calendars keeps the calendar a date holds: resending the Gregorian day it read changes nothing. input.value is null for a date in another calendar whose year is unknown, since it has no Gregorian equivalent.',
            'changes' => [
                ['field' => 'calendars', 'change' => 'Added', 'endpoints' => ['PUT /vaults/{vault}/contacts/{contact}/sections/{section}', 'POST /vaults/{vault}/entity-types/{entityType}/entities', 'PUT /vaults/{vault}/entities/{entity}', 'POST /vaults/{vault}/life-events', 'PUT /vaults/{vault}/life-events/{lifeEvent}', 'POST /vaults/{vault}/groups/{group}/life-events']],
                ['field' => 'input', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/contacts/{contact}/pages', 'GET /vaults/{vault}/entity-types/{entityType}/entities', 'GET /vaults/{vault}/entities/{entity}', 'GET /vaults/{vault}/life-events', 'GET /vaults/{vault}/life-events/{lifeEvent}', 'GET /vaults/{vault}/groups/{group}/life-events']],
            ],
        ],
        [
            'id' => 'possession-photos',
            'kind' => 'Added',
            'group' => 'Possessions',
            'title' => 'Photos of a possession',
            'summary' => 'A possession holds up to 10 photos, one of them the main photo. Six endpoints list them, add them, choose the main one, remove one, and download a photo or its 256 pixel square preview. Each uploaded photo is scaled down to at most 2048 pixels on its longest side and stored as WebP without its EXIF data. The possession object gains photos, the same photo objects, the main photo first.',
            'why' => 'The page of a possession shows its photos, and everything the screen does has to be doable through the API.',
            'breaking' => false,
            'changes' => [
                ['field' => 'photos', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/possessions', 'GET /vaults/{vault}/possessions/{possession}', 'POST /vaults/{vault}/possessions', 'PUT /vaults/{vault}/possessions/{possession}', 'PUT /vaults/{vault}/possessions/{possession}/position', 'PUT /vaults/{vault}/possessions/{possession}/values']],
                ['field' => 'possession_photo', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/possessions/{possession}/photos', 'POST /vaults/{vault}/possessions/{possession}/photos', 'PUT /vaults/{vault}/possessions/{possession}/photos/{photo}/main', 'DELETE /vaults/{vault}/possessions/{possession}/photos/{photo}', 'GET /vaults/{vault}/possessions/{possession}/photos/{photo}/content', 'GET /vaults/{vault}/possessions/{possession}/photos/{photo}/preview']],
            ],
        ],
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
