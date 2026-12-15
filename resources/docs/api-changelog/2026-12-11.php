<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'date' => '2026-12-11',
    'entries' => [
        [
            'id' => 'imports-into-a-vault',
            'kind' => 'Added',
            'group' => 'Imports',
            'title' => 'Import a vCard file into a vault',
            'summary' => 'Sending a file takes an optional vault, by its slug or its id. The import is then bound to it: vault answers that vault from the start, only a vCard file is read and any other kind ends as refused, and starting the import needs neither vault nor vault_name. Naming another vault or a new one when starting it answers 422.',
            'why' => 'Somebody importing contacts from inside a vault already knows where they go, and should not be asked again or be able to send them somewhere else by mistake.',
            'breaking' => false,
            'changes' => [
                ['field' => 'vault', 'change' => 'Added', 'endpoints' => ['POST /imports']],
                ['field' => 'vault', 'change' => 'Changed', 'endpoints' => ['GET /imports/{accountImport}', 'POST /imports', 'PUT /imports/{accountImport}']],
                ['field' => 'vault, vault_name', 'change' => 'Changed', 'endpoints' => ['PUT /imports/{accountImport}']],
            ],
        ],
        [
            'id' => 'contacts-deceased',
            'kind' => 'Added',
            'group' => 'Contacts',
            'title' => 'Mark a contact as deceased',
            'summary' => 'A contact carries is_deceased and deceased_on, the date of death in three parts any of which can be unknown. Three endpoints mark a contact as deceased, change the date and remove the status. For a deceased contact, age is the age at death and next_birthday_on is null. Both lists of contacts take a deceased filter, living or deceased, and a summary carries is_deceased.',
            'why' => 'Death is not deletion and not archiving: a contact who died keeps their history, and Monica stops wishing them a happy birthday or suggesting a call.',
            'breaking' => false,
            'changes' => [
                ['field' => 'is_deceased, deceased_on', 'change' => 'Added', 'endpoints' => []],
                ['field' => 'age, next_birthday_on', 'change' => 'Changed', 'endpoints' => []],
                ['field' => 'deceased', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/contacts', 'GET /vaults/{vault}/contact-summaries']],
                ['field' => 'is_deceased', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/contact-summaries']],
                ['field' => 'Endpoint', 'change' => 'Added', 'endpoints' => ['POST /vaults/{vault}/contacts/{contact}/deceased', 'PUT /vaults/{vault}/contacts/{contact}/deceased', 'DELETE /vaults/{vault}/contacts/{contact}/deceased']],
            ],
        ],
        [
            'id' => 'reminders-contact-deceased',
            'kind' => 'Added',
            'group' => 'Reminders',
            'title' => 'Reminders suspended by a death',
            'summary' => 'inactive_reason takes a new value, contact_deceased, for a reminder suspended when its contact was marked as deceased. A new endpoint reactivates one such reminder.',
            'why' => 'Somebody can choose to keep a reminder after all, without removing the deceased status.',
            'breaking' => false,
            'impact' => 'An integration that refuses an inactive_reason it does not know has to accept contact_deceased.',
            'changes' => [
                ['field' => 'inactive_reason', 'change' => 'Changed', 'endpoints' => []],
                ['field' => 'Endpoint', 'change' => 'Added', 'endpoints' => ['PUT /vaults/{vault}/contacts/{contact}/reminders/{reminder}/activation']],
            ],
        ],
    ],
];
