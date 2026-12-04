<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'date' => '2026-12-02',
    'entries' => [
        [
            'id' => 'vault-trash',
            'kind' => 'Added',
            'group' => 'Trash',
            'title' => 'List, restore and delete for good what waits in the trash of a vault',
            'summary' => 'Whatever is deleted from a vault now waits 30 days in its trash. List it, restore one item with everything deleted at the same time as it, delete one item for good, or empty the trash. Deleting a person now also sends their relationships, group memberships, reminders and the life events nobody else takes part in to the trash, and deleting a group its memberships, notes, files and reminders. A record of an entity type can now be deleted.',
            'why' => 'Vault settings now have a Trash tab, and everything the application does can be done through the API.',
            'breaking' => false,
            'changes' => [
                ['field' => 'trash_item', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/trash', 'PUT /vaults/{vault}/trash/{kind}/{item}/restoration', 'DELETE /vaults/{vault}/trash/{kind}/{item}', 'DELETE /vaults/{vault}/trash']],
                ['field' => 'entity_deletion', 'change' => 'Added', 'endpoints' => ['DELETE /vaults/{vault}/entities/{entity}']],
            ],
        ],
        [
            'id' => 'contacts-sort-last-viewed',
            'kind' => 'Added',
            'group' => 'Contacts',
            'title' => 'Contacts can be ordered by when their page was last viewed',
            'summary' => 'sort=last-viewed orders the contacts of a vault by when you last opened their page, the date the Recently viewed block of a vault reads. With direction=desc the contact you opened last comes first. A contact whose page was never opened is at the end whichever direction is asked for.',
            'why' => 'An application could not list the people you looked at last, which the vault dashboard of the web application already shows.',
            'breaking' => false,
            'changes' => [
                ['field' => 'sort=last-viewed', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/contacts']],
            ],
        ],
    ],
];
