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
    ],
];
