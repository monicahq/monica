<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'date' => '2026-12-07',
    'entries' => [
        [
            'id' => 'life-event-presence-decides-participation',
            'kind' => 'Changed',
            'group' => 'Life events',
            'title' => 'Whether you were there decides whether you took part',
            'summary' => 'user_was_there now decides whether the contact that represents the person the key belongs to is one of the participants: true adds it, false takes it out, even when it is sent among the participants. Left out of a new life event, it is true exactly when that contact is among the participants, where it used to be true. False on a life event recorded for that contact answers 422. A life event recorded on a group follows the same rule from the participants sent.',
            'why' => 'Whether you were there and whether your own contact took part were two answers to one question, and they could disagree: an event you attended was missing from your own page, and one you missed could list you.',
            'breaking' => true,
            'impact' => 'An integration that left user_was_there out of a new life event, without the contact that represents the person among the participants, now records them as not there. Send true to say they were. One that sends false for a life event recorded for that contact now gets 422.',
            'changes' => [
                ['field' => 'user_was_there', 'change' => 'Changed', 'endpoints' => [
                    'POST /vaults/{vault}/life-events',
                    'PUT /vaults/{vault}/life-events/{lifeEvent}',
                    'POST /vaults/{vault}/groups/{group}/life-events',
                ]],
            ],
        ],
        [
            'id' => 'file-fields-everywhere',
            'kind' => 'Added',
            'group' => 'Contacts',
            'title' => 'Send, keep, replace and remove the files of every field',
            'summary' => 'Saving a section of a contact, recording a life event on a contact or on a group, changing a life event, and updating a record now take a file for a file, an image or an avatar field, sent as multipart form data under fields[id]. An update carrying a file is sent as a POST with a _method field set to PUT. A file field left out keeps its file, one sent empty loses it, and a new file replaces it.',
            'why' => 'A file could be attached to a contact, a life event or a record in the application but not through the API, apart from creating a record, so an import tool could not carry the photos and documents it had.',
            'breaking' => false,
            'changes' => [
                ['field' => 'fields', 'change' => 'Changed', 'endpoints' => [
                    'PUT /vaults/{vault}/contacts/{contact}/sections/{section}',
                    'POST /vaults/{vault}/life-events',
                    'PUT /vaults/{vault}/life-events/{lifeEvent}',
                    'POST /vaults/{vault}/groups/{group}/life-events',
                    'PUT /vaults/{vault}/entities/{entity}',
                ]],
            ],
        ],
        [
            'id' => 'file-fields-read-and-download',
            'kind' => 'Added',
            'group' => 'Life events',
            'title' => 'Read and download the files of life events and records',
            'summary' => 'Every value of a life event and of a record now carries file, the same object a contact\'s pages give: the id, the name, the type, the size and content, the address the file is downloaded from. value still holds the name of the file. Two endpoints send the content of those files.',
            'why' => 'A life event or a record gave the name of a file and nothing else, so the file itself could not be read back.',
            'breaking' => false,
            'changes' => [
                ['field' => 'fields[].file', 'change' => 'Added', 'endpoints' => [
                    'GET /vaults/{vault}/life-events',
                    'GET /vaults/{vault}/life-events/{lifeEvent}',
                    'GET /vaults/{vault}/entity-types/{entityType}/entities',
                    'GET /vaults/{vault}/entities/{entity}',
                ]],
                ['field' => 'file content', 'change' => 'Added', 'endpoints' => [
                    'GET /vaults/{vault}/life-events/{lifeEvent}/files/{file}/content',
                    'GET /vaults/{vault}/entities/{entity}/files/{file}/content',
                ]],
            ],
        ],
        [
            'id' => 'contact-pages-field-offers',
            'kind' => 'Added',
            'group' => 'Contacts',
            'title' => 'Say what each field of a contact page takes',
            'summary' => 'Every field of the pages of a contact now carries offer, what Save a section of a contact takes for it: the items of a choice and the labels of an email, a phone or an address, whether a multiple choice takes new choices, the bounds of a number, the files a file or an image accepts and whether uploads are available, what a relation points at, the least and most rows of a repeating field and its fields, whether a date takes a reminder and whether its year may be unknown. A date followed by an active reminder also carries reminder_input, its settings in the shape the reminders of the save take. A sensitive field hidden from the key carries neither.',
            'why' => 'A client could read and send back the values of a contact, but not build the inputs of a field without reading the template and its lists, which are settings a key may not reach.',
            'breaking' => false,
            'changes' => [
                ['field' => 'pages[].sections[].fields[].offer', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/contacts/{contact}/pages']],
                ['field' => 'pages[].sections[].fields[].reminder_input', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/contacts/{contact}/pages']],
            ],
        ],
        [
            'id' => 'keep-in-touch-rhythms',
            'kind' => 'Added',
            'group' => 'Keep in touch',
            'title' => 'Say how often to reconnect with a contact',
            'summary' => 'A contact can carry a rhythm, such as every month or every 45 days, read, created, changed and deleted at /vaults/{vault}/contacts/{contact}/rhythm. The answer gives Last in touch, the next suggested day and where things stand today. A suggestion can be snoozed until a day and the snooze cancelled. A vault lists the people who need attention, those coming up, or everybody with a rhythm.',
            'why' => 'Keep in touch reached the application, and a client had no way to set a rhythm or to read who is due.',
            'breaking' => false,
            'changes' => [
                ['field' => 'contact_rhythm', 'change' => 'Added', 'endpoints' => [
                    'GET /vaults/{vault}/keep-in-touch',
                    'GET /vaults/{vault}/contacts/{contact}/rhythm',
                    'POST /vaults/{vault}/contacts/{contact}/rhythm',
                    'PUT /vaults/{vault}/contacts/{contact}/rhythm',
                    'DELETE /vaults/{vault}/contacts/{contact}/rhythm',
                    'PUT /vaults/{vault}/contacts/{contact}/rhythm/snooze',
                    'DELETE /vaults/{vault}/contacts/{contact}/rhythm/snooze',
                ]],
            ],
        ],
        [
            'id' => 'keep-in-touch-digest-preference',
            'kind' => 'Added',
            'group' => 'Notification channels',
            'title' => 'Choose how often the Keep in touch email is sent',
            'summary' => 'The notification preferences carry keep_in_touch_digest: off, daily or weekly. It is off unless somebody chose otherwise, and the change takes it in the same request as the other preferences.',
            'why' => 'The email listing the people to reconnect with is chosen in the settings, and an integration reading or changing the preferences had no way to reach it.',
            'breaking' => false,
            'changes' => [
                ['field' => 'keep_in_touch_digest', 'change' => 'Added', 'endpoints' => [
                    'GET /notification-preferences',
                    'PUT /notification-preferences',
                ]],
            ],
        ],
    ],
];
