<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'date' => '2026-12-10',
    'entries' => [
        [
            'id' => 'imports-vcard-file',
            'kind' => 'Added',
            'group' => 'Imports',
            'title' => 'Import a vCard file',
            'summary' => 'An import now accepts a vCard file holding one or more cards, and answers vcard as its source_format. Starting it takes add_contacts_already_held, true to add again the cards the chosen vault already holds and false or left out to leave them out. The import carries contacts_already_held, the vaults that hold such cards and how many, and each record left out of a vCard import carries its name and its card_number. me_contact answers 422 for a vCard file.',
            'why' => 'The only files an import read were exports of Monica, so somebody arriving from a phone or a mail provider typed each contact in by hand.',
            'breaking' => false,
            'changes' => [
                ['field' => 'file', 'change' => 'Changed', 'endpoints' => ['POST /imports']],
                ['field' => 'add_contacts_already_held', 'change' => 'Added', 'endpoints' => ['PUT /imports/{accountImport}']],
                ['field' => 'contacts_already_held', 'change' => 'Added', 'endpoints' => ['GET /imports/{accountImport}', 'POST /imports', 'PUT /imports/{accountImport}', 'DELETE /imports/{accountImport}']],
                ['field' => 'name', 'change' => 'Added', 'endpoints' => ['GET /imports/{accountImport}/report']],
                ['field' => 'card_number', 'change' => 'Added', 'endpoints' => ['GET /imports/{accountImport}/report']],
            ],
        ],
    ],
];
