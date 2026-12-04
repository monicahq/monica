<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'date' => '2026-12-03',
    'entries' => [
        [
            'id' => 'contact-pages',
            'kind' => 'Added',
            'group' => 'Contacts',
            'title' => 'Read what is written on a contact, page by page',
            'summary' => 'GET /vaults/{vault}/contacts/{contact}/pages returns every page of the contact’s template, its sections and each field with its value. A field gives value, the wording the contact page shows, and input, the value in the shape Save a section of a contact takes back, so a value can be read, changed and sent back without guessing its shape. A repeating field lists its rows. Sensitive values need the sensitive fields scope.',
            'why' => 'An application could save a section of a contact but could not read what the sections held, short of parsing the Markdown export.',
            'breaking' => false,
            'changes' => [
                ['field' => 'contact_pages', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/contacts/{contact}/pages']],
            ],
        ],
        [
            'id' => 'support-issue-links',
            'kind' => 'Added',
            'group' => 'Support administration',
            'title' => 'Link a support request to the GitHub issues it waits on',
            'summary' => 'An administrator links a support request to one or more GitHub issues or pull requests, and unlinks them. Reading a request returns its issue_links, and the queue can be filtered on linked=yes or linked=no.',
            'why' => 'Many requests wait on work tracked in GitHub, and nothing said which issue, so nobody knew whom to write back to when it shipped.',
            'breaking' => false,
            'changes' => [
                ['field' => 'issue_links', 'change' => 'Added', 'endpoints' => ['GET /admin/support-requests/{supportRequest}']],
                ['field' => 'linked', 'change' => 'Added', 'endpoints' => ['GET /admin/support-requests']],
                ['field' => 'support_issue_link', 'change' => 'Added', 'endpoints' => ['POST /admin/support-requests/{supportRequest}/issue-links', 'DELETE /admin/support-requests/{supportRequest}/issue-links/{issueLink}']],
            ],
        ],
        [
            'id' => 'support-request-issue-links',
            'kind' => 'Added',
            'group' => 'Support requests',
            'title' => 'See the GitHub issues your support request waits on',
            'summary' => 'Reading or opening one of your support requests returns its issue_links: each GitHub issue the support team linked it to, with its reference, its address and when it was linked. Unlinked issues and who linked them are left out.',
            'why' => 'The support team could link a request to the work it waits on, but the person who asked could not see it.',
            'breaking' => false,
            'changes' => [
                ['field' => 'issue_links', 'change' => 'Added', 'endpoints' => ['GET /support-requests/{supportRequest}', 'POST /support-requests']],
            ],
        ],
        [
            'id' => 'entity-date-reminders',
            'kind' => 'Added',
            'group' => 'Kinds of record',
            'title' => 'Set a reminder on the date of a record',
            'summary' => 'Creating or updating a record takes reminders, keyed by the id of a date field, in the shape Save a section of a contact takes: the settings of the reminder, or null to take it away. A date left out of reminders keeps its reminder. Listing a vault\'s reminders accepts about=entity, and a reminder and each of its dates now carry entity, the record it is about.',
            'why' => 'A record of a type you invented, such as an animal, could hold a date of birth but nothing could remind you of it.',
            'breaking' => false,
            'changes' => [
                ['field' => 'reminders', 'change' => 'Added', 'endpoints' => ['POST /vaults/{vault}/entity-types/{entityType}/entities', 'PUT /vaults/{vault}/entities/{entity}']],
                ['field' => 'about', 'change' => 'Changed', 'endpoints' => ['GET /vaults/{vault}/reminders']],
                ['field' => 'entity', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/reminders', 'GET /vaults/{vault}/reminder-occurrences', 'GET /vaults/{vault}/contacts/{contact}/reminder-occurrences', 'GET /vaults/{vault}/groups/{group}/reminder-occurrences', 'PUT /vaults/{vault}/contacts/{contact}/reminder-occurrences/{occurrence}/answer', 'PUT /vaults/{vault}/groups/{group}/reminder-occurrences/{occurrence}/answer']],
            ],
        ],
    ],
];
