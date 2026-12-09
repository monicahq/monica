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

$vaultSlug = 'dunder-mifflin';
$jimSlug = 'jim-halpert';
$jimId = '3f8a2c61-9d47-4b05-a1e3-6c2d8f04b917';
$kevinSlug = 'kevin-malone';
$kevinId = 'b81e4d27-0c5a-4f93-8e16-7a3d92c5f0e4';

$rhythmFor = fn (string $id, string $slug, string $name, array $attributes): array => [
    'type' => 'contact_rhythm',
    'id' => $id,
    'attributes' => $attributes,
    'contact' => [
        'id' => $id,
        'name' => $name,
        'links' => [
            'self' => $base.'/vaults/'.$vaultSlug.'/contacts/'.$slug,
            'web' => $application.'/vaults/'.$vaultSlug.'/contacts/'.$slug,
        ],
    ],
    'links' => [
        'self' => $base.'/vaults/'.$vaultSlug.'/contacts/'.$slug.'/rhythm',
        'web' => $application.'/vaults/'.$vaultSlug.'/keep-in-touch',
    ],
];

$jimOverdue = [
    'status' => 'overdue',
    'frequency' => 'monthly',
    'days' => null,
    'started_on' => '2026-09-01',
    'last_in_touch_on' => '2026-10-01',
    'next_on' => '2026-11-01',
    'effective_on' => '2026-11-01',
    'snoozed_until' => null,
    'overdue_days' => 36,
];

$jim = $rhythmFor($jimId, $jimSlug, 'Jim Halpert', $jimOverdue);

$kevin = $rhythmFor($kevinId, $kevinSlug, 'Kevin Malone', [
    'status' => 'overdue',
    'frequency' => 'monthly',
    'days' => null,
    'started_on' => '2026-08-15',
    'last_in_touch_on' => '2026-09-01',
    'next_on' => '2026-10-01',
    'effective_on' => '2026-10-01',
    'snoozed_until' => null,
    'overdue_days' => 67,
]);

$jimEveryFortyFiveDays = $rhythmFor($jimId, $jimSlug, 'Jim Halpert', [
    'status' => 'overdue',
    'frequency' => 'days',
    'days' => 45,
    'started_on' => '2026-12-07',
    'last_in_touch_on' => '2026-10-01',
    'next_on' => '2026-11-15',
    'effective_on' => '2026-11-15',
    'snoozed_until' => null,
    'overdue_days' => 22,
]);

$jimSnoozed = $rhythmFor($jimId, $jimSlug, 'Jim Halpert', [
    ...$jimOverdue,
    'status' => 'snoozed',
    'effective_on' => '2026-12-14',
    'snoozed_until' => '2026-12-14',
    'overdue_days' => 0,
]);

$rhythmAttributes = [
    ['name' => 'status', 'type' => 'string', 'description' => 'Where things stand today, in your time zone: disabled when keep in touch is off for the contact, snoozed while a snooze hides the suggestion, upcoming before the next suggested day, due_today on it, overdue after it.'],
    ['name' => 'frequency', 'type' => 'string', 'description' => 'How often you want to reconnect: weekly, fortnightly, monthly, quarterly, half_yearly, yearly or days. Null when keep in touch is off.'],
    ['name' => 'days', 'type' => 'integer', 'description' => 'The number of days between two suggestions when the frequency is days. Null for every other frequency.'],
    ['name' => 'started_on', 'type' => 'string', 'description' => 'The day keep in touch was turned on for the contact, written as a year, a month and a day. Null when it is off.'],
    ['name' => 'last_in_touch_on', 'type' => 'string', 'description' => 'The day of the latest past life event you were part of with the contact, or null when there is none. It is given even when keep in touch is off.'],
    ['name' => 'next_on', 'type' => 'string', 'description' => 'The next suggested day: Last in touch plus the rhythm, or the day keep in touch started plus the rhythm when there is no Last in touch. Null when it is off.'],
    ['name' => 'effective_on', 'type' => 'string', 'description' => 'The day the contact comes up: the end of the snooze while one is running, the next suggested day otherwise. Null when keep in touch is off.'],
    ['name' => 'snoozed_until', 'type' => 'string', 'description' => 'The day the snooze ends, while it still hides the suggestion. Null otherwise, including for a snooze that has ended or that ends before the next suggested day anyway.'],
    ['name' => 'overdue_days', 'type' => 'integer', 'description' => 'How many days have passed since the next suggested day. 0 unless the status is overdue.'],
];

$contactFields = fn (string $prefix): array => [
    ['name' => "{$prefix}.contact", 'type' => 'object', 'description' => 'The contact the rhythm belongs to.'],
    ['name' => "{$prefix}.contact.id", 'type' => 'uuid', 'description' => 'The id of the contact, the same as the id of the rhythm.'],
    ['name' => "{$prefix}.contact.name", 'type' => 'string', 'description' => 'The name of the contact.'],
    ['name' => "{$prefix}.contact.links", 'type' => 'object', 'description' => 'Where to find the contact.'],
    ['name' => "{$prefix}.contact.links.self", 'type' => 'string', 'description' => 'The absolute address the contact is read from.'],
    ['name' => "{$prefix}.contact.links.web", 'type' => 'string', 'description' => 'The page of the contact in the application, which opens for somebody signed in rather than for a key. It is the link to give a person.'],
];

$webLink = 'The Keep in touch page of the vault in the application, which opens for somebody signed in rather than for a key.';

$rhythmFields = [
    ...ApiDocsFields::one('contact_rhythm', 'rhythm', $rhythmAttributes, webLink: $webLink),
    ...$contactFields('data'),
];

$vaultIdentifier = [
    ['name' => 'vault', 'type' => 'string', 'required' => true, 'description' => 'The vault, named either by the readable name it reports as slug or by its id.'],
];

$identifier = [
    ['name' => 'vault', 'type' => 'string', 'required' => true, 'description' => 'The vault the contact lives in, named either by the readable name it reports as slug or by its id.'],
    ['name' => 'contact', 'type' => 'string', 'required' => true, 'description' => 'The contact, named either by its slug or by its id. A contact addressed through the wrong vault answers 404.'],
];

$frequencyParams = [
    ['name' => 'frequency', 'type' => 'string', 'required' => true, 'description' => 'How often you want to reconnect: weekly, fortnightly, monthly, quarterly, half_yearly, yearly, or days for a number of days of your own.', 'example' => 'days'],
    ['name' => 'days', 'type' => 'integer', 'required' => false, 'description' => 'The number of days between two suggestions, between 1 and 3650. Required when the frequency is days, and ignored otherwise.', 'example' => 45],
];

$refusals = 'The contact that represents you answers 422 on frequency with “This is the contact that represents you, so there is nobody to reconnect with.”, an archived contact with “:name is archived, so Monica does not suggest reconnecting with them.”, and a partial contact with “:name is a partial contact. Fill them in first to keep in touch with them.”, :name being the name of the contact.';

return [
    'name' => 'Keep in touch',
    'description' => 'A rhythm says how often you want to reconnect with a contact. The next suggested day is Last in touch, the latest past life event you were part of with them, plus the rhythm, or the day the rhythm started plus the rhythm when there is none. Snoozing hides a suggestion until a day you choose, and changes nothing else.',
    'sections' => [
        [
            'id' => 'keep-in-touch-index',
            'returnFields' => [
                ...ApiDocsFields::page('contact_rhythm', 'rhythm', 'rhythms', $rhythmAttributes, webLink: $webLink),
                ...$contactFields('data[]'),
                ['name' => 'meta.view', 'type' => 'string', 'description' => 'The view the page belongs to: needs_attention, upcoming or all.'],
            ],
            'title' => 'List the people to keep in touch with in a vault',
            'label' => 'List people to keep in touch with',
            'method' => 'GET',
            'path' => '/vaults/{vault}/keep-in-touch',
            'examplePath' => '/vaults/'.$vaultSlug.'/keep-in-touch',
            'description' => 'List the contacts of a vault that have a rhythm, with where each one stands today.',
            'body' => [
                'needs_attention lists the contacts due today or overdue, the one waiting the longest first, which is the earliest next suggested day. upcoming lists the others, snoozed ones included, by the day they come up. all lists every contact with a rhythm, alphabetically.',
                'The contact that represents you, archived contacts and partial contacts are left out, even when they still hold a rhythm.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => $vaultIdentifier,
            'queryParams' => [
                ['name' => 'view', 'type' => 'string', 'required' => false, 'description' => 'One of needs_attention, upcoming or all. Anything else answers 422 on view.', 'default' => 'needs_attention', 'example' => 'needs_attention'],
                ['name' => 'page', 'type' => 'integer', 'required' => false, 'description' => 'Which page to answer with.', 'default' => '1', 'example' => 1],
                ['name' => 'per_page', 'type' => 'integer', 'required' => false, 'description' => 'How many rhythms one page holds, between 1 and 100. A number outside the range is brought back into it rather than refused.', 'default' => '25', 'example' => 25],
            ],
            'returns' => 'A page of rhythms, the view it belongs to, and how many there are in all. A vault of another account answers 404.',
            'response' => [
                'data' => [$kevin, $jim],
                'meta' => ['view' => 'needs_attention', 'page' => 1, 'per_page' => 25, 'total' => 2],
            ],
        ],
        [
            'id' => 'keep-in-touch-lanes-show',
            'returnFields' => [
                ...ApiDocsFields::page('contact_rhythm', 'rhythm', 'rhythms', $rhythmAttributes, webLink: $webLink),
                ...$contactFields('data[]'),
                ['name' => 'meta.lane', 'type' => 'string', 'description' => 'The lane the page belongs to.'],
                ['name' => 'meta.counts', 'type' => 'object', 'description' => 'How many people every lane holds once the query is applied, keyed by lane: undecided, weekly, fortnightly, monthly, quarterly, half_yearly, yearly and days.'],
                ['name' => 'meta.counts.undecided', 'type' => 'integer', 'description' => 'How many people without a rhythm.'],
                ['name' => 'meta.counts.weekly', 'type' => 'integer', 'description' => 'How many people kept in touch with every week.'],
                ['name' => 'meta.counts.fortnightly', 'type' => 'integer', 'description' => 'How many people kept in touch with every two weeks.'],
                ['name' => 'meta.counts.monthly', 'type' => 'integer', 'description' => 'How many people kept in touch with every month.'],
                ['name' => 'meta.counts.quarterly', 'type' => 'integer', 'description' => 'How many people kept in touch with every three months.'],
                ['name' => 'meta.counts.half_yearly', 'type' => 'integer', 'description' => 'How many people kept in touch with every six months.'],
                ['name' => 'meta.counts.yearly', 'type' => 'integer', 'description' => 'How many people kept in touch with every year.'],
                ['name' => 'meta.counts.days', 'type' => 'integer', 'description' => 'How many people kept in touch with at a number of days of their own.'],
            ],
            'title' => 'List the people of one lane of the Keep in touch board',
            'label' => 'List one lane of the board',
            'method' => 'GET',
            'path' => '/vaults/{vault}/keep-in-touch/lanes/{lane}',
            'examplePath' => '/vaults/'.$vaultSlug.'/keep-in-touch/lanes/monthly',
            'description' => 'List the contacts of a vault that sit in one lane of the Keep in touch board, with where each one stands today and how many people every lane holds.',
            'body' => [
                'The board puts every contact of the vault in one lane. undecided holds the contacts without a rhythm, whose status is disabled. weekly, fortnightly, monthly, quarterly, half_yearly and yearly hold the contacts kept in touch with at that rhythm, and days those with a number of days of their own.',
                'undecided is ordered by name. Every other lane puts the contact waiting the longest first, which is the earliest day they come up, and the snoozed contacts last.',
                'The contact that represents you, archived contacts and partial contacts are left out. To move a contact to another lane, create, change or delete its rhythm.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => [
                ...$vaultIdentifier,
                ['name' => 'lane', 'type' => 'string', 'required' => true, 'description' => 'One of undecided, weekly, fortnightly, monthly, quarterly, half_yearly, yearly or days. Anything else answers 404.'],
            ],
            'queryParams' => [
                ['name' => 'query', 'type' => 'string', 'required' => false, 'description' => 'Only the contacts whose name or nickname holds these words, in the page and in every count. At most 255 characters.', 'example' => 'jim'],
                ['name' => 'page', 'type' => 'integer', 'required' => false, 'description' => 'Which page to answer with.', 'default' => '1', 'example' => 1],
                ['name' => 'per_page', 'type' => 'integer', 'required' => false, 'description' => 'How many rhythms one page holds, between 1 and 100. A number outside the range is brought back into it rather than refused.', 'default' => '25', 'example' => 25],
            ],
            'returns' => 'A page of the lane, the lane it belongs to, how many there are in all, and the count of every lane. A vault of another account answers 404.',
            'response' => [
                'data' => [$jim],
                'meta' => [
                    'lane' => 'monthly',
                    'page' => 1,
                    'per_page' => 25,
                    'total' => 1,
                    'counts' => ['undecided' => 14, 'weekly' => 2, 'fortnightly' => 0, 'monthly' => 1, 'quarterly' => 3, 'half_yearly' => 0, 'yearly' => 5, 'days' => 0],
                ],
            ],
        ],
        [
            'id' => 'contact-rhythm-show',
            'returnFields' => $rhythmFields,
            'title' => 'Get the rhythm of a contact',
            'label' => 'Get a rhythm',
            'method' => 'GET',
            'path' => '/vaults/{vault}/contacts/{contact}/rhythm',
            'examplePath' => '/vaults/'.$vaultSlug.'/contacts/'.$jimSlug.'/rhythm',
            'description' => 'Retrieve how often you want to reconnect with a contact, and when Monica next suggests it.',
            'body' => [
                'A contact without a rhythm still answers, with the status disabled, the frequency and the days null, and Last in touch as it stands.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => $identifier,
            'returns' => 'The rhythm of the contact. A contact of another account answers 404.',
            'response' => ['data' => $jim],
        ],
        [
            'id' => 'contact-rhythm-create',
            'returnFields' => $rhythmFields,
            'title' => 'Turn on keep in touch for a contact',
            'label' => 'Create a rhythm',
            'method' => 'POST',
            'path' => '/vaults/{vault}/contacts/{contact}/rhythm',
            'examplePath' => '/vaults/'.$vaultSlug.'/contacts/'.$jimSlug.'/rhythm',
            'description' => 'Choose how often you want to reconnect with a contact. The rhythm starts today, in your time zone.',
            'body' => [
                $refusals,
                'A contact that already has a rhythm answers 422 on frequency with “Keep in touch is already on for :name.” Change it with the update instead.',
                'A frequency of days without a number of days, or with one outside 1 to 3650, answers 422 on days.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => $identifier,
            'bodyParams' => $frequencyParams,
            'returns' => 'The rhythm as it now stands. A contact of another account answers 404.',
            'responseStatus' => 201,
            'response' => ['data' => $jimEveryFortyFiveDays],
        ],
        [
            'id' => 'contact-rhythm-update',
            'returnFields' => $rhythmFields,
            'title' => 'Change the rhythm of a contact',
            'label' => 'Update a rhythm',
            'method' => 'PUT',
            'path' => '/vaults/{vault}/contacts/{contact}/rhythm',
            'examplePath' => '/vaults/'.$vaultSlug.'/contacts/'.$jimSlug.'/rhythm',
            'description' => 'Change how often you want to reconnect with a contact. The day the rhythm started and any snooze stay as they are.',
            'body' => [
                'The frequency is always sent, since it is the whole of the rhythm.',
                $refusals,
                'A frequency of days without a number of days, or with one outside 1 to 3650, answers 422 on days.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => $identifier,
            'bodyParams' => [
                ['name' => 'frequency', 'type' => 'string', 'required' => true, 'description' => 'How often you want to reconnect: weekly, fortnightly, monthly, quarterly, half_yearly, yearly, or days for a number of days of your own.', 'example' => 'monthly'],
                ['name' => 'days', 'type' => 'integer', 'required' => false, 'description' => 'The number of days between two suggestions, between 1 and 3650. Required when the frequency is days, and ignored otherwise.'],
            ],
            'returns' => 'The rhythm as it now stands. A contact of another account answers 404, and so does a contact for whom keep in touch is off.',
            'response' => ['data' => $jim],
        ],
        [
            'id' => 'contact-rhythm-destroy',
            'title' => 'Turn off keep in touch for a contact',
            'label' => 'Delete a rhythm',
            'method' => 'DELETE',
            'path' => '/vaults/{vault}/contacts/{contact}/rhythm',
            'examplePath' => '/vaults/'.$vaultSlug.'/contacts/'.$jimSlug.'/rhythm',
            'description' => 'Stop suggesting that you reconnect with a contact. The rhythm and its snooze are deleted. The life events, and so Last in touch, stay.',
            'body' => [
                'A contact for whom keep in touch is already off answers 204 as well.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => $identifier,
            'returns' => 'Nothing at all. A contact of another account answers 404.',
            'responseStatus' => 204,
        ],
        [
            'id' => 'contact-rhythm-snooze-update',
            'returnFields' => $rhythmFields,
            'title' => 'Snooze the suggestion for a contact',
            'label' => 'Snooze a rhythm',
            'method' => 'PUT',
            'path' => '/vaults/{vault}/contacts/{contact}/rhythm/snooze',
            'examplePath' => '/vaults/'.$vaultSlug.'/contacts/'.$jimSlug.'/rhythm/snooze',
            'description' => 'Hide the suggestion to reconnect with a contact until a day you choose. The rhythm and Last in touch do not change, and a new snooze replaces the one before.',
            'body' => [
                'A day that is not after today, in your time zone, answers 422 on until with “Choose a day after today.”',
                'The contact that represents you, an archived contact and a partial contact answer 422 on until, with the sentences the rhythm itself is refused with.',
                'A snooze ending before the next suggested day hides nothing, so the answer reports no snooze and the status stays upcoming.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => $identifier,
            'bodyParams' => [
                ['name' => 'until', 'type' => 'string', 'required' => true, 'description' => 'The day the contact comes up again, written as a year, a month and a day.', 'example' => '2026-12-14'],
            ],
            'returns' => 'The rhythm as it now stands. A contact of another account answers 404, and so does a contact for whom keep in touch is off.',
            'response' => ['data' => $jimSnoozed],
        ],
        [
            'id' => 'contact-rhythm-snooze-destroy',
            'returnFields' => $rhythmFields,
            'title' => 'Cancel the snooze of a contact',
            'label' => 'Cancel a snooze',
            'method' => 'DELETE',
            'path' => '/vaults/{vault}/contacts/{contact}/rhythm/snooze',
            'examplePath' => '/vaults/'.$vaultSlug.'/contacts/'.$jimSlug.'/rhythm/snooze',
            'description' => 'End the snooze of a contact now, so the suggestion comes back on the next suggested day, or today when that day has passed. A contact without a snooze answers the same way.',
            'body' => [
                'The contact that represents you, an archived contact and a partial contact answer 422 on until, with the sentences the rhythm itself is refused with.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => $identifier,
            'returns' => 'The rhythm as it now stands. A contact of another account answers 404, and so does a contact for whom keep in touch is off.',
            'response' => ['data' => $jim],
        ],
    ],
];
