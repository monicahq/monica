<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\ViewModels\Docs\ApiDocsFields;
use App\ViewModels\Docs\ApiDocsViewModel;

$base = ApiDocsViewModel::baseUrl();

$vaultSlug = 'dunder-mifflin';
$smartListId = '9c4e2f71-5a38-4d06-b1e7-62f0a8d3c915';
$sectionId = '2f8b6d14-7c93-4e05-a1d6-58e0b3c9f742';

$definition = [
    'match' => 'all',
    'conditions' => [
        ['criterion' => 'favourite', 'operator' => 'is_true'],
        ['criterion' => 'last_in_touch', 'operator' => 'more_than_ago', 'value' => ['amount' => 3, 'unit' => 'months']],
    ],
];

$smartList = [
    'type' => 'smart_list',
    'id' => $smartListId,
    'attributes' => [
        'name' => 'Friends to call',
        'description' => 'Favourites nobody has spoken to in three months.',
        'icon' => 'heart',
        'colour' => '#3f5fd0',
        'position' => 1,
        'template_ids' => null,
        'definition' => $definition,
        'sort' => null,
        'direction' => null,
        'hidden_column_ids' => [],
        'issues' => [],
        'created_at' => 1791547200,
        'updated_at' => 1791547200,
    ],
    'links' => [
        'self' => $base.'/vaults/'.$vaultSlug.'/smart-lists/'.$smartListId,
        'web' => 'https://app.monicahq.com/vaults/'.$vaultSlug.'/smart-lists/'.$smartListId,
    ],
];

$contact = [
    'type' => 'contact',
    'id' => '3b9e1f70-4c2d-4a86-b5e3-7d0a62f8c915',
    'attributes' => ['slug' => 'pam-beesly', 'name' => 'Pam Beesly', 'first_name' => 'Pam', 'last_name' => 'Beesly', 'is_favourite' => true],
    'links' => [
        'self' => $base.'/vaults/'.$vaultSlug.'/contacts/3b9e1f70-4c2d-4a86-b5e3-7d0a62f8c915',
        'web' => 'https://app.monicahq.com/vaults/'.$vaultSlug.'/contacts/pam-beesly',
    ],
];

$flagNote = 'Smart lists are not yet available to every account. Until they are available to yours, every endpoint here answers 404.';
$onHoldNote = 'A list holding a condition that needs correcting (a deleted template, group, choice or field, or a field no version holds any more) is on hold: it answers 409 with a message and the issues, each with its path in the definition, its kind and its reason. A list naming a sensitive field answers 403 to a key without the sensitive-fields ability. A query running past the time budget of the instance answers 503.';
$rateLimit = 'Sixty requests per minute, per user, shared by every key and device.';
$webLink = 'The address of the list in Monica, for a person rather than a key.';

$vaultIdentifier = [
    ['name' => 'vault', 'type' => 'string', 'required' => true, 'description' => 'The vault the smart lists live in, named either by the readable name it reports as slug or by its id.'],
];

$smartListIdentifier = [
    ...$vaultIdentifier,
    ['name' => 'smartList', 'type' => 'uuid', 'required' => true, 'description' => 'The id of the smart list. One addressed through the wrong vault, or belonging to another account, answers 404.'],
];

$pageParams = [
    ['name' => 'page', 'type' => 'integer', 'required' => false, 'description' => 'Which page to answer with.', 'default' => '1', 'example' => 1],
    ['name' => 'per_page', 'type' => 'integer', 'required' => false, 'description' => 'How many records one page holds, between 1 and 100. A number outside the range is brought back into it rather than refused.', 'default' => '25', 'example' => 25],
];

$definitionDescription = 'The conditions, as an object holding match (all or any) and conditions, a list of conditions and nested groups, five levels deep at most and fifty conditions at most. A condition holds criterion, operator, value when the operator takes one, fields for a template field and parameters when the criterion takes any. List the criteria of a vault says which exist and what each takes.';

$smartListAttributes = [
    ['name' => 'name', 'type' => 'string', 'description' => 'What the list is called.'],
    ['name' => 'description', 'type' => 'string', 'description' => 'What it is for, or null.'],
    ['name' => 'icon', 'type' => 'string', 'description' => 'The icon shown beside it, or null for the default one.'],
    ['name' => 'colour', 'type' => 'string', 'description' => 'The colour of the icon, as a hex colour.'],
    ['name' => 'position', 'type' => 'integer', 'description' => 'Where it stands among the lists of the vault, counting from 1.'],
    ['name' => 'template_ids', 'type' => 'array', 'description' => 'The ids of the templates whose contacts the list reads, or null for every template, including ones added later.'],
    ['name' => 'definition', 'type' => 'object', 'description' => $definitionDescription, 'opaque' => true],
    ['name' => 'sort', 'type' => 'string', 'description' => 'The order its people are listed in, or null for the order of the people list.'],
    ['name' => 'direction', 'type' => 'string', 'description' => 'asc or desc, or null.'],
    ['name' => 'hidden_column_ids', 'type' => 'array', 'description' => 'The ids of the columns of the vault this list leaves out.'],
    ['name' => 'issues', 'type' => 'array', 'description' => 'What holds the list back, each as its path in the definition, its kind (incomplete or invalid) and its reason. Empty for a list that works.'],
    ['name' => 'created_at', 'type' => 'timestamp', 'description' => 'When it was created, as a count of seconds since 1970.'],
    ['name' => 'updated_at', 'type' => 'timestamp', 'description' => 'When it last changed, as a count of seconds since 1970, or null.'],
];

$contactPage = [
    ['name' => 'data', 'type' => 'array', 'description' => 'The people on this page, each a contact exactly as List contacts gives it. An empty list rather than an error when there are none.', 'opaque' => true],
    ['name' => 'meta', 'type' => 'object', 'description' => 'Where you are in the collection.'],
    ['name' => 'meta.page', 'type' => 'integer', 'description' => 'The page this is, counting from 1.'],
    ['name' => 'meta.per_page', 'type' => 'integer', 'description' => 'How many one page holds.'],
    ['name' => 'meta.total', 'type' => 'integer', 'description' => 'How many people the list gathers in all.'],
];

$smartListParams = fn (bool $isCreating): array => [
    ['name' => 'name', 'type' => 'string', 'required' => $isCreating, 'description' => 'What the list is called, up to 255 characters.', 'example' => 'Friends to call'],
    ['name' => 'description', 'type' => 'string', 'required' => false, 'description' => 'What it is for, up to 1,000 characters.', 'example' => 'Favourites nobody has spoken to in three months.'],
    ['name' => 'icon', 'type' => 'string', 'required' => false, 'description' => 'One of star, heart, gift, calendar, clock, place, people, organization, journal, info, tag and reminder.', 'example' => 'heart'],
    ['name' => 'colour', 'type' => 'string', 'required' => false, 'description' => 'One of the vault colours, as a hex colour. Blue when left out on create.', 'example' => '#3f5fd0'],
    ['name' => 'template_ids', 'type' => 'array', 'required' => false, 'description' => 'The ids of the templates to read, at least one, or null for every template.'],
    ['name' => 'definition', 'type' => 'object', 'required' => $isCreating, 'description' => $definitionDescription.' A definition that cannot be saved answers 422, with errors.definition holding every issue it found.', 'example' => $definition],
];

return [
    'name' => 'Smart lists',
    'description' => 'Saved conditions that gather the contacts of a vault who meet them. Nobody is added or removed by hand: a contact enters or leaves a list as its data, its relationships, its life events and the date change.',
    'sections' => [
        [
            'id' => 'smart-lists-index',
            'flag' => 'smart-lists',
            'returnFields' => [
                ...ApiDocsFields::all('smart_list', 'smart list', 'smart lists', $smartListAttributes),
                ['name' => 'data[].links.web', 'type' => 'string', 'description' => $webLink],
            ],
            'title' => 'List the smart lists of a vault',
            'label' => 'List smart lists',
            'method' => 'GET',
            'path' => '/vaults/{vault}/smart-lists',
            'examplePath' => '/vaults/'.$vaultSlug.'/smart-lists',
            'description' => 'List the smart lists of a vault, in the order the vault shows them.',
            'body' => [$flagNote],
            'rateLimit' => $rateLimit,
            'pathParams' => $vaultIdentifier,
            'returns' => 'Every smart list of the vault. A vault of another account answers 404.',
            'response' => ['data' => [$smartList]],
        ],
        [
            'id' => 'smart-lists-show',
            'flag' => 'smart-lists',
            'returnFields' => ApiDocsFields::one('smart_list', 'smart list', $smartListAttributes, webLink: $webLink),
            'title' => 'Get a smart list',
            'label' => 'Get a smart list',
            'method' => 'GET',
            'path' => '/vaults/{vault}/smart-lists/{smartList}',
            'examplePath' => '/vaults/'.$vaultSlug.'/smart-lists/'.$smartListId,
            'description' => 'Retrieve one smart list, with its definition and whatever holds it back.',
            'body' => [$flagNote],
            'rateLimit' => $rateLimit,
            'pathParams' => $smartListIdentifier,
            'returns' => 'A smart list object. One of another account or vault answers 404.',
            'response' => ['data' => $smartList],
        ],
        [
            'id' => 'smart-lists-create',
            'flag' => 'smart-lists',
            'returnFields' => ApiDocsFields::one('smart_list', 'smart list', $smartListAttributes, webLink: $webLink),
            'title' => 'Create a smart list',
            'label' => 'Create a smart list',
            'method' => 'POST',
            'path' => '/vaults/{vault}/smart-lists',
            'examplePath' => '/vaults/'.$vaultSlug.'/smart-lists',
            'description' => 'Create a smart list, placed last. A definition must hold at least one finished, valid condition.',
            'body' => [
                'Refused with 422: a name left out, an icon not offered, an empty list of templates, a definition without a condition ("Add at least one condition."), and a definition holding an unfinished or invalid condition, each named in errors.definition.',
                $flagNote,
            ],
            'rateLimit' => $rateLimit,
            'pathParams' => $vaultIdentifier,
            'bodyParams' => $smartListParams(true),
            'returns' => 'The smart list created.',
            'responseStatus' => 201,
            'response' => ['data' => $smartList],
        ],
        [
            'id' => 'smart-lists-update',
            'flag' => 'smart-lists',
            'returnFields' => ApiDocsFields::one('smart_list', 'smart list', $smartListAttributes, webLink: $webLink),
            'title' => 'Update a smart list',
            'label' => 'Update a smart list',
            'method' => 'PUT',
            'path' => '/vaults/{vault}/smart-lists/{smartList}',
            'examplePath' => '/vaults/'.$vaultSlug.'/smart-lists/'.$smartListId,
            'description' => 'Change the details, the templates or the conditions of a smart list. What is left out is kept; what is sent as null is cleared.',
            'body' => [
                'The definition sent replaces the whole definition. It is refused as on create.',
                $flagNote,
            ],
            'rateLimit' => $rateLimit,
            'pathParams' => $smartListIdentifier,
            'bodyParams' => $smartListParams(false),
            'returns' => 'The smart list as it now stands. One of another account or vault answers 404.',
            'response' => ['data' => $smartList],
        ],
        [
            'id' => 'smart-lists-destroy',
            'flag' => 'smart-lists',
            'title' => 'Delete a smart list',
            'label' => 'Delete a smart list',
            'method' => 'DELETE',
            'path' => '/vaults/{vault}/smart-lists/{smartList}',
            'examplePath' => '/vaults/'.$vaultSlug.'/smart-lists/'.$smartListId,
            'description' => 'Delete a smart list. Only the list and its conditions go. Nobody it gathers is touched.',
            'body' => ['This cannot be undone.', $flagNote],
            'rateLimit' => $rateLimit,
            'pathParams' => $smartListIdentifier,
            'returns' => 'Nothing. One of another account or vault answers 404.',
            'responseStatus' => 204,
        ],
        [
            'id' => 'smart-lists-duplicate',
            'flag' => 'smart-lists',
            'returnFields' => ApiDocsFields::one('smart_list', 'smart list', $smartListAttributes, webLink: $webLink),
            'title' => 'Duplicate a smart list',
            'label' => 'Duplicate a smart list',
            'method' => 'POST',
            'path' => '/vaults/{vault}/smart-lists/{smartList}/duplicate',
            'examplePath' => '/vaults/'.$vaultSlug.'/smart-lists/'.$smartListId.'/duplicate',
            'description' => 'Copy a smart list with its conditions and its view. The copy is placed last and named after the original, followed by (copy).',
            'body' => [$flagNote],
            'rateLimit' => $rateLimit,
            'pathParams' => $smartListIdentifier,
            'returns' => 'The copy. One of another account or vault answers 404.',
            'responseStatus' => 201,
            'response' => ['data' => [...$smartList, 'attributes' => [...$smartList['attributes'], 'name' => 'Friends to call (copy)', 'position' => 2]]],
        ],
        [
            'id' => 'smart-lists-position-update',
            'flag' => 'smart-lists',
            'returnFields' => ApiDocsFields::one('smart_list', 'smart list', $smartListAttributes, webLink: $webLink),
            'title' => 'Move a smart list',
            'label' => 'Move a smart list',
            'method' => 'PUT',
            'path' => '/vaults/{vault}/smart-lists/{smartList}/position',
            'examplePath' => '/vaults/'.$vaultSlug.'/smart-lists/'.$smartListId.'/position',
            'description' => 'Move a smart list to another place in the order of the vault. The others shift to make room.',
            'body' => [$flagNote],
            'rateLimit' => $rateLimit,
            'pathParams' => $smartListIdentifier,
            'bodyParams' => [
                ['name' => 'position', 'type' => 'integer', 'required' => true, 'description' => 'The place to move it to, counting from 1. A number past the end puts it last; one below 1 answers 422.', 'example' => 1],
            ],
            'returns' => 'The smart list in its new place.',
            'response' => ['data' => $smartList],
        ],
        [
            'id' => 'smart-lists-view-update',
            'flag' => 'smart-lists',
            'returnFields' => ApiDocsFields::one('smart_list', 'smart list', $smartListAttributes, webLink: $webLink),
            'title' => 'Set how a smart list shows its people',
            'label' => 'Set the view of a smart list',
            'method' => 'PUT',
            'path' => '/vaults/{vault}/smart-lists/{smartList}/view',
            'examplePath' => '/vaults/'.$vaultSlug.'/smart-lists/'.$smartListId.'/view',
            'description' => 'Save the order and the columns of one smart list, apart from the people list and from every other list.',
            'body' => ['What is left out is kept. A column of another vault answers 422.', $flagNote],
            'rateLimit' => $rateLimit,
            'pathParams' => $smartListIdentifier,
            'bodyParams' => [
                ['name' => 'sort', 'type' => 'string', 'required' => false, 'description' => 'An order the people list offers, such as name, added or updated, or null.', 'example' => 'added'],
                ['name' => 'direction', 'type' => 'string', 'required' => false, 'description' => 'asc or desc, or null.', 'example' => 'desc'],
                ['name' => 'hidden_column_ids', 'type' => 'array', 'required' => false, 'description' => 'The ids of the columns to leave out, as Get the columns of the people list gives them.'],
            ],
            'returns' => 'The smart list with its new view.',
            'response' => ['data' => [...$smartList, 'attributes' => [...$smartList['attributes'], 'sort' => 'added', 'direction' => 'desc']]],
        ],
        [
            'id' => 'smart-lists-contacts-index',
            'flag' => 'smart-lists',
            'returnFields' => $contactPage,
            'title' => 'List the people a smart list gathers',
            'label' => 'List the people of a list',
            'method' => 'GET',
            'path' => '/vaults/{vault}/smart-lists/{smartList}/contacts',
            'examplePath' => '/vaults/'.$vaultSlug.'/smart-lists/'.$smartListId.'/contacts',
            'description' => 'List the people who meet the conditions of a smart list right now. Each appears once, however many conditions they meet.',
            'body' => ['A search narrows the people answered without changing the list.', $onHoldNote, $flagNote],
            'rateLimit' => $rateLimit,
            'pathParams' => $smartListIdentifier,
            'queryParams' => [
                ['name' => 'query', 'type' => 'string', 'required' => false, 'description' => 'Only people whose name or nickname holds this.'],
                ['name' => 'sort', 'type' => 'string', 'required' => false, 'description' => 'An order the people list offers. The order saved for the list when left out.'],
                ['name' => 'direction', 'type' => 'string', 'required' => false, 'description' => 'asc or desc.'],
                ...$pageParams,
            ],
            'returns' => 'A page of contact objects, as List contacts gives them, and how many there are in all.',
            'response' => ['data' => [$contact], 'meta' => ['page' => 1, 'per_page' => 25, 'total' => 1]],
        ],
        [
            'id' => 'smart-lists-count-show',
            'flag' => 'smart-lists',
            'returnFields' => [
                ['name' => 'count', 'type' => 'integer', 'description' => 'How many people meet the conditions right now.'],
            ],
            'title' => 'Count the people a smart list gathers',
            'label' => 'Count the people of a list',
            'method' => 'GET',
            'path' => '/vaults/{vault}/smart-lists/{smartList}/count',
            'examplePath' => '/vaults/'.$vaultSlug.'/smart-lists/'.$smartListId.'/count',
            'description' => 'Count the people who meet the conditions of a smart list right now.',
            'body' => [$onHoldNote, $flagNote],
            'rateLimit' => $rateLimit,
            'pathParams' => $smartListIdentifier,
            'returns' => 'The count.',
            'response' => ['count' => 12],
        ],
        [
            'id' => 'smart-lists-preview-show',
            'flag' => 'smart-lists',
            'returnFields' => [
                ['name' => 'count', 'type' => 'integer', 'description' => 'How many people meet the finished conditions, or null while a condition is invalid.'],
                ['name' => 'issues', 'type' => 'array', 'description' => 'What is unfinished or wrong in the definition, each as its path, its kind (incomplete or invalid) and its reason.', 'opaque' => true],
                ...$contactPage,
            ],
            'title' => 'Preview a definition',
            'label' => 'Preview a definition',
            'method' => 'POST',
            'path' => '/vaults/{vault}/smart-lists/preview',
            'examplePath' => '/vaults/'.$vaultSlug.'/smart-lists/preview',
            'description' => 'See who a definition gathers, without saving anything.',
            'body' => [
                'An unfinished condition is left out and reported in issues. An invalid one holds the whole preview back: count is null and data is empty.',
                $flagNote,
            ],
            'rateLimit' => $rateLimit,
            'pathParams' => $vaultIdentifier,
            'bodyParams' => [
                ['name' => 'definition', 'type' => 'object', 'required' => true, 'description' => $definitionDescription, 'example' => $definition],
                ['name' => 'template_ids', 'type' => 'array', 'required' => false, 'description' => 'The ids of the templates to read, or null for every template.'],
            ],
            'returns' => 'The count, the issues and a page of contact objects.',
            'response' => ['count' => 1, 'issues' => [], 'data' => [$contact], 'meta' => ['page' => 1, 'per_page' => 25, 'total' => 1]],
        ],
        [
            'id' => 'smart-list-criteria-index',
            'flag' => 'smart-lists',
            'returnFields' => [
                ['name' => 'criteria', 'type' => 'array', 'description' => 'Every criterion a condition can ask about, each with its id, its label and its operators. An operator has an id, a label and value, the kind of value it takes: none, text, number, number_range, date, date_range, month, duration, item, items or record.', 'opaque' => true],
                ['name' => 'fields', 'type' => 'array', 'description' => 'Every template field that can be filtered, once per identity however many versions and templates hold it: identity (section, parent, key and type), label, section, parent_label, templates, historical_only, repeatable, value_list, operators and, for a relation field, records.', 'opaque' => true],
                ['name' => 'value_kinds', 'type' => 'object', 'description' => 'How each kind of value is written, and the parts of an address.', 'opaque' => true],
                ['name' => 'domains', 'type' => 'object', 'description' => 'What a condition can name, each as an id and a name: templates, value_lists, groups, categories, relationship_types, life_event_types, life_event_categories, contacts and relationship_statuses.', 'opaque' => true],
            ],
            'title' => 'List the criteria of a vault',
            'label' => 'List criteria',
            'method' => 'GET',
            'path' => '/vaults/{vault}/smart-list-criteria',
            'examplePath' => '/vaults/'.$vaultSlug.'/smart-list-criteria',
            'description' => 'Describe what a condition can ask in a vault, for the templates given. Sensitive fields are left out for a key without the sensitive-fields ability.',
            'body' => [$flagNote],
            'rateLimit' => $rateLimit,
            'pathParams' => $vaultIdentifier,
            'queryParams' => [
                ['name' => 'template_ids', 'type' => 'array', 'required' => false, 'description' => 'Only the fields of these templates. Every template when left out.'],
            ],
            'returns' => 'The criteria, the fields, the kinds of value and the domains.',
            'response' => [
                'criteria' => [['id' => 'favourite', 'label' => 'Favourite', 'operators' => [['id' => 'is_true', 'label' => 'is yes', 'value' => 'none']]]],
                'fields' => [[
                    'identity' => ['section' => $sectionId, 'parent' => null, 'key' => 'birthday', 'type' => 'date'],
                    'label' => 'Birthday', 'section' => 'Personal information', 'parent_label' => null,
                    'templates' => ['Friend'], 'historical_only' => false, 'repeatable' => false, 'value_list' => null,
                    'operators' => [['id' => 'occurs_within_the_next', 'label' => 'occurs within the next', 'value' => 'duration']],
                    'records' => null,
                ]],
                'value_kinds' => ['duration' => ['amount' => 'integer from 1 to 1000', 'unit' => ['days', 'weeks', 'months', 'years']]],
                'domains' => ['templates' => [['id' => '5d2a7c91-3e48-4b06-9f1d-a83c60e2b4f7', 'name' => 'Friend']], 'groups' => [], 'categories' => []],
            ],
        ],
    ],
];
