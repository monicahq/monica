<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

$tasks = '/vaults/{vault}/tasks';
$task = "{$tasks}/{task}";

$reminderEndpoints = [
    'GET /vaults/{vault}/reminders',
    'GET /vaults/{vault}/contacts/{contact}/reminders',
    'POST /vaults/{vault}/contacts/{contact}/reminders',
    'GET /vaults/{vault}/contacts/{contact}/reminders/{reminder}',
    'PUT /vaults/{vault}/contacts/{contact}/reminders/{reminder}',
    'PUT /vaults/{vault}/contacts/{contact}/reminders/{reminder}/activation',
    'GET /vaults/{vault}/groups/{group}/reminders',
    'POST /vaults/{vault}/groups/{group}/reminders',
    'GET /vaults/{vault}/groups/{group}/reminders/{reminder}',
    'PUT /vaults/{vault}/groups/{group}/reminders/{reminder}',
];

$dateEndpoints = [
    'GET /vaults/{vault}/reminder-occurrences',
    'GET /vaults/{vault}/contacts/{contact}/reminder-occurrences',
    'PUT /vaults/{vault}/contacts/{contact}/reminder-occurrences/{occurrence}/answer',
    'GET /vaults/{vault}/groups/{group}/reminder-occurrences',
    'PUT /vaults/{vault}/groups/{group}/reminder-occurrences/{occurrence}/answer',
];

return [
    'date' => '2027-01-01',
    'entries' => [
        [
            'id' => 'tasks',
            'kind' => 'Added',
            'group' => 'Tasks',
            'title' => 'Keep the tasks of a vault',
            'summary' => 'A vault holds tasks. Each has a title, and can have a day, assignees, links to the records it is about, other tasks that come first, and reminders of its own. The list takes filters that combine with one another.',
            'why' => 'What you have to do for somebody had no place next to them.',
            'changes' => [
                ['field' => 'tasks', 'change' => 'Added', 'endpoints' => ["GET {$tasks}", "POST {$tasks}", "GET {$task}", "PUT {$task}", "DELETE {$task}"]],
                ['field' => 'status', 'change' => 'Added', 'endpoints' => ["PUT {$task}/completion", "PUT {$task}/cancellation", "PUT {$task}/reopening"]],
                ['field' => 'assignees', 'change' => 'Added', 'endpoints' => ["GET {$task}/assignees", "POST {$task}/assignees", "PUT {$task}/assignees", "DELETE {$task}/assignees/{user}"]],
                ['field' => 'links', 'change' => 'Added', 'endpoints' => ["GET {$task}/links", "POST {$task}/links", "DELETE {$task}/links/{link}", 'GET /vaults/{vault}/task-link-kinds']],
                ['field' => 'relationships', 'change' => 'Added', 'endpoints' => ["GET {$task}/relationships", "POST {$task}/relationships", "DELETE {$task}/relationships/{relationship}"]],
                ['field' => 'reminders', 'change' => 'Added', 'endpoints' => ["GET {$task}/reminders", "POST {$task}/reminders", "GET {$task}/reminders/{reminder}", "PUT {$task}/reminders/{reminder}", "DELETE {$task}/reminders/{reminder}", "PUT {$task}/reminder-occurrences/{occurrence}/answer"]],
                ['field' => 'open_task_count', 'change' => 'Added', 'endpoints' => ['GET /vaults', 'POST /vaults', 'GET /vaults/{vault}', 'PUT /vaults/{vault}']],
            ],
        ],
        [
            'id' => 'reminders-creating-tasks',
            'kind' => 'Added',
            'group' => 'Tasks',
            'title' => 'A reminder can create a task each time it falls due',
            'summary' => 'A reminder about a contact, a record or a group can create a task on each of its dates to come, assigned to the people you name. The task says in generated_from which reminder and which date it comes from, and the reminder says in requires_action and task_assignees what it creates.',
            'why' => 'A reminder told you something was due, and nothing was left to tick once you had read it.',
            'changes' => [
                ['field' => 'task-generation', 'change' => 'Added', 'endpoints' => ['PUT /vaults/{vault}/reminders/{reminder}/task-generation']],
                ['field' => 'requires_action, task_assignees', 'change' => 'Added', 'endpoints' => $reminderEndpoints],
            ],
        ],
        [
            'id' => 'reminders-about-tasks',
            'kind' => 'Changed',
            'group' => 'Reminders',
            'title' => 'The reminders of a vault include those about tasks',
            'summary' => 'The reminders and the dates of a vault also list those about a task, named in the new task attribute. about=task keeps only those reminders. Every reminder also says in recipients and notifies_assignees who a reminder about a task is sent to, and a reminder or a date stopped because its task was completed or cancelled says task_closed.',
            'why' => 'A reminder about a task is waited for and answered like any other.',
            'breaking' => true,
            'impact' => 'An integration that expects one of contact, entity or group on every reminder of a vault finds all three null on a reminder about a task, and a subject of type task on its dates. One that refuses unknown values of inactive_reason or cancelled_reason has to accept task_closed.',
            'changes' => [
                ['field' => 'task', 'change' => 'Added', 'endpoints' => [...$reminderEndpoints, ...$dateEndpoints]],
                ['field' => 'recipients, notifies_assignees', 'change' => 'Added', 'endpoints' => $reminderEndpoints],
                ['field' => 'about', 'change' => 'Changed', 'endpoints' => ['GET /vaults/{vault}/reminders']],
                ['field' => 'subject.type', 'change' => 'Changed', 'endpoints' => ['GET /vaults/{vault}/reminder-occurrences']],
                ['field' => 'inactive_reason', 'change' => 'Changed', 'endpoints' => $reminderEndpoints],
                ['field' => 'cancelled_reason', 'change' => 'Changed', 'endpoints' => $dateEndpoints],
            ],
        ],
    ],
];
