<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\ViewModels\Docs\ApiDocsFields;
use App\ViewModels\Docs\ApiDocsViewModel;

$base = ApiDocsViewModel::baseUrl();

$vaultSlug = 'dunder-mifflin';
$contactSlug = 'pam-beesly';
$reminderId = '4e7b2c90-3d15-4a86-9f21-8b0c6e5d7a13';
$occurrenceId = 'a9d3f6e1-2b47-4c08-8e5a-17f4c0b9d262';
$contactId = '0b6d2f4e-8a13-4c57-9e02-6f3a1d8b7c45';

$reminder = [
    'type' => 'reminder',
    'id' => $reminderId,
    'attributes' => [
        'name' => 'Ask how the art school application went',
        'source' => 'manual',
        'starts_on' => '2026-10-14',
        'field' => null,
        'contact' => ['id' => $contactId, 'name' => 'Pam Beesly'],
        'entity' => null,
        'group' => null,
        'task' => null,
        'recipients' => [],
        'notifies_assignees' => false,
        'requires_action' => false,
        'task_assignees' => [],
        'cadence' => 'monthly',
        'interval' => 1,
        'time' => '09:00',
        'timezone' => 'America/New_York',
        'is_active' => true,
        'inactive_reason' => null,
        'next_date' => '2026-10-14',
        'created_at' => 1790380800,
    ],
    'links' => [
        'self' => $base.'/vaults/'.$vaultSlug.'/contacts/'.$contactSlug.'/reminders/'.$reminderId,
    ],
];

$occurrence = [
    'type' => 'reminder_occurrence',
    'id' => $occurrenceId,
    'attributes' => [
        'reminder' => $reminderId,
        'name' => 'Ask how the art school application went',
        'group' => null,
        'entity' => null,
        'task' => null,
        'date' => '2026-09-14',
        'scheduled_for' => 1789390800,
        'category' => null,
        'answer' => 'remembered',
        'answered_at' => 1789394400,
        'cancelled_reason' => null,
    ],
    'links' => [
        'reminder' => $base.'/vaults/'.$vaultSlug.'/contacts/'.$contactSlug.'/reminders/'.$reminderId,
    ],
];

$vaultOccurrence = [
    'type' => 'reminder_occurrence',
    'id' => $occurrenceId,
    'attributes' => [
        ...$occurrence['attributes'],
        'category' => 'overdue',
        'answer' => null,
        'answered_at' => null,
        'subject' => ['type' => 'contact', 'id' => $contactId, 'name' => 'Pam Beesly'],
        'age' => null,
    ],
    'links' => [
        'reminder' => $base.'/vaults/'.$vaultSlug.'/contacts/'.$contactSlug.'/reminders/'.$reminderId,
        'answer' => $base.'/vaults/'.$vaultSlug.'/contacts/'.$contactSlug.'/reminder-occurrences/'.$occurrenceId.'/answer',
    ],
];

$identifier = [
    ['name' => 'vault', 'type' => 'string', 'required' => true, 'description' => 'The vault the contact lives in, named either by the readable name it reports as slug or by its id.'],
    ['name' => 'contact', 'type' => 'string', 'required' => true, 'description' => 'The contact the reminders are about, named either by its slug or by its id. A contact addressed through the wrong vault answers 404.'],
];

$reminderIdentifier = [
    ...$identifier,
    ['name' => 'reminder', 'type' => 'uuid', 'required' => true, 'description' => 'The id of the reminder. A reminder about somebody else answers 404, and so does a deleted one.'],
];

$pageParams = [
    ['name' => 'page', 'type' => 'integer', 'required' => false, 'description' => 'Which page to answer with.', 'default' => '1', 'example' => 2],
    ['name' => 'per_page', 'type' => 'integer', 'required' => false, 'description' => 'How many records one page holds, between 1 and 100. A number outside the range is brought back into it rather than refused.', 'default' => '25', 'example' => 10],
];

$reminderAttributes = [
    ['name' => 'name', 'type' => 'string', 'description' => 'What the reminder says when it comes due.'],
    ['name' => 'source', 'type' => 'string', 'description' => 'Where its date comes from: manual when somebody wrote the reminder with a date of its own, field_value when it reads a date on the contact, such as a birthday.'],
    ['name' => 'starts_on', 'type' => 'string', 'description' => 'The first date of a manual reminder, written as a year, a month and a day. Null for a reminder that reads a date on the contact.'],
    ['name' => 'field', 'type' => 'object', 'description' => 'The date on the contact the reminder reads, as an object holding key, how the field is named in an import or an export, and label, what it is called on the contact. Null for a manual reminder.'],
    ['name' => 'contact', 'type' => 'object', 'description' => 'The contact the reminder is about.'],
    ['name' => 'contact.id', 'type' => 'uuid', 'description' => 'The id of the contact.'],
    ['name' => 'contact.name', 'type' => 'string', 'description' => 'The name of the contact.'],
    ['name' => 'group', 'type' => 'object', 'description' => 'The group the reminder is about, as an object holding id and name. Always null here, since these reminders are about a contact. A reminder about a group is read from the group reminders endpoints.'],
    ['name' => 'entity', 'type' => 'object', 'description' => 'The record the reminder is about, as an object holding id and name. Always null here, since these reminders are about a contact.'],
    ['name' => 'task', 'type' => 'object', 'description' => 'The task the reminder is about, as an object holding id and name. Always null here, since these reminders are about a contact.', 'opaque' => true],
    ['name' => 'recipients', 'type' => 'array', 'description' => 'The people a reminder about a task names, each with their id and their name. Always empty here: a reminder about a contact is for you.', 'opaque' => true],
    ['name' => 'notifies_assignees', 'type' => 'boolean', 'description' => 'Whether a reminder about a task also goes to whoever the task is assigned to. Always false here.'],
    ['name' => 'requires_action', 'type' => 'boolean', 'description' => 'Whether the reminder creates a task each time it falls due. It is changed with Choose whether a reminder creates tasks.'],
    ['name' => 'task_assignees', 'type' => 'array', 'description' => 'The people those tasks are assigned to, each with their id and their name. Empty when they are for nobody, and while the reminder creates none.', 'opaque' => true],
    ['name' => 'cadence', 'type' => 'string', 'description' => 'How often it comes back: once, weekly, monthly or yearly.'],
    ['name' => 'interval', 'type' => 'integer', 'description' => 'How many of those between two dates. Every 3 months is monthly with an interval of 3.'],
    ['name' => 'time', 'type' => 'string', 'description' => 'The local hour it is told at, on the day itself.'],
    ['name' => 'timezone', 'type' => 'string', 'description' => 'The time zone that hour is read in, fixed when the reminder was made.'],
    ['name' => 'is_active', 'type' => 'boolean', 'description' => 'Whether it still produces dates. A reminder about an archived contact, or one whose date was cleared, stops and says why.'],
    ['name' => 'inactive_reason', 'type' => 'string', 'description' => 'Why it stopped: value_cleared, record_archived, record_deleted, field_removed, contact_deceased when it was suspended as the contact was marked as deceased, or task_closed while the task it is about is completed or cancelled. Null while it is active.'],
    ['name' => 'next_date', 'type' => 'string', 'description' => 'The next date it comes due, or null when nothing is ahead of it.'],
    ['name' => 'created_at', 'type' => 'timestamp', 'description' => 'When the reminder was made, as a count of seconds since 1970.'],
];

$occurrenceAttributes = [
    ['name' => 'reminder', 'type' => 'uuid', 'description' => 'The reminder this date belongs to.'],
    ['name' => 'name', 'type' => 'string', 'description' => 'What the reminder says.'],
    ['name' => 'group', 'type' => 'object', 'description' => 'The group the reminder is about, as an object holding id and name. Always null here, since these dates belong to reminders about a contact.'],
    ['name' => 'entity', 'type' => 'object', 'description' => 'The record the reminder is about, as an object holding id and name. Always null here, since these dates belong to reminders about a contact.'],
    ['name' => 'task', 'type' => 'object', 'description' => 'The task the reminder is about, as an object holding id and name. Always null here, since these dates belong to reminders about a contact.', 'opaque' => true],
    ['name' => 'date', 'type' => 'string', 'description' => "The day it falls on, written as a year, a month and a day, in the reminder's time zone."],
    ['name' => 'scheduled_for', 'type' => 'timestamp', 'description' => 'The instant it is told at, as a count of seconds since 1970.'],
    ['name' => 'category', 'type' => 'string', 'description' => 'Where it stands while it waits for an answer, read against today in your time zone: upcoming before its day, today on its day, overdue from the day after. Null once it is answered or cancelled.'],
    ['name' => 'answer', 'type' => 'string', 'description' => 'What you said about this date: remembered or forgotten. Null while nobody answered. No answer is ever filled in for you, and a notification sent or read never counts as one.'],
    ['name' => 'answered_at', 'type' => 'timestamp', 'description' => 'When the answer was given, as a count of seconds, or null.'],
    ['name' => 'cancelled_reason', 'type' => 'string', 'description' => 'Why the date will not be asked about any more: rule_deleted, record_archived, record_deleted, field_removed, value_cleared, source_changed, rule_changed or task_closed. Null otherwise. A cancelled date is never counted as forgotten.'],
];

return [
    'name' => 'Reminders',
    'description' => 'The reminders about a contact, the reminders and the dates of a whole vault, and what you answered for each date.',
    'sections' => [
        [
            'id' => 'reminders-index',
            'returnFields' => ApiDocsFields::page('reminder', 'reminder', 'reminders', $reminderAttributes),
            'title' => "List a contact's reminders",
            'label' => 'List reminders',
            'method' => 'GET',
            'path' => '/vaults/{vault}/contacts/{contact}/reminders',
            'examplePath' => '/vaults/'.$vaultSlug.'/contacts/'.$contactSlug.'/reminders',
            'description' => 'List every reminder about one contact, the ones written by hand and the ones reading a date on their page.',
            'body' => [
                'A reminder is told on its day, once on each channel you switched on, and never again. Nothing is sent ahead of the day.',
                'Deleted reminders are left out. The answers given to their dates stay, and are read from the dates endpoint.',
                'A reminder reading a date held in a sensitive field is left out, unless the key holds the sensitive-fields scope.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => $identifier,
            'queryParams' => $pageParams,
            'returns' => 'A page of reminder objects, and how many there are in all.',
            'response' => [
                'data' => [$reminder],
                'meta' => ['page' => 1, 'per_page' => 25, 'total' => 1],
            ],
        ],
        [
            'id' => 'reminders-create',
            'returnFields' => ApiDocsFields::one('reminder', 'reminder', $reminderAttributes),
            'title' => 'Add a reminder',
            'label' => 'Add a reminder',
            'method' => 'POST',
            'path' => '/vaults/{vault}/contacts/{contact}/reminders',
            'examplePath' => '/vaults/'.$vaultSlug.'/contacts/'.$contactSlug.'/reminders',
            'description' => 'Write a reminder about a contact with a date of its own.',
            'body' => [
                "A reminder reading a date on the contact, such as a birthday, is asked for on the contact's page and cannot be made here.",
                'A reminder cannot start before today. One that happens once, dated today, whose hour has already passed, is refused with 422, since there would be nothing left to tell you about.',
                'A refusal names the field it is about: name, starts_on, interval, time or timezone.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => $identifier,
            'bodyParams' => [
                ['name' => 'name', 'type' => 'string', 'required' => true, 'description' => 'What the reminder says. Up to 255 characters, reduced to plain text.', 'example' => 'Ask how the art school application went'],
                ['name' => 'starts_on', 'type' => 'string', 'required' => true, 'description' => 'The first date, written as a year, a month and a day.', 'example' => '2026-10-14'],
                ['name' => 'cadence', 'type' => 'string', 'required' => true, 'description' => 'One of once, weekly, monthly or yearly.', 'example' => 'monthly'],
                ['name' => 'interval', 'type' => 'integer', 'required' => false, 'description' => 'How many of those between two dates, from 1 to 99. Ignored for once.', 'example' => '1'],
                ['name' => 'time', 'type' => 'string', 'required' => true, 'description' => 'The local hour to be told at, as hours and minutes.', 'example' => '09:00'],
                ['name' => 'timezone', 'type' => 'string', 'required' => false, 'description' => 'The time zone that hour is read in. Your own when left out.', 'example' => 'America/New_York'],
            ],
            'returns' => 'The reminder object that was added.',
            'responseStatus' => 201,
            'response' => ['data' => $reminder],
        ],
        [
            'id' => 'reminders-show',
            'returnFields' => ApiDocsFields::one('reminder', 'reminder', $reminderAttributes),
            'title' => 'Get a reminder',
            'label' => 'Get a reminder',
            'method' => 'GET',
            'path' => '/vaults/{vault}/contacts/{contact}/reminders/{reminder}',
            'examplePath' => '/vaults/'.$vaultSlug.'/contacts/'.$contactSlug.'/reminders/'.$reminderId,
            'description' => 'Retrieve one reminder about a contact.',
            'body' => [
                'The dates it produced, and what was answered for each, are read from the dates endpoint.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => $reminderIdentifier,
            'returns' => 'A reminder object. A reminder reading a date held in a sensitive field answers 404, unless the key holds the sensitive-fields scope.',
            'response' => ['data' => $reminder],
        ],
        [
            'id' => 'reminders-update',
            'returnFields' => ApiDocsFields::one('reminder', 'reminder', $reminderAttributes),
            'title' => 'Change a reminder',
            'label' => 'Change a reminder',
            'method' => 'PUT',
            'path' => '/vaults/{vault}/contacts/{contact}/reminders/{reminder}',
            'examplePath' => '/vaults/'.$vaultSlug.'/contacts/'.$contactSlug.'/reminders/'.$reminderId,
            'description' => 'Change what a reminder says and when it comes back.',
            'body' => [
                "Changing the schedule replaces the dates after today that nobody answered. Today's date and the overdue ones stay as they are, and no answer already given is ever changed.",
                'Only a manual reminder has a first date of its own. Sending starts_on for one that reads a date on the contact answers 422.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => $reminderIdentifier,
            'bodyParams' => [
                ['name' => 'name', 'type' => 'string', 'required' => false, 'description' => 'What the reminder says. Up to 255 characters. It cannot be null.', 'example' => 'Ask how the art school application went'],
                ['name' => 'starts_on', 'type' => 'string', 'required' => false, 'description' => 'A new first date, for a manual reminder only.', 'example' => '2026-10-14'],
                ['name' => 'cadence', 'type' => 'string', 'required' => false, 'description' => 'One of once, weekly, monthly or yearly. It cannot be null.', 'example' => 'monthly'],
                ['name' => 'interval', 'type' => 'integer', 'required' => false, 'description' => 'How many of those between two dates, from 1 to 99.', 'example' => '1'],
                ['name' => 'time', 'type' => 'string', 'required' => false, 'description' => 'The local hour to be told at. It cannot be null.', 'example' => '09:00'],
                ['name' => 'timezone', 'type' => 'string', 'required' => false, 'description' => 'A new time zone.', 'example' => 'America/New_York'],
            ],
            'returns' => 'The reminder object as it stands now.',
            'response' => ['data' => $reminder],
        ],
        [
            'id' => 'reminders-destroy',
            'title' => 'Delete a reminder',
            'label' => 'Delete a reminder',
            'method' => 'DELETE',
            'path' => '/vaults/{vault}/contacts/{contact}/reminders/{reminder}',
            'examplePath' => '/vaults/'.$vaultSlug.'/contacts/'.$contactSlug.'/reminders/'.$reminderId,
            'description' => 'Stop a reminder for good. Deleting is the only way to stop one yourself, apart from suspending it when the contact is marked as deceased.',
            'body' => [
                'Nothing further is delivered, and the dates still waiting for an answer are dropped. The answers already given stay, and are still read from the dates endpoint.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => $reminderIdentifier,
            'returns' => 'Nothing at all.',
            'responseStatus' => 204,
        ],
        [
            'id' => 'reminders-activation-update',
            'returnFields' => ApiDocsFields::one('reminder', 'reminder', $reminderAttributes),
            'title' => 'Reactivate a suspended reminder',
            'label' => 'Reactivate a reminder',
            'method' => 'PUT',
            'path' => '/vaults/{vault}/contacts/{contact}/reminders/{reminder}/activation',
            'examplePath' => '/vaults/'.$vaultSlug.'/contacts/'.$contactSlug.'/reminders/'.$reminderId.'/activation',
            'description' => 'Bring back one reminder that was suspended when its contact was marked as deceased.',
            'body' => [
                'The contact can stay marked as deceased: a reminder brought back here produces dates again from now on. Only a reminder whose inactive_reason is contact_deceased can be reactivated.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => $reminderIdentifier,
            'returns' => 'The reminder object as it stands now. A reminder belonging to somebody else, or about another contact, answers 404. A reminder stopped for another reason answers 422 under reminder.',
            'response' => ['data' => $reminder],
        ],
        [
            'id' => 'reminder-occurrences-index',
            'returnFields' => [
                ...ApiDocsFields::page('reminder_occurrence', 'date', 'dates', $occurrenceAttributes, withLinks: false),
                ['name' => 'data[].links', 'type' => 'object', 'description' => 'Where to find what this date belongs to.'],
                ['name' => 'data[].links.reminder', 'type' => 'string', 'description' => 'The absolute address of the reminder, or null once the reminder was deleted.'],
            ],
            'title' => "List a contact's reminder dates",
            'label' => 'List reminder dates',
            'method' => 'GET',
            'path' => '/vaults/{vault}/contacts/{contact}/reminder-occurrences',
            'examplePath' => '/vaults/'.$vaultSlug.'/contacts/'.$contactSlug.'/reminder-occurrences',
            'description' => 'List the dates the reminders about a contact produced, with what was answered for each.',
            'body' => [
                'Without a category, every date is listed, newest first, so any date can be looked up: remembered, forgotten, or never answered.',
                'upcoming lists the next date of each active reminder. A date too far off to have been generated yet comes back with a null id, and cannot be answered, which nothing upcoming can be anyway.',
                'history lists the answered dates, the latest answer first, including those of reminders deleted since.',
                'The dates of a reminder reading a sensitive field are left out, unless the key holds the sensitive-fields scope.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => $identifier,
            'queryParams' => [
                ['name' => 'category', 'type' => 'string', 'required' => false, 'description' => 'One of overdue, today, upcoming or history.', 'example' => 'history'],
                ...$pageParams,
            ],
            'returns' => 'A page of reminder date objects, and how many there are in all.',
            'response' => [
                'data' => [$occurrence],
                'meta' => ['page' => 1, 'per_page' => 25, 'total' => 1],
            ],
        ],
        [
            'id' => 'reminder-occurrences-answer',
            'returnFields' => [
                ...ApiDocsFields::one('reminder_occurrence', 'date', $occurrenceAttributes, withLinks: false),
                ['name' => 'data.links', 'type' => 'object', 'description' => 'Where to find what this date belongs to.'],
                ['name' => 'data.links.reminder', 'type' => 'string', 'description' => 'The absolute address of the reminder.'],
            ],
            'title' => 'Answer a reminder date',
            'label' => 'Answer a reminder date',
            'method' => 'PUT',
            'path' => '/vaults/{vault}/contacts/{contact}/reminder-occurrences/{occurrence}/answer',
            'examplePath' => '/vaults/'.$vaultSlug.'/contacts/'.$contactSlug.'/reminder-occurrences/'.$occurrenceId.'/answer',
            'description' => 'Say whether you remembered a date or forgot it. The answer is final.',
            'body' => [
                "remembered is accepted from the date's own day. forgotten is accepted from the day after. Both are read against today in your time zone, and anything earlier answers 422.",
                'An answer cannot be changed or taken back, and a second answer for the same date answers 422, whatever it says. A cancelled date answers 422 too.',
                "Answering drops the notifications for that date not sent yet, and touches no other date: next year's birthday is still waiting.",
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => [
                ...$identifier,
                ['name' => 'occurrence', 'type' => 'uuid', 'required' => true, 'description' => 'The id of the date.'],
            ],
            'bodyParams' => [
                ['name' => 'answer', 'type' => 'string', 'required' => true, 'description' => 'remembered or forgotten.', 'example' => 'remembered'],
            ],
            'returns' => 'The reminder date object, with its answer.',
            'response' => ['data' => $occurrence],
        ],
        [
            'id' => 'vault-reminders-index',
            'returnFields' => ApiDocsFields::page('reminder', 'reminder', 'reminders', array_map(fn (array $field): array => match ($field['name']) {
                'contact' => [...$field, 'description' => 'The contact the reminder is about, or null for a reminder about anything else.'],
                'entity' => [...$field, 'description' => "The record the reminder is about, as an object holding id and name, or null for a reminder about anything else. Its links.self is null: such a reminder is changed through the record's update."],
                'group' => [...$field, 'description' => 'The group the reminder is about, as an object holding id and name, or null for a reminder about anything else.'],
                'task' => [...$field, 'description' => 'The task the reminder is about, as an object holding id and name, or null for a reminder about anything else.'],
                'recipients' => [...$field, 'description' => 'The people a reminder about a task names, each with their id and their name. Empty for any other reminder, which is for you.'],
                'notifies_assignees' => [...$field, 'description' => 'Whether a reminder about a task also goes to whoever the task is assigned to. False for any other reminder.'],
                'field' => [...$field, 'description' => 'The date the reminder reads, as an object holding key and label. Null for a manual reminder, and always null for a group.'],
                default => $field,
            }, $reminderAttributes)),
            'title' => "List a vault's reminders",
            'label' => "List a vault's reminders",
            'method' => 'GET',
            'path' => '/vaults/{vault}/reminders',
            'examplePath' => '/vaults/'.$vaultSlug.'/reminders',
            'description' => 'List every reminder of a vault about a contact, a record, a group or a task, whatever its date: the ones still producing dates, the ones that stopped, and the ones whose next date is far off.',
            'body' => [
                'Each reminder names who or what it is about: contact holds the contact, entity the record, group the group, task the task, and the other three are null. The reminders are listed in the order they were made.',
                'Deleted reminders are left out. While groups are not available to your account, the reminders about a group are left out too.',
                'A reminder reading a date held in a sensitive field, or about a task created from such a date, is left out, unless the key holds the sensitive-fields scope.',
                "This lists the reminders themselves. The dates they produce, and what was answered for each, are read from the vault's dates endpoint.",
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => [
                ['name' => 'vault', 'type' => 'string', 'required' => true, 'description' => 'The vault, named either by the readable name it reports as slug or by its id. A vault of another account answers 404.'],
            ],
            'queryParams' => [
                ['name' => 'about', 'type' => 'string', 'required' => false, 'description' => 'contact keeps the reminders about a contact, entity the reminders about a record, group the reminders about a group, task the reminders about a task. Left out, all four are listed. Anything else answers 422.', 'example' => 'contact'],
                ...$pageParams,
            ],
            'returns' => 'A page of reminder objects, and how many there are in all. A vault of another account answers 404.',
            'response' => [
                'data' => [$reminder],
                'meta' => ['page' => 1, 'per_page' => 25, 'total' => 1],
            ],
        ],
        [
            'id' => 'vault-reminder-occurrences-index',
            'returnFields' => [
                ...ApiDocsFields::page('reminder_occurrence', 'date', 'dates', [
                    ...array_map(fn (array $field): array => match ($field['name']) {
                        'group' => [...$field, 'description' => 'The group the reminder is about, as an object holding id and name, or null for a reminder about anything else.'],
                        'entity' => [...$field, 'description' => 'The record the reminder is about, as an object holding id and name, or null for a reminder about anything else.'],
                        'task' => [...$field, 'description' => 'The task the reminder is about, as an object holding id and name, or null for a reminder about anything else.'],
                        default => $field,
                    }, $occurrenceAttributes),
                    ['name' => 'subject', 'type' => 'object', 'description' => 'Who or what the date is about, or null once that record is gone.'],
                    ['name' => 'subject.type', 'type' => 'string', 'description' => 'contact, group, task or entity, an entity being a record of a type you invented.'],
                    ['name' => 'subject.id', 'type' => 'uuid', 'description' => 'Its id.'],
                    ['name' => 'subject.name', 'type' => 'string', 'description' => 'Its name.'],
                    ['name' => 'age', 'type' => 'integer', 'description' => 'For a birthday, the age reached on that day. Null when the year of birth is unknown, and for any other date.'],
                ], withLinks: false),
                ['name' => 'data[].links', 'type' => 'object', 'description' => 'Where to find what this date belongs to, and how to answer it.'],
                ['name' => 'data[].links.reminder', 'type' => 'string', 'description' => 'The absolute address of the reminder, or null once the reminder was deleted.'],
                ['name' => 'data[].links.answer', 'type' => 'string', 'description' => 'The absolute address to answer this date at, or null when it cannot be answered: not generated yet, already answered, cancelled, or about a record of a type you invented.'],
            ],
            'title' => "List a vault's reminder dates",
            'label' => "List a vault's dates",
            'method' => 'GET',
            'path' => '/vaults/{vault}/reminder-occurrences',
            'examplePath' => '/vaults/'.$vaultSlug.'/reminder-occurrences',
            'description' => 'List the dates of a whole vault, for every contact, group, record and task in it: what is overdue, what falls today and what comes next. The same dates as the vault dashboard.',
            'body' => [
                'Without a category, the dates overdue, today and upcoming are listed together, earliest first, as the vault dashboard lists them. This differs from the dates of one contact, which list every date newest first.',
                'upcoming lists the next date of each active reminder up to days ahead. A date too far off to have been generated yet comes back with a null id, and cannot be answered.',
                'history lists the answered dates, the latest answer first, including those of reminders deleted since.',
                'kind=birthdays keeps the birthdays only. It also lists the birthdays nobody asked to be reminded of, falling today or within days: those come back with the type birthday, a null id, the attributes date, category, subject and age, and a links.contact pointing at the contact. They are never overdue and never in the history, since there is nothing to answer. A birthday held in a sensitive field is left out unless your key may read sensitive fields.',
                'The dates of a reminder reading a sensitive field are left out, unless the key holds the sensitive-fields scope.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => [
                ['name' => 'vault', 'type' => 'string', 'required' => true, 'description' => 'The vault, named either by the readable name it reports as slug or by its id.'],
            ],
            'queryParams' => [
                ['name' => 'category', 'type' => 'string', 'required' => false, 'description' => 'One of overdue, today, upcoming or history.'],
                ['name' => 'kind', 'type' => 'string', 'required' => false, 'description' => 'all for every reminder, birthdays for birthdays only.', 'default' => 'all', 'example' => 'birthdays'],
                ['name' => 'days', 'type' => 'integer', 'required' => false, 'description' => 'How many days ahead upcoming reaches, between 1 and 365.', 'default' => '7', 'example' => 30],
                ...$pageParams,
            ],
            'returns' => 'A page of reminder date objects, and of birthdays when they are asked for, and how many there are in all.',
            'response' => [
                'data' => [$vaultOccurrence],
                'meta' => ['page' => 1, 'per_page' => 25, 'total' => 1],
            ],
        ],
    ],
];
