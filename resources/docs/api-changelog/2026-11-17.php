<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

$updates = [
    'PUT /me',
    'PUT /me/contact-list-view',
    'PUT /notification-channels/{channel}',
    'PUT /notification-preferences',
    'PUT /vaults/{vault}',
    'PUT /entity-types/{entityType}',
    'PUT /templates/{template}',
    'PUT /templates/{template}/versions/{version}/pages/{page}',
    'PUT /templates/{template}/versions/{version}/sections/{section}',
    'PUT /templates/{template}/versions/{version}/sections/{section}/fields/{field}',
    'PUT /life-event-categories/{lifeEventCategory}',
    'PUT /life-event-types/{lifeEventType}',
    'PUT /life-event-types/{lifeEventType}/fields',
    'PUT /relationship-categories/{relationshipCategory}',
    'PUT /relationship-types/{relationshipType}',
    'PUT /locations/{location}',
    'PUT /possession-types/{possessionType}',
    'PUT /possession-types/{possessionType}/groups/{group}',
    'PUT /possession-types/{possessionType}/fields/{field}',
    'PUT /possession-tags/{possessionTag}',
    'PUT /possession-conditions/{possessionCondition}',
    'PUT /vaults/{vault}/possessions/{possession}',
    'PUT /vaults/{vault}/contact-list-columns',
    'PUT /vaults/{vault}/contacts/{contact}/name',
    'PUT /vaults/{vault}/contacts/{contact}/name-representations',
    'PUT /vaults/{vault}/contacts/{contact}/sections/{section}',
    'PUT /vaults/{vault}/contacts/{contact}/reminders/{reminder}',
    'PUT /vaults/{vault}/life-events/{lifeEvent}',
    'PUT /vaults/{vault}/groups/{group}/notes/{note}',
    'PUT /vaults/{vault}/groups/{group}/reminders/{reminder}',
];

return [
    'date' => '2026-11-17',
    'entries' => [
        [
            'id' => 'changelog-entries',
            'kind' => 'Added',
            'group' => 'What’s new',
            'title' => 'Adds the changes of What’s new',
            'summary' => 'List the changes published over the last 30 or 90 days, with how many you have not seen yet, and mark them all as seen. Vote on a change, take the vote back, read its comments and write one, public, anonymous or for the administrators only.',
            'why' => 'An integration could not tell its people what changed in the product, nor carry their feedback back.',
            'changes' => [
                ['field' => 'changelog_entry', 'change' => 'Added', 'endpoints' => ['GET /changelog-entries', 'PUT /changelog-entries/seen']],
                ['field' => 'changelog_vote', 'change' => 'Added', 'endpoints' => ['PUT /changelog-entries/{entry}/vote', 'DELETE /changelog-entries/{entry}/vote']],
                ['field' => 'changelog_comment', 'change' => 'Added', 'endpoints' => ['GET /changelog-entries/{entry}/comments', 'POST /changelog-entries/{entry}/comments']],
            ],
            'example' => [
                'label' => 'POST changelog-entries/{entry}/comments',
                'after' => '{ "body": "Can we book it for the Dundies?", "is_anonymous": true }',
            ],
        ],
        [
            'id' => 'one-update-rule',
            'kind' => 'Changed',
            'group' => 'Getting started',
            'title' => 'Every PUT keeps what is left out and clears what is sent as null',
            'summary' => 'Every update endpoint now follows one rule. A field left out of the body keeps its stored value, and a field sent as null is cleared. A field that cannot be empty, such as a name, a label or a cadence, refuses null with 422. A boolean left out keeps its value. A list sent whole (tags, options, columns, the ways a name is written, the groups and fields of a life event type) keeps the stored list when left out and replaces it when sent. Before, these endpoints either required every field or cleared the ones left out. A relationship type left without role_b now keeps its own role_b rather than copying role_a. A notification channel destination and a notification preference timezone sent as null still keep what is saved.',
            'why' => 'Each endpoint had its own idea of what a missing field meant, so changing one thing meant reading the record first and sending all of it back. Now a request carries only the change.',
            'breaking' => true,
            'impact' => 'An integration that cleared a field by leaving it out now keeps the old value. Send the field as null to clear it.',
            'changes' => [
                ['field' => 'A field left out keeps its stored value', 'change' => 'Changed', 'endpoints' => $updates],
                ['field' => 'Send null to clear a field', 'change' => 'Changed', 'endpoints' => $updates],
                ['field' => 'role_b left out keeps its role rather than copying role_a', 'change' => 'Changed', 'endpoints' => ['PUT /relationship-types/{relationshipType}']],
            ],
            'example' => [
                'label' => 'Renaming a vault',
                'before' => '{"name": "Scranton", "description": "The branch.", "colour": "#9a3f2b"}',
                'after' => '{"name": "Scranton"}',
            ],
        ],
        [
            'id' => 'vault-reminders',
            'kind' => 'Added',
            'group' => 'Reminders',
            'title' => 'List every reminder of a vault',
            'summary' => 'GET /vaults/{vault}/reminders lists every reminder of a vault about a contact or a group, whatever its date, a page at a time. The about parameter keeps the reminders about a contact or about a group. The reminders about a group are left out while groups are not available to the account.',
            'why' => 'The reminders of a vault could only be read one contact or one group at a time, or through the dates they produce, which leave out a reminder whose next date is far off.',
            'breaking' => false,
            'changes' => [
                ['field' => 'GET /vaults/{vault}/reminders', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/reminders']],
            ],
        ],
        [
            'id' => 'reminder-contact-attribute',
            'kind' => 'Added',
            'group' => 'Reminders',
            'title' => 'A reminder names the contact it is about',
            'summary' => 'Every reminder now carries attributes.contact: the id and the name of the contact it is about, or null for a reminder about a group.',
            'why' => 'A reminder already named its group. With the list of every reminder of a vault, a reminder has to say who it is about without a second request.',
            'breaking' => false,
            'changes' => [
                ['field' => 'attributes.contact', 'change' => 'Added', 'endpoints' => [
                    'GET /vaults/{vault}/reminders',
                    'GET /vaults/{vault}/contacts/{contact}/reminders',
                    'POST /vaults/{vault}/contacts/{contact}/reminders',
                    'GET /vaults/{vault}/contacts/{contact}/reminders/{reminder}',
                    'PUT /vaults/{vault}/contacts/{contact}/reminders/{reminder}',
                    'GET /vaults/{vault}/groups/{group}/reminders',
                    'POST /vaults/{vault}/groups/{group}/reminders',
                    'GET /vaults/{vault}/groups/{group}/reminders/{reminder}',
                    'PUT /vaults/{vault}/groups/{group}/reminders/{reminder}',
                ]],
            ],
            'example' => [
                'label' => 'A reminder about a contact',
                'after' => '{"contact": {"id": "0b6d2f4e-8a13-4c57-9e02-6f3a1d8b7c45", "name": "Pam Beesly"}, "group": null}',
            ],
        ],
        [
            'id' => 'value-lists',
            'kind' => 'Added',
            'group' => 'Templates',
            'title' => 'List the value lists of the account',
            'summary' => 'GET /value-lists lists the shared value lists of the account with their choices, a page at a time. The id of a list is what value_list_id takes when a field is added or configured.',
            'why' => 'A field offering choices names its value list by id, and there was no way to read those ids through the API.',
            'breaking' => false,
            'changes' => [
                ['field' => 'GET /value-lists', 'change' => 'Added', 'endpoints' => ['GET /value-lists']],
            ],
        ],
    ],
];
