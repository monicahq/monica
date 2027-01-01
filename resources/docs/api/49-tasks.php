<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\ViewModels\Docs\ApiDocsFields;
use App\ViewModels\Docs\ApiDocsViewModel;

$base = ApiDocsViewModel::baseUrl();

$rateLimit = 'Sixty requests per minute, per user, shared by every key and device.';

$vaultSlug = 'dunder-mifflin';
$venueId = '4f8b1d62-7c3e-4a95-b0d8-2e6f9a1c5b73';
$invitationsId = '9d3c7e15-2a4f-4b68-8e91-6b0d5f2a7c84';
$contactId = '5c2a9e17-3d4b-4f61-8a0c-7e9b2d146f53';
$linkId = 'b1e6a840-5d27-4c93-9f3b-7a8c0e4d2f16';
$relationshipId = 'd70f2c9b-8e14-4a3d-b652-1c9e7f5a0b38';
$pamId = '12';
$address = "/vaults/{$vaultSlug}/tasks/{$venueId}";

$pam = ['id' => $pamId, 'name' => 'Pam Beesly'];

$venue = [
    'type' => 'task',
    'id' => $venueId,
    'attributes' => [
        'title' => 'Book a room for the Dundies',
        'description' => 'Ask for the back room at Chili’s.',
        'status' => 'pending',
        'due_date' => '2027-02-15',
        'is_overdue' => false,
        'is_blocked' => false,
        'assignees' => [$pam],
        'links' => [
            ['id' => $linkId, 'type' => 'contact', 'record' => ['id' => $contactId, 'name' => 'Michael Scott']],
        ],
        'relationships' => [
            ['id' => $relationshipId, 'type' => 'blocks', 'task' => ['id' => $invitationsId, 'title' => 'Send the invitations', 'status' => 'pending']],
        ],
        'created_by' => $pam,
        'completed_by' => null,
        'cancelled_by' => null,
        'completed_at' => null,
        'cancelled_at' => null,
        'created_at' => 1798819200,
        'updated_at' => 1798819200,
    ],
    'links' => ['self' => $base.$address],
];

$with = fn (array $attributes): array => [...$venue, 'attributes' => [...$venue['attributes'], ...$attributes]];

$attributes = [
    ['name' => 'title', 'type' => 'string', 'description' => 'What has to be done, as plain text of up to 255 characters.'],
    ['name' => 'description', 'type' => 'string', 'description' => 'More about it, as Markdown, or null.'],
    ['name' => 'status', 'type' => 'string', 'description' => 'pending, completed or cancelled.'],
    ['name' => 'due_date', 'type' => 'date', 'description' => 'The day it should be done by, as YYYY-MM-DD, or null. It carries no time.'],
    ['name' => 'is_overdue', 'type' => 'boolean', 'description' => 'Whether the task is pending and its day is over, in your own time zone.'],
    ['name' => 'is_blocked', 'type' => 'boolean', 'description' => 'Whether a task that comes directly before it is still pending. It is advice: a blocked task can be completed.'],
    ['name' => 'assignees', 'type' => 'array', 'description' => 'The people expected to do it, each with their id and their name. Empty when nobody is. Somebody who no longer has access to the vault is left out.', 'opaque' => true],
    ['name' => 'links', 'type' => 'array', 'description' => 'The records it is about. Each has the id of the link, the type of the record (one of those List the kinds of record returns) and the record with its id and name. A record in the trash is left out until it is restored.', 'opaque' => true],
    ['name' => 'relationships', 'type' => 'array', 'description' => 'The tasks it is related to. Each has the id of the relationship, its type as seen from this task (relates_to, blocks or blocked_by) and the other task with its id, title and status.', 'opaque' => true],
    ['name' => 'created_by', 'type' => 'object', 'description' => 'Who created it, with their id and name. Null once they no longer have access to the vault.', 'opaque' => true],
    ['name' => 'completed_by', 'type' => 'object', 'description' => 'Who completed it, with their id and name. Null unless the task is completed, and once they no longer have access to the vault.', 'opaque' => true],
    ['name' => 'cancelled_by', 'type' => 'object', 'description' => 'Who cancelled it, with their id and name. Null unless the task is cancelled, and once they no longer have access to the vault.', 'opaque' => true],
    ['name' => 'completed_at', 'type' => 'timestamp', 'description' => 'When it was completed, as a count of seconds since 1970, or null.'],
    ['name' => 'cancelled_at', 'type' => 'timestamp', 'description' => 'When it was cancelled, as a count of seconds, or null.'],
    ['name' => 'created_at', 'type' => 'timestamp', 'description' => 'When it was created, as a count of seconds.'],
    ['name' => 'updated_at', 'type' => 'timestamp', 'description' => 'When it last changed, as a count of seconds, or null.'],
];

$link = [
    'type' => 'task_link',
    'id' => $linkId,
    'attributes' => [
        'type' => 'contact',
        'record' => ['id' => $contactId, 'name' => 'Michael Scott'],
        'created_at' => 1798819200,
    ],
];

$linkAttributes = [
    ['name' => 'type', 'type' => 'string', 'description' => 'The kind of record: contact, entity, group, life_event, possession, note or list.'],
    ['name' => 'record', 'type' => 'object', 'description' => 'The record the task is about.'],
    ['name' => 'record.id', 'type' => 'uuid', 'description' => 'The id of the record, which its own endpoints take.'],
    ['name' => 'record.name', 'type' => 'string', 'description' => 'The name or the title of the record.'],
    ['name' => 'created_at', 'type' => 'timestamp', 'description' => 'When the record was linked, as a count of seconds.'],
];

$relationship = [
    'type' => 'task_relationship',
    'id' => $relationshipId,
    'attributes' => [
        'type' => 'blocks',
        'task' => ['id' => $invitationsId, 'title' => 'Send the invitations', 'status' => 'pending'],
        'created_at' => 1798819200,
    ],
];

$relationshipAttributes = [
    ['name' => 'type', 'type' => 'string', 'description' => 'How the two tasks are related, seen from the task in the address. blocks: it comes first. blocked_by: it waits for the other one. relates_to: neither comes first.'],
    ['name' => 'task', 'type' => 'object', 'description' => 'The other task.'],
    ['name' => 'task.id', 'type' => 'uuid', 'description' => 'The id of the other task.'],
    ['name' => 'task.title', 'type' => 'string', 'description' => 'The title of the other task.'],
    ['name' => 'task.status', 'type' => 'string', 'description' => 'Where the other task stands: pending, completed or cancelled.'],
    ['name' => 'created_at', 'type' => 'timestamp', 'description' => 'When the two tasks were related, as a count of seconds.'],
];

$withoutLinks = fn (array $rows): array => array_values(array_filter($rows, fn (array $row): bool => ! str_starts_with($row['name'], 'data[].links')));

$vaultParam = ['name' => 'vault', 'type' => 'string', 'required' => true, 'description' => 'The vault, named either by the readable name it reports as slug or by its id. A vault of another account answers 404.'];
$taskParam = ['name' => 'task', 'type' => 'uuid', 'required' => true, 'description' => 'The id of the task. A task of another vault or of another account answers 404.'];
$personFilter = 'The id of a person, or me.';
$dayFilter = 'As YYYY-MM-DD.';
$logged = 'The change is written to the account log, without the title of the task.';
$pageParams = [
    ['name' => 'page', 'type' => 'integer', 'required' => false, 'default' => '1', 'description' => 'Which page to read, counting from 1.'],
    ['name' => 'per_page', 'type' => 'integer', 'required' => false, 'default' => (string) config('monica.api_default_items_per_page'), 'description' => 'How many one page holds, up to '.config('monica.api_maximum_items_per_page').'. A larger number is brought down to it.'],
];
$titleParam = ['name' => 'title', 'type' => 'string', 'required' => true, 'description' => 'What has to be done, up to 255 characters. Markup is stripped, and a title left empty once it is stripped is refused with “Give the task a title.”', 'example' => 'Book a room for the Dundies'];
$descriptionParam = ['name' => 'description', 'type' => 'string', 'required' => false, 'description' => 'More about it, as Markdown of up to 200,000 characters. Null clears it.', 'example' => 'Ask for the back room at Chili’s.'];
$dueDateParam = ['name' => 'due_date', 'type' => 'date', 'required' => false, 'description' => 'The day it should be done by, as YYYY-MM-DD. It can be in the past. Null clears it.', 'example' => '2027-02-15'];
$assigneesRefusal = 'Somebody without access to the vault is refused with “That person does not exist.”, and then nobody is changed.';

return [
    'name' => 'Tasks',
    'description' => 'The things you intend to do, kept in a vault next to what they are about. A task is pending, completed or cancelled. It can have a day, people assigned to it, links to records, and other tasks that come first.',
    'sections' => [
        [
            'id' => 'tasks-index',
            'returnFields' => ApiDocsFields::page('task', 'task', 'tasks', $attributes),
            'title' => 'List the tasks of a vault',
            'label' => 'List tasks',
            'method' => 'GET',
            'path' => '/vaults/{vault}/tasks',
            'examplePath' => "/vaults/{$vaultSlug}/tasks",
            'description' => 'List the tasks of a vault, the soonest due first and those without a day last.',
            'body' => [
                'Every filter combines with every other. Days are read in your own time zone, and the day named is left out of before and after.',
                'A contact, a note or a task named by a filter that is not in the vault answers 404.',
            ],
            'rateLimit' => $rateLimit,
            'pathParams' => [$vaultParam],
            'queryParams' => [
                ['name' => 'status', 'type' => 'string', 'required' => false, 'description' => 'pending, completed or cancelled. Every status when left out.'],
                ['name' => 'overdue', 'type' => 'boolean', 'required' => false, 'description' => 'true for the tasks whose day is over, false for the others.'],
                ['name' => 'blocked', 'type' => 'boolean', 'required' => false, 'description' => 'true for the pending tasks waiting for another one, false for the others.'],
                ['name' => 'unassigned', 'type' => 'boolean', 'required' => false, 'description' => 'true for the tasks nobody is assigned to, false for the others.'],
                ['name' => 'has_due_date', 'type' => 'boolean', 'required' => false, 'description' => 'true for the tasks with a day, false for the others.'],
                ['name' => 'link_type', 'type' => 'string', 'required' => false, 'description' => 'Only the tasks linked to this kind of record: contact, entity, group, life_event, possession, note or list.'],
                ['name' => 'link_id', 'type' => 'uuid', 'required' => false, 'description' => 'Only the tasks linked to this record. It needs link_type.'],
                ['name' => 'contact', 'type' => 'string', 'required' => false, 'description' => 'Only the tasks linked to this contact, named by its id or its slug.'],
                ['name' => 'note', 'type' => 'uuid', 'required' => false, 'description' => 'Only the tasks linked to this note.'],
                ['name' => 'assignee', 'type' => 'string', 'required' => false, 'description' => "Only the tasks assigned to this person. {$personFilter}"],
                ['name' => 'created_by', 'type' => 'string', 'required' => false, 'description' => "Only the tasks this person created. {$personFilter}"],
                ['name' => 'completed_by', 'type' => 'string', 'required' => false, 'description' => "Only the tasks this person completed. {$personFilter}"],
                ['name' => 'due_on', 'type' => 'date', 'required' => false, 'description' => "Only the tasks due that day. {$dayFilter}"],
                ['name' => 'due_before', 'type' => 'date', 'required' => false, 'description' => "Only the tasks due before that day. {$dayFilter}"],
                ['name' => 'due_after', 'type' => 'date', 'required' => false, 'description' => "Only the tasks due after that day. {$dayFilter}"],
                ['name' => 'completed_before', 'type' => 'date', 'required' => false, 'description' => "Only the tasks completed before that day. {$dayFilter}"],
                ['name' => 'completed_after', 'type' => 'date', 'required' => false, 'description' => "Only the tasks completed after that day. {$dayFilter}"],
                ['name' => 'related_to', 'type' => 'uuid', 'required' => false, 'description' => 'Only the tasks related to this task, whatever the relationship.'],
                ['name' => 'search', 'type' => 'string', 'required' => false, 'description' => 'Words that all have to appear in the title or the description, up to 255 characters.'],
                ['name' => 'sort', 'type' => 'string', 'required' => false, 'default' => 'due_date', 'description' => 'due_date, created_at, updated_at, completed_at or title. Put - in front to reverse it, as in -created_at.'],
                ...$pageParams,
            ],
            'returns' => 'A page of task objects, and how many there are in all. A vault of another account answers 404.',
            'response' => ['data' => [$venue], 'meta' => ['page' => 1, 'per_page' => 25, 'total' => 1]],
        ],
        [
            'id' => 'tasks-show',
            'returnFields' => ApiDocsFields::one('task', 'task', $attributes),
            'title' => 'Get a task',
            'method' => 'GET',
            'path' => '/vaults/{vault}/tasks/{task}',
            'examplePath' => $address,
            'description' => 'Retrieve one task with its assignees, its links and the tasks it is related to.',
            'rateLimit' => $rateLimit,
            'pathParams' => [$vaultParam, $taskParam],
            'returns' => 'A task object. A task of another vault or of another account answers 404.',
            'response' => ['data' => $venue],
        ],
        [
            'id' => 'tasks-create',
            'returnFields' => ApiDocsFields::one('task', 'task', $attributes),
            'title' => 'Create a task',
            'method' => 'POST',
            'path' => '/vaults/{vault}/tasks',
            'examplePath' => "/vaults/{$vaultSlug}/tasks",
            'description' => 'Create a task in a vault, alone or about records of that vault.',
            'body' => [
                'The task is created with all its assignees and links, or not at all when one of them is refused. Creating a task notifies nobody.',
                $logged,
            ],
            'rateLimit' => $rateLimit,
            'pathParams' => [$vaultParam],
            'bodyParams' => [
                $titleParam,
                $descriptionParam,
                $dueDateParam,
                ['name' => 'assignees', 'type' => 'array', 'required' => false, 'description' => 'The ids of the people expected to do it. You when left out, nobody when empty. Somebody without access to the vault is refused with “That person does not exist.”', 'example' => [$pamId]],
                ['name' => 'links', 'type' => 'array', 'required' => false, 'description' => 'The records it is about, each with its type and its id. A record of another vault is refused with “That record does not exist.”', 'example' => [['type' => 'contact', 'id' => $contactId]]],
            ],
            'returns' => 'The task object that was created.',
            'responseStatus' => 201,
            'response' => ['data' => $with(['relationships' => []])],
        ],
        [
            'id' => 'tasks-update',
            'returnFields' => ApiDocsFields::one('task', 'task', $attributes),
            'title' => 'Change a task',
            'method' => 'PUT',
            'path' => '/vaults/{vault}/tasks/{task}',
            'examplePath' => $address,
            'description' => 'Change the title, the description or the day of a task.',
            'body' => [
                'A field left out keeps its value. The status, the assignees, the links and the relationships have endpoints of their own.',
                $logged,
            ],
            'rateLimit' => $rateLimit,
            'pathParams' => [$vaultParam, $taskParam],
            'bodyParams' => [[...$titleParam, 'required' => false], $descriptionParam, $dueDateParam],
            'returns' => 'The task object as it now reads. A task of another vault or of another account answers 404.',
            'response' => ['data' => $venue],
        ],
        [
            'id' => 'tasks-destroy',
            'title' => 'Delete a task',
            'method' => 'DELETE',
            'path' => '/vaults/{vault}/tasks/{task}',
            'examplePath' => $address,
            'description' => 'Delete a task for good.',
            'body' => [
                'A task does not go to the trash. The records it was about and the tasks it was related to stay. To keep a trace of something you gave up, cancel it instead.',
                $logged,
            ],
            'rateLimit' => $rateLimit,
            'pathParams' => [$vaultParam, $taskParam],
            'returns' => 'Nothing. A task of another vault or of another account answers 404.',
            'responseStatus' => 204,
            'response' => [],
        ],
        [
            'id' => 'tasks-completion-update',
            'returnFields' => ApiDocsFields::one('task', 'task', $attributes),
            'title' => 'Complete a task',
            'method' => 'PUT',
            'path' => '/vaults/{vault}/tasks/{task}/completion',
            'examplePath' => "{$address}/completion",
            'description' => 'Mark a task as completed, for everybody assigned to it at once.',
            'body' => [
                'Completing a completed task changes nothing. A cancelled one is refused with 422 and “This task is cancelled. Reopen it before completing it.” It adds nothing to the life events of a contact.',
                $logged,
            ],
            'rateLimit' => $rateLimit,
            'pathParams' => [$vaultParam, $taskParam],
            'returns' => 'The task object, completed. A task of another vault or of another account answers 404.',
            'response' => ['data' => $with(['status' => 'completed', 'completed_by' => $pam, 'completed_at' => 1798905600, 'updated_at' => 1798905600])],
        ],
        [
            'id' => 'tasks-cancellation-update',
            'returnFields' => ApiDocsFields::one('task', 'task', $attributes),
            'title' => 'Cancel a task',
            'method' => 'PUT',
            'path' => '/vaults/{vault}/tasks/{task}/cancellation',
            'examplePath' => "{$address}/cancellation",
            'description' => 'Mark a task as cancelled, which keeps it without expecting anybody to do it.',
            'body' => [
                'Cancelling a cancelled task changes nothing. A completed one is refused with 422 and “This task is completed. Reopen it before cancelling it.”',
                $logged,
            ],
            'rateLimit' => $rateLimit,
            'pathParams' => [$vaultParam, $taskParam],
            'returns' => 'The task object, cancelled. A task of another vault or of another account answers 404.',
            'response' => ['data' => $with(['status' => 'cancelled', 'cancelled_by' => $pam, 'cancelled_at' => 1798905600, 'updated_at' => 1798905600])],
        ],
        [
            'id' => 'tasks-reopening-update',
            'returnFields' => ApiDocsFields::one('task', 'task', $attributes),
            'title' => 'Reopen a task',
            'method' => 'PUT',
            'path' => '/vaults/{vault}/tasks/{task}/reopening',
            'examplePath' => "{$address}/reopening",
            'description' => 'Make a completed or cancelled task pending again.',
            'body' => [
                'Who closed it and when are cleared. A pending task is refused with 422 and “This task is already pending.”',
                $logged,
            ],
            'rateLimit' => $rateLimit,
            'pathParams' => [$vaultParam, $taskParam],
            'returns' => 'The task object, pending. A task of another vault or of another account answers 404.',
            'response' => ['data' => $venue],
        ],
        [
            'id' => 'task-assignees-index',
            'returnFields' => $withoutLinks(ApiDocsFields::all('task_assignee', 'person', 'people assigned to the task', [
                ['name' => 'name', 'type' => 'string', 'description' => 'The name of the person.'],
                ['name' => 'assigned_at', 'type' => 'timestamp', 'description' => 'When they were assigned, as a count of seconds.'],
            ])),
            'title' => 'List the assignees of a task',
            'label' => 'List assignees',
            'method' => 'GET',
            'path' => '/vaults/{vault}/tasks/{task}/assignees',
            'examplePath' => "{$address}/assignees",
            'description' => 'List the people expected to do a task, in the order they were assigned.',
            'rateLimit' => $rateLimit,
            'pathParams' => [$vaultParam, $taskParam],
            'returns' => 'Every person assigned to the task, or an empty list. A task of another vault or of another account answers 404.',
            'response' => ['data' => [['type' => 'task_assignee', 'id' => $pamId, 'attributes' => ['name' => 'Pam Beesly', 'assigned_at' => 1798819200]]]],
        ],
        [
            'id' => 'task-assignees-create',
            'returnFields' => ApiDocsFields::one('task', 'task', $attributes),
            'title' => 'Assign people to a task',
            'label' => 'Assign people',
            'method' => 'POST',
            'path' => '/vaults/{vault}/tasks/{task}/assignees',
            'examplePath' => "{$address}/assignees",
            'description' => 'Add people to those expected to do a task.',
            'body' => [
                "Somebody already assigned stays as they are. {$assigneesRefusal}",
                'Being assigned to a task gives no access to anything and sends nothing.',
                $logged,
            ],
            'rateLimit' => $rateLimit,
            'pathParams' => [$vaultParam, $taskParam],
            'bodyParams' => [
                ['name' => 'assignees', 'type' => 'array', 'required' => true, 'description' => 'The ids of the people to add, at least one.', 'example' => [$pamId]],
            ],
            'returns' => 'The task object as it now reads. A task of another vault or of another account answers 404.',
            'response' => ['data' => $venue],
        ],
        [
            'id' => 'task-assignees-update',
            'returnFields' => ApiDocsFields::one('task', 'task', $attributes),
            'title' => 'Replace the assignees of a task',
            'label' => 'Replace assignees',
            'method' => 'PUT',
            'path' => '/vaults/{vault}/tasks/{task}/assignees',
            'examplePath' => "{$address}/assignees",
            'description' => 'Say exactly who is expected to do a task.',
            'body' => ["Whoever is not named is taken off the task. {$assigneesRefusal}", $logged],
            'rateLimit' => $rateLimit,
            'pathParams' => [$vaultParam, $taskParam],
            'bodyParams' => [
                ['name' => 'assignees', 'type' => 'array', 'required' => true, 'description' => 'The ids of the people, or an empty list for nobody.', 'example' => [$pamId]],
            ],
            'returns' => 'The task object as it now reads. A task of another vault or of another account answers 404.',
            'response' => ['data' => $venue],
        ],
        [
            'id' => 'task-assignees-destroy',
            'title' => 'Take somebody off a task',
            'label' => 'Unassign somebody',
            'method' => 'DELETE',
            'path' => '/vaults/{vault}/tasks/{task}/assignees/{user}',
            'examplePath' => "{$address}/assignees/{$pamId}",
            'description' => 'Take one person off a task. The task stays, even with nobody left.',
            'body' => ['Taking off somebody who was not assigned changes nothing.', $logged],
            'rateLimit' => $rateLimit,
            'pathParams' => [$vaultParam, $taskParam, ['name' => 'user', 'type' => 'integer', 'required' => true, 'description' => 'The id of the person. Somebody without access to the vault answers 404.']],
            'returns' => 'Nothing. A task of another vault or of another account answers 404.',
            'responseStatus' => 204,
            'response' => [],
        ],
        [
            'id' => 'task-link-kinds-index',
            'returnFields' => [
                ['name' => 'data', 'type' => 'array', 'description' => 'Every kind of record your account can link a task to.'],
                ['name' => 'data[]', 'type' => 'object', 'description' => 'One kind of record.'],
                ['name' => 'data[].type', 'type' => 'string', 'description' => 'The kind, as the links of a task take it.'],
                ['name' => 'data[].label', 'type' => 'string', 'description' => 'The name of the kind, in your language.'],
            ],
            'title' => 'List the kinds of record a task can be about',
            'label' => 'List the kinds of record',
            'method' => 'GET',
            'path' => '/vaults/{vault}/task-link-kinds',
            'examplePath' => "/vaults/{$vaultSlug}/task-link-kinds",
            'description' => 'List the kinds of record a task of this vault can be linked to.',
            'rateLimit' => $rateLimit,
            'pathParams' => [$vaultParam],
            'returns' => 'Every kind, whole rather than a page at a time. A vault of another account answers 404.',
            'response' => ['data' => [['type' => 'contact', 'label' => 'Person'], ['type' => 'possession', 'label' => 'Possession']]],
        ],
        [
            'id' => 'task-links-index',
            'returnFields' => $withoutLinks(ApiDocsFields::all('task_link', 'link', 'links of the task', $linkAttributes)),
            'title' => 'List the links of a task',
            'label' => 'List links',
            'method' => 'GET',
            'path' => '/vaults/{vault}/tasks/{task}/links',
            'examplePath' => "{$address}/links",
            'description' => 'List the records a task is about.',
            'body' => ['A record in the trash is left out, and comes back with its link when it is restored.'],
            'rateLimit' => $rateLimit,
            'pathParams' => [$vaultParam, $taskParam],
            'returns' => 'Every link of the task, or an empty list. A task of another vault or of another account answers 404.',
            'response' => ['data' => [$link]],
        ],
        [
            'id' => 'task-links-create',
            'returnFields' => ApiDocsFields::nested('task_link', 'link', $linkAttributes),
            'title' => 'Link a task to a record',
            'label' => 'Link a record',
            'method' => 'POST',
            'path' => '/vaults/{vault}/tasks/{task}/links',
            'examplePath' => "{$address}/links",
            'description' => 'Say that a task is about a record of its vault.',
            'body' => [
                'A record already linked is refused with 422 and “This task is already linked to that record.”',
                $logged,
            ],
            'rateLimit' => $rateLimit,
            'pathParams' => [$vaultParam, $taskParam],
            'bodyParams' => [
                ['name' => 'type', 'type' => 'string', 'required' => true, 'description' => 'The kind of record. One your account does not have is refused with “A task cannot be linked to this kind of record.”', 'example' => 'contact'],
                ['name' => 'id', 'type' => 'uuid', 'required' => true, 'description' => 'The id of the record. One of another vault, or in the trash, is refused with “That record does not exist.”', 'example' => $contactId],
            ],
            'returns' => 'The link that was added. A task of another vault or of another account answers 404.',
            'responseStatus' => 201,
            'response' => ['data' => $link],
        ],
        [
            'id' => 'task-links-destroy',
            'title' => 'Remove a link from a task',
            'label' => 'Remove a link',
            'method' => 'DELETE',
            'path' => '/vaults/{vault}/tasks/{task}/links/{link}',
            'examplePath' => "{$address}/links/{$linkId}",
            'description' => 'Say that a task is no longer about a record. Both stay.',
            'body' => [$logged],
            'rateLimit' => $rateLimit,
            'pathParams' => [$vaultParam, $taskParam, ['name' => 'link', 'type' => 'uuid', 'required' => true, 'description' => 'The id of the link, not the one of the record. A link of another task answers 404.']],
            'returns' => 'Nothing. A task of another vault or of another account answers 404.',
            'responseStatus' => 204,
            'response' => [],
        ],
        [
            'id' => 'task-relationships-index',
            'returnFields' => $withoutLinks(ApiDocsFields::page('task_relationship', 'relationship', 'relationships of the task', $relationshipAttributes)),
            'title' => 'List the relationships of a task',
            'label' => 'List relationships',
            'method' => 'GET',
            'path' => '/vaults/{vault}/tasks/{task}/relationships',
            'examplePath' => "{$address}/relationships",
            'description' => 'List the tasks related to a task, with those that come before it and after it.',
            'rateLimit' => $rateLimit,
            'pathParams' => [$vaultParam, $taskParam],
            'queryParams' => $pageParams,
            'returns' => 'A page of relationships, and how many there are in all. A task of another vault or of another account answers 404.',
            'response' => ['data' => [$relationship], 'meta' => ['page' => 1, 'per_page' => 25, 'total' => 1]],
        ],
        [
            'id' => 'task-relationships-create',
            'returnFields' => ApiDocsFields::nested('task_relationship', 'relationship', $relationshipAttributes),
            'title' => 'Relate two tasks',
            'method' => 'POST',
            'path' => '/vaults/{vault}/tasks/{task}/relationships',
            'examplePath' => "{$address}/relationships",
            'description' => 'Say that two tasks of a vault are related, or that one comes before the other.',
            'body' => [
                'Relating the same two tasks the same way again returns the relationship they already have.',
                'A task named twice is refused with 422 and “A task cannot be related to itself.” One that would close a loop, directly or through other tasks, is refused with “These tasks would end up waiting for one another.”',
                $logged,
            ],
            'rateLimit' => $rateLimit,
            'pathParams' => [$vaultParam, $taskParam],
            'bodyParams' => [
                ['name' => 'type', 'type' => 'string', 'required' => true, 'description' => 'relates_to, blocks when the task in the address comes first, or blocked_by when it waits for the other one.', 'example' => 'blocks'],
                ['name' => 'related_task', 'type' => 'uuid', 'required' => true, 'description' => 'The id of the other task. One of another vault is refused with “That task does not exist.”', 'example' => $invitationsId],
            ],
            'returns' => 'The relationship, seen from the task in the address. A task of another vault or of another account answers 404.',
            'responseStatus' => 201,
            'response' => ['data' => $relationship],
        ],
        [
            'id' => 'task-relationships-destroy',
            'title' => 'Delete a relationship between two tasks',
            'label' => 'Delete a relationship',
            'method' => 'DELETE',
            'path' => '/vaults/{vault}/tasks/{task}/relationships/{relationship}',
            'examplePath' => "{$address}/relationships/{$relationshipId}",
            'description' => 'Say that two tasks are no longer related. Both stay, and either one can be named in the address.',
            'body' => [$logged],
            'rateLimit' => $rateLimit,
            'pathParams' => [$vaultParam, $taskParam, ['name' => 'relationship', 'type' => 'uuid', 'required' => true, 'description' => 'The id of the relationship. One the task is not part of answers 404.']],
            'returns' => 'Nothing. A task of another vault or of another account answers 404.',
            'responseStatus' => 204,
            'response' => [],
        ],
    ],
];
