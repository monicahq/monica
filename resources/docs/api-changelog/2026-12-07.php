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
    ],
];
