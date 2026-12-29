<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\ViewModels\Docs\ApiDocsFields;
use App\ViewModels\Docs\ApiDocsViewModel;

$base = ApiDocsViewModel::baseUrl();
$application = rtrim((string) config('app.url'), '/');

$webLink = 'The page of the contact the life event is recorded for, whose timeline shows it, in the application. It is the link to give a person.';

$vaultSlug = 'dunder-mifflin';
$lifeEventId = '7c1e5a92-4b3d-4f80-a6e2-93d0b1c4f857';

$lifeEvent = [
    'type' => 'life_event',
    'id' => $lifeEventId,
    'attributes' => [
        'name' => 'Lunch at Cugino’s',
        'title' => 'Lunch at Cugino’s',
        'life_event_type' => ['id' => 'b2f4d6a8-1c3e-4a5b-8d7f-0e9c2b4a6d81', 'name' => 'Meal'],
        'group' => null,
        'happened_on' => '2026-10-09',
        'date_precision' => 'day',
        'ended_on' => null,
        'happened_at_time' => '12:30',
        'timezone' => 'America/New_York',
        'duration_in_minutes' => 60,
        'narrative' => 'Michael insisted on paying, then asked for the receipt.',
        'location' => 'Scranton',
        'user_was_there' => true,
        'is_in_person' => true,
        'participants' => [
            ['id' => '0d3f9b2e-6a41-4c7d-9e58-2b1a7c4e6f90', 'name' => 'Pam Beesly', 'position' => 0, 'role' => null, 'notes' => null],
            ['id' => 'e5a8c1f3-7b29-4d06-8a4e-5c2d9f1b3a67', 'name' => 'Jim Halpert', 'position' => 1, 'role' => null, 'notes' => null],
        ],
        'entity_participants' => [],
        'fields' => [
            ['field_id' => '412', 'key' => 'dish', 'label' => 'Dish', 'type' => 'text', 'row' => null, 'value' => 'Chicken parm', 'input' => ['value' => 'Chicken parm', 'label_id' => null, 'label_wording' => null, 'year_is_unknown' => false, 'month_is_unknown' => false], 'is_hidden' => false, 'file' => null],
        ],
        'created_from' => 'api',
        'deleted_at' => null,
        'created_at' => 1791547200,
        'updated_at' => 1791547200,
    ],
    'links' => [
        'self' => $base.'/vaults/'.$vaultSlug.'/life-events/'.$lifeEventId,
        'web' => $application.'/vaults/'.$vaultSlug.'/contacts/pam-beesly',
    ],
];

$vaultIdentifier = [
    ['name' => 'vault', 'type' => 'string', 'required' => true, 'description' => 'The vault the life events live in, named either by the readable name it reports as slug or by its id.'],
];

$lifeEventIdentifier = [
    ...$vaultIdentifier,
    ['name' => 'lifeEvent', 'type' => 'uuid', 'required' => true, 'description' => 'The id of the life event. One addressed through the wrong vault, or belonging to another account, answers 404.'],
];

$lifeEventAttributes = [
    ['name' => 'name', 'type' => 'string', 'description' => 'What the life event is called: its title, or the name of its type when it has none.'],
    ['name' => 'title', 'type' => 'string', 'description' => 'The title written for it, or null.'],
    ['name' => 'life_event_type', 'type' => 'object', 'description' => 'Its type. A type deleted since still names the life events recorded as it.'],
    ['name' => 'life_event_type.id', 'type' => 'uuid', 'description' => 'The id of the type, as the life event types endpoints give it.'],
    ['name' => 'life_event_type.name', 'type' => 'string', 'description' => 'What the type is called.'],
    ['name' => 'group', 'type' => 'object', 'description' => 'The group it was recorded on, as an object holding its id and its name, or null when it was not recorded on a group or the group has been deleted.'],
    ['name' => 'happened_on', 'type' => 'string', 'description' => 'The day it happened, written as a year, a month and a day.'],
    ['name' => 'date_precision', 'type' => 'string', 'description' => 'How precisely the day is known: day, month, year, decade or unknown. Below day, happened_on holds the first day of what is known.'],
    ['name' => 'ended_on', 'type' => 'string', 'description' => 'The last day of a life event that lasted several, written as a year, a month and a day, or null for something that happened on one day.'],
    ['name' => 'happened_at_time', 'type' => 'string', 'description' => 'The time of day it happened, written as hours and minutes on a 24 hour clock, or null.'],
    ['name' => 'timezone', 'type' => 'string', 'description' => 'The time zone the time is written in, such as Europe/Paris, or null.'],
    ['name' => 'duration_in_minutes', 'type' => 'integer', 'description' => 'How long it lasted, in minutes, or null.'],
    ['name' => 'narrative', 'type' => 'string', 'description' => 'What was written about it, or null.'],
    ['name' => 'location', 'type' => 'string', 'description' => 'Where it happened, or null.'],
    ['name' => 'user_was_there', 'type' => 'boolean', 'description' => 'Whether the person the key belongs to was there. When it is true, the contact that represents them is one of the participants, and when it is false it is not. A life event counts towards the Last in touch date of its participants exactly when they were and its day has come.'],
    ['name' => 'is_in_person', 'type' => 'boolean', 'description' => 'Whether the person the key belongs to met the participants in person: true, false, or null when unspecified, which is not the same as false. It is null unless they were there with somebody else, and only a life event with true sets Last seen on the contacts who took part.'],
    ['name' => 'participants', 'type' => 'array', 'description' => 'The contacts who were there, in order. The first is the person the life event is recorded for.'],
    ['name' => 'participants[]', 'type' => 'object', 'description' => 'One contact who was there.'],
    ['name' => 'participants[].id', 'type' => 'uuid', 'description' => 'The id of the contact.'],
    ['name' => 'participants[].name', 'type' => 'string', 'description' => 'The name the contact is shown under.'],
    ['name' => 'participants[].position', 'type' => 'integer', 'description' => 'Where the contact stands in the list, counting from 0.'],
    ['name' => 'participants[].role', 'type' => 'string', 'description' => 'The part the contact took, such as best man, or null.'],
    ['name' => 'participants[].notes', 'type' => 'string', 'description' => 'What was written about the contact for this life event, or null.'],
    ['name' => 'entity_participants', 'type' => 'array', 'description' => 'The entities that were there, such as a pet or a car. Each holds its id (as the entities endpoints give it), its name, its position among everybody who was there counting from 0, its role and its notes, the last two possibly null. Empty when only contacts took part, and always empty right after a create, which takes contacts only.', 'opaque' => true],
    ['name' => 'fields', 'type' => 'array', 'description' => 'The values of the custom fields its type asks for. A field left empty is not listed.'],
    ['name' => 'fields[]', 'type' => 'object', 'description' => 'One value.'],
    ['name' => 'fields[].field_id', 'type' => 'string', 'description' => 'The id of the field, which is the key a value is written under when the life event is updated.'],
    ['name' => 'fields[].key', 'type' => 'string', 'description' => 'How the field is named in an import or an export. It is unique inside its group only.'],
    ['name' => 'fields[].label', 'type' => 'string', 'description' => 'What the field is called on the life event.'],
    ['name' => 'fields[].type', 'type' => 'string', 'description' => 'The kind of field: text, date, select, address and so on.'],
    ['name' => 'fields[].row', 'type' => 'integer', 'description' => 'For a field inside a repeating group, the id of the repetition it belongs to, which is the id an update keeps that repetition by. Null otherwise.'],
    ['name' => 'fields[].value', 'type' => 'string', 'description' => 'The value, written as the contact page shows it. A file field gives the name of the file. Null when hidden.'],
    ['name' => 'fields[].input', 'type' => 'object', 'description' => 'The value as the write endpoints take it back, or null when hidden, when it holds a file or is a repeating field: value, label_id, label_wording, year_is_unknown and month_is_unknown, as Get the pages of a contact describes them. A recurring date adds calendar, calendar_date (its year, month, day and is_leap_month in that calendar, null for a Gregorian date) and next_occurrence_on, the next Gregorian day it comes round on as Y-m-d.', 'opaque' => true],
    ['name' => 'fields[].is_hidden', 'type' => 'boolean', 'description' => 'Whether the value was held back because the field is sensitive and the key does not hold the sensitive-fields scope.'],
    ['name' => 'fields[].file', 'type' => 'object', 'description' => 'For a file, an image or an avatar, the file it holds: its id, its name, the url the application shows it at, its mime_type, its size in bytes, and content, the address Read the content of a life event\'s file answers at with a key. Null for any other field, and when hidden.', 'opaque' => true],
    ['name' => 'created_from', 'type' => 'string', 'description' => 'Where it was written from: contact, dashboard, group, api, mcp, day, import or module.'],
    ['name' => 'deleted_at', 'type' => 'timestamp', 'description' => 'When it was deleted, as a count of seconds since 1970, or null.'],
    ['name' => 'created_at', 'type' => 'timestamp', 'description' => 'When it was written down, as a count of seconds since 1970.'],
    ['name' => 'updated_at', 'type' => 'timestamp', 'description' => 'When it last changed, as a count of seconds since 1970.'],
];

$writeParams = [
    ['name' => 'life_event_type', 'type' => 'uuid', 'required' => true, 'description' => 'The id of its type, as the life event types endpoints give it. A type switched off cannot be chosen for a new life event and answers 422.', 'example' => 'b2f4d6a8-1c3e-4a5b-8d7f-0e9c2b4a6d81'],
    ['name' => 'happened_on', 'type' => 'string', 'required' => true, 'description' => 'The day it happened, written as a year, a month and a day.', 'example' => '2026-10-09'],
    ['name' => 'ended_on', 'type' => 'string', 'required' => false, 'description' => 'The last day, for something that lasted several, written as a year, a month and a day. The same day as happened_on is stored as null, and a day before it answers 422. While the period runs, it moves the Last in touch date of its participants each day, up to this one, when the person the key belongs to was there. Left out of a change, it keeps the saved one, and null removes it: a change that moves happened_on after the saved end answers 422 on ended_on. A new end on a date less precise than the day answers 422.', 'example' => '2026-10-11'],
    ['name' => 'participants', 'type' => 'array', 'required' => true, 'description' => 'The contacts who were there, in order, each named by its slug or its id. The first is the person the life event is recorded for. A contact of another vault answers 404.', 'example' => ['pam-beesly', 'jim-halpert']],
    ['name' => 'title', 'type' => 'string', 'required' => false, 'description' => 'A title, up to 255 characters. Without one, the life event is called by the name of its type.', 'example' => 'Lunch at Cugino’s'],
    ['name' => 'narrative', 'type' => 'string', 'required' => false, 'description' => 'What happened, up to 65,535 characters.', 'example' => 'Michael insisted on paying, then asked for the receipt.'],
    ['name' => 'location', 'type' => 'string', 'required' => false, 'description' => 'Where it happened, up to 255 characters.', 'example' => 'Scranton'],
    ['name' => 'duration_in_minutes', 'type' => 'integer', 'required' => false, 'description' => 'How long it lasted, from 1 to 525,600 minutes (one year).', 'example' => 60],
    ['name' => 'user_was_there', 'type' => 'boolean', 'required' => false, 'description' => 'Whether the person the key belongs to was there, rather than told about it. True adds the contact that represents them to the participants, and false takes it out, even when it is among the participants sent. Left out of a new life event, it is true exactly when that contact is among the participants; left out of an update, it keeps what is stored. False on a life event recorded for that contact answers 422. A life event counts towards the Last in touch date of its participants exactly when it is true and its day has come, whatever its type.', 'example' => true],
    ['name' => 'is_in_person', 'type' => 'boolean', 'required' => false, 'description' => 'Whether they met the participants in person. Left out of a new life event, it takes the suggestion of its type when they were there with somebody else. Left out of a change, it keeps the saved answer. null clears it. true when they were not there with somebody else answers 422, and false then is stored as null.', 'example' => 'true'],
    ['name' => 'fields', 'type' => 'object', 'required' => false, 'description' => 'The values of the custom fields its type asks for, keyed by field id. A text field takes a string, a select field the id of its choice, a multiple select field a list of them, a date a year, a month and a day. A repeating group takes a list of repetitions, each holding its id when it already exists and its values keyed by the ids of the fields inside the group. A file field takes a file, sent as multipart form data. A field marked sensitive, or a repeating field holding one, is written only with a key holding the sensitive-fields scope: any other key gets 422 on that field, and leaving it out keeps what it holds.', 'example' => ['412' => 'Chicken parm']],
    ['name' => 'year_is_unknown', 'type' => 'object', 'required' => false, 'description' => 'For a date, true when its year is not known, keyed by field.'],
    ['name' => 'month_is_unknown', 'type' => 'object', 'required' => false, 'description' => 'For a date, true when its month is not known either, keyed by field.'],
    ['name' => 'calendars', 'type' => 'object', 'required' => false, 'description' => 'For a recurring date, the calendar it is written in, keyed by field: gregorian, chinese, dangi, hebrew, islamic-civil, islamic-umalqura or persian, as List calendars names them. A date in another calendar is then sent in fields as an object of year (null when unknown), month, day and is_leap_month, such as {"year": 5744, "month": 4, "day": 10, "is_leap_month": false}. Without an entry the date keeps the calendar it holds: the same Gregorian day changes nothing, and another complete day is converted into that calendar. A date its calendar does not hold answers 422 on fields.'],
];

$fieldIdsNote = 'The ids of the custom fields come from GET /life-event-types/{lifeEventType}/fields for a new life event, and from the fields of the life event itself once it exists. A field key cannot stand for an id, since a key is only unique inside its group.';

$sensitiveNote = 'The value of a sensitive field comes back as null, with is_hidden set to true, unless the key holds the sensitive-fields scope.';

return [
    'name' => 'Life events',
    'description' => 'What happened, on a date, with people: a call, a meal, a move, a wedding. Recording one puts it on the timeline of everybody who was there.',
    'sections' => [
        [
            'id' => 'life-events-index',
            'returnFields' => ApiDocsFields::page('life_event', 'life event', 'life events', $lifeEventAttributes, webLink: $webLink),
            'title' => 'List the life events of a vault',
            'label' => 'List life events',
            'method' => 'GET',
            'path' => '/vaults/{vault}/life-events',
            'examplePath' => '/vaults/'.$vaultSlug.'/life-events',
            'description' => 'List the life events of a vault, the most recent first.',
            'body' => [
                'Deleted life events are left out. Narrow the list to one person with contact, to one type with life_event_type, and to one slice of the timeline with slice. The slices and how many life events each holds are listed by the next endpoint.',
                $sensitiveNote,
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => $vaultIdentifier,
            'queryParams' => [
                ['name' => 'contact', 'type' => 'string', 'required' => false, 'description' => 'Only the life events this contact took part in, named by its slug or its id. A contact of another vault answers 404.'],
                ['name' => 'life_event_type', 'type' => 'string', 'required' => false, 'description' => 'Only the life events of this type, named by its id. A type deleted since still narrows the list to the life events recorded as it. A type of another account answers 404.'],
                ['name' => 'slice', 'type' => 'string', 'required' => false, 'description' => 'upcoming, for the life events dated today or later, the nearest first, past, for every life event before today, the most recent first, or a year such as 2024, for that year up to yesterday, the most recent first. Today is the key owner’s, in their time zone. Any other value answers 422.', 'example' => '2024'],
                ['name' => 'in_person', 'type' => 'string', 'required' => false, 'description' => 'true, for the life events recorded as met in person, false, for those recorded as not, or unspecified, for those with no answer. Applied before the count and the pages. Any other value answers 422.', 'example' => 'true'],
                ['name' => 'page', 'type' => 'integer', 'required' => false, 'description' => 'Which page to answer with.', 'default' => '1', 'example' => 2],
                ['name' => 'per_page', 'type' => 'integer', 'required' => false, 'description' => 'How many records one page holds, between 1 and 100. A number outside the range is brought back into it rather than refused.', 'default' => '25', 'example' => 10],
            ],
            'returns' => 'A page of life event objects, and how many there are in all. A vault of another account answers 404.',
            'response' => [
                'data' => [$lifeEvent],
                'meta' => ['page' => 1, 'per_page' => 25, 'total' => 1],
            ],
        ],
        [
            'id' => 'life-event-slices-index',
            'returnFields' => [
                ['name' => 'data', 'type' => 'array', 'description' => 'The slices of the timeline: upcoming first, then past when the vault holds a life event before today, then every year holding one, the most recent first.'],
                ['name' => 'data[]', 'type' => 'object', 'description' => 'One slice.'],
                ['name' => 'data[].slice', 'type' => 'string', 'description' => 'upcoming, past, or a year written with four digits. Pass it as slice to the list of life events.'],
                ['name' => 'data[].count', 'type' => 'integer', 'description' => 'How many life events the slice holds under contact and life_event_type.'],
                ['name' => 'data[].total', 'type' => 'integer', 'description' => 'How many life events the slice holds without them, so a year they empty is still listed.'],
                ['name' => 'meta', 'type' => 'object', 'description' => 'What holds for the whole vault.'],
                ['name' => 'meta.total', 'type' => 'integer', 'description' => 'How many life events the vault holds.'],
                ['name' => 'meta.today', 'type' => 'string', 'description' => 'The key owner’s today, written Y-m-d, which separates what is upcoming from the past.'],
            ],
            'title' => 'Count the life events of each slice',
            'label' => 'Count life events by slice',
            'method' => 'GET',
            'path' => '/vaults/{vault}/life-event-slices',
            'examplePath' => '/vaults/'.$vaultSlug.'/life-event-slices',
            'description' => 'Count the life events of a vault in each slice of its timeline: what is upcoming, everything before today, then each year before today.',
            'body' => [
                'Every count comes from one reading of the vault, so the answer costs the same however many years it holds. Deleted life events are left out.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => $vaultIdentifier,
            'queryParams' => [
                ['name' => 'contact', 'type' => 'string', 'required' => false, 'description' => 'Count only the life events this contact took part in, named by its slug or its id. A contact of another vault answers 404.'],
                ['name' => 'life_event_type', 'type' => 'string', 'required' => false, 'description' => 'Count only the life events of this type, named by its id. A type deleted since still counts the life events recorded as it. A type of another account answers 404.'],
            ],
            'returns' => 'The slices and their counts. A vault of another account answers 404.',
            'response' => [
                'data' => [
                    ['slice' => 'upcoming', 'count' => 2, 'total' => 2],
                    ['slice' => 'past', 'count' => 14, 'total' => 27],
                    ['slice' => '2025', 'count' => 14, 'total' => 18],
                    ['slice' => '2024', 'count' => 0, 'total' => 9],
                ],
                'meta' => ['total' => 29, 'today' => '2026-11-22'],
            ],
        ],
        [
            'id' => 'life-events-show',
            'returnFields' => ApiDocsFields::one('life_event', 'life event', $lifeEventAttributes, webLink: $webLink),
            'title' => 'Get a life event',
            'label' => 'Get a life event',
            'method' => 'GET',
            'path' => '/vaults/{vault}/life-events/{lifeEvent}',
            'examplePath' => '/vaults/'.$vaultSlug.'/life-events/'.$lifeEventId,
            'description' => 'Retrieve one life event, with who was there and the values of its custom fields.',
            'body' => [
                $sensitiveNote,
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => $lifeEventIdentifier,
            'returns' => 'A life event object. One of another account or vault answers 404.',
            'response' => ['data' => $lifeEvent],
        ],
        [
            'id' => 'life-events-create',
            'returnFields' => ApiDocsFields::one('life_event', 'life event', $lifeEventAttributes, webLink: $webLink),
            'title' => 'Record a life event',
            'label' => 'Record a life event',
            'method' => 'POST',
            'path' => '/vaults/{vault}/life-events',
            'examplePath' => '/vaults/'.$vaultSlug.'/life-events',
            'description' => 'Write down something that happened. It goes on the timeline of everybody who was there, exactly as if it had been written on the page of the first of them.',
            'body' => [
                $fieldIdsNote,
                'A refusal names what it is about: life_event_type, happened_on, ended_on, participants, a field under fields, or fields as a whole when a required field is left empty.',
                'A file, an image or an avatar field takes a file sent as multipart form data under fields[id], or fields[id][n][values][child id] inside a repeating group. Anything else sent for it answers 422 on that field, and so does a file while file upload is unavailable to your account, a file over the size the instance allows, a kind the field does not accept, or one that does not fit in the storage left.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => $vaultIdentifier,
            'bodyParams' => $writeParams,
            'returns' => 'The life event object that was recorded.',
            'responseStatus' => 201,
            'response' => ['data' => $lifeEvent],
        ],
        [
            'id' => 'life-events-update',
            'returnFields' => ApiDocsFields::one('life_event', 'life event', $lifeEventAttributes, webLink: $webLink),
            'title' => 'Change a life event',
            'label' => 'Change a life event',
            'method' => 'PUT',
            'path' => '/vaults/{vault}/life-events/{lifeEvent}',
            'examplePath' => '/vaults/'.$vaultSlug.'/life-events/'.$lifeEventId,
            'description' => 'Change what a life event says: its type, its date, its text and who was there.',
            'body' => [
                'An attribute left out keeps its value. The end date, the title, the narrative, the location and the duration are cleared by null, and the type, the date and the participants cannot be null. Whether you were there keeps its value when left out, and changing it works the Last in touch date out again for every participant. Leave fields out and every custom field value stays as it is. Send fields and it replaces the whole set, so a field missing from it is cleared, apart from a file field, and a repetition sent without its id replaces the one it stood for. A sensitive field the key cannot see keeps its value unless it is sent.',
                'A file, an image or an avatar field takes a file sent as multipart form data under fields[id], or fields[id][n][values][child id] inside a repeating group. Anything else sent for it answers 422 on that field, and so does a file while file upload is unavailable to your account, a file over the size the instance allows, a kind the field does not accept, or one that does not fit in the storage left. PHP reads an uploaded file on a POST and on nothing else, so send an update carrying a file as a POST with a _method field set to PUT: it answers exactly as the PUT does. A file field left out keeps its file, one sent empty loses it, and a new file replaces the one it held.',
                'The first participant has to stay the person the life event is recorded for, and anything else answers 422. To record it for somebody else, delete it and record it again.',
                'A life event keeps the version of its type\'s fields it was written with while its type stays the same. Choosing another type moves it to that type\'s fields and lets the old values go.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => $lifeEventIdentifier,
            'bodyParams' => array_map(fn (array $param): array => [...$param, 'required' => false], $writeParams),
            'returns' => 'The life event object as it stands now.',
            'response' => ['data' => $lifeEvent],
        ],
        [
            'id' => 'life-events-destroy',
            'title' => 'Delete a life event',
            'label' => 'Delete a life event',
            'method' => 'DELETE',
            'path' => '/vaults/{vault}/life-events/{lifeEvent}',
            'examplePath' => '/vaults/'.$vaultSlug.'/life-events/'.$lifeEventId,
            'description' => 'Take a life event off the timeline of everybody who was there. It can be restored.',
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => $lifeEventIdentifier,
            'returns' => 'Nothing at all.',
            'responseStatus' => 204,
        ],
        [
            'id' => 'life-events-restoration-update',
            'returnFields' => ApiDocsFields::one('life_event', 'life event', $lifeEventAttributes, webLink: $webLink),
            'title' => 'Restore a life event',
            'label' => 'Restore a life event',
            'method' => 'PUT',
            'path' => '/vaults/{vault}/life-events/{lifeEvent}/restoration',
            'examplePath' => '/vaults/'.$vaultSlug.'/life-events/'.$lifeEventId.'/restoration',
            'description' => 'Put a deleted life event back on the timeline of everybody who was there.',
            'body' => [
                'A life event that is not deleted answers 404.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => $lifeEventIdentifier,
            'returns' => 'The life event object, restored. A life event none of whose participants is left answers 422 on participants with: Nobody who took part in this life event is left, so it cannot be changed here.',
            'response' => ['data' => $lifeEvent],
        ],
        [
            'id' => 'life-events-files-content-show',
            'flag' => ['file-upload'],
            'title' => 'Read the content of a life event\'s file',
            'label' => 'Read the content of a life event\'s file',
            'method' => 'GET',
            'path' => '/vaults/{vault}/life-events/{lifeEvent}/files/{file}/content',
            'examplePath' => '/vaults/'.$vaultSlug.'/life-events/'.$lifeEventId.'/files/e1c5a8f2-7d49-4b03-a6e8-5f2b9c1d7a40/content',
            'description' => 'Return a file held by a field of the life event, byte for byte. A life event recorded on a group is read here too.',
            'body' => [
                'Files need file upload to be available to your account. Until it is, this endpoint answers 404.',
                'This endpoint does not answer in JSON. The body is the file, sent with the type and the name it was uploaded with. Images are marked to display in place and every other type is marked as a download. The address of each file is given in fields[].file.content by Get a life event.',
                'The file of a field marked sensitive is sent only to a token carrying the sensitive fields scope, as its value is on the life event.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => [
                ...$lifeEventIdentifier,
                ['name' => 'file', 'type' => 'uuid', 'required' => true, 'description' => 'The id of the file, as fields[].file.id gives it on the life event.'],
            ],
            'returns' => 'The file. A file no field of this life event holds, the file of a sensitive field asked without the scope, a file whose content is no longer stored, a life event belonging to somebody else, or one reached through the wrong vault answers 404.',
            'responseMediaType' => 'application/octet-stream',
            'responseIsFile' => true,
        ],
    ],
];
