<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'date' => '2026-12-06',
    'entries' => [
        [
            'id' => 'support-reply-drafts',
            'kind' => 'Added',
            'group' => 'Support administration',
            'title' => 'Prepare a reply to a support request as a draft',
            'summary' => 'An administrator saves a draft reply to a support request, then sends it or discards it. Saving reaches nobody and changes nothing about the request. Sending goes out exactly as a reply does, signed by whoever sends it. Reading a request returns its reply_draft, and every row of the queue says in has_draft whether it holds one.',
            'why' => 'A reply was sent the moment it was written, so an answer could not be prepared, written by an assistant, or read by somebody else before it reached the person who asked.',
            'breaking' => false,
            'changes' => [
                ['field' => 'reply_draft', 'change' => 'Added', 'endpoints' => ['GET /admin/support-requests/{supportRequest}']],
                ['field' => 'has_draft', 'change' => 'Added', 'endpoints' => ['GET /admin/support-requests']],
                ['field' => 'support_reply_draft', 'change' => 'Added', 'endpoints' => ['PUT /admin/support-requests/{supportRequest}/draft', 'DELETE /admin/support-requests/{supportRequest}/draft', 'POST /admin/support-requests/{supportRequest}/draft/send']],
            ],
        ],
    ],
];
