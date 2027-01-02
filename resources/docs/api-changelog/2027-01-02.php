<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'date' => '2027-01-02',
    'entries' => [
        [
            'id' => 'contact-records-by-type',
            'kind' => 'Added',
            'group' => 'Kinds of record',
            'title' => 'Filter the records naming a contact by type',
            'summary' => 'The list of the records that name a contact takes entity_types, a list of type ids, and answers with the records of any of them. Without it, the list is the same as before.',
            'why' => 'The contact’s page filters its profiles by type, and an integration can ask for the same records.',
            'changes' => [
                ['field' => 'entity_types', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/contacts/{contact}/entities']],
            ],
        ],
    ],
];
