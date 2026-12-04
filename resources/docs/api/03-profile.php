<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\Helpers\AvailableLocales;
use App\ViewModels\Docs\ApiDocsFields;
use App\ViewModels\Docs\ApiDocsViewModel;

$base = ApiDocsViewModel::baseUrl();

$locales = AvailableLocales::codes();
$languages = count($locales) === 1
    ? $locales[0]
    : implode(', ', array_slice($locales, 0, -1)).' or '.$locales[count($locales) - 1];

$user = [
    'type' => 'user',
    'id' => '1',
    'attributes' => [
        'first_name' => 'Michael',
        'last_name' => 'Scott',
        'email' => 'michael.scott@dundermifflin.com',
        'email_verified' => true,
        'locale' => 'en',
        'timezone' => 'America/New_York',
        'time_format' => '24',
        'date_format' => null,
        'name_order' => 'given_first',
        'number_format' => null,
        'contact_list_grouping' => 'favourites',
        'contact_list_sort' => 'last-spoke',
        'contact_list_direction' => 'desc',
        'shows_vault_list' => true,
        'welcomed_at' => 1756252860,
        'full_access_offer_dismissed_at' => null,
        'created_at' => 1756252800,
        'updated_at' => 1756339200,
    ],
    'links' => [
        'self' => $base.'/me',
    ],
];

$userAttributes = [
    ['name' => 'first_name', 'type' => 'string', 'description' => 'The given name, up to 255 characters. Which of the two names is shown first is name_order rather than this.'],
    ['name' => 'last_name', 'type' => 'string', 'description' => 'The family name, up to 255 characters.'],
    ['name' => 'email', 'type' => 'string', 'description' => 'The address the account signs in with, up to 255 characters, always in lower case. It is unique across the instance.'],
    ['name' => 'email_verified', 'type' => 'boolean', 'description' => 'Whether the address has been confirmed. Worked out from when it was confirmed rather than stored as a flag, so the moment itself is not something the API hands out.'],
    ['name' => 'locale', 'type' => 'string', 'description' => "The language the product speaks to this person: one of {$languages}. It never affects anything the person themselves wrote."],
    ['name' => 'timezone', 'type' => 'string', 'description' => 'The zone their times are shown in, as an identifier such as Europe/Paris, up to 64 characters. Every timestamp in this API is a count of seconds regardless, so this is about what a screen shows rather than about what you receive.'],
    ['name' => 'time_format', 'type' => 'string', 'description' => 'Either 24 or 12, saying which clock they read.'],
    ['name' => 'date_format', 'type' => 'string', 'description' => 'How a date is written for them: one of d/m/Y, m/d/Y, Y-m-d or j F Y, or null when they have not chosen and the language decides.'],
    ['name' => 'name_order', 'type' => 'string', 'description' => 'Either given_first or family_first. Which name comes first varies by culture, so it is a setting rather than an assumption.'],
    ['name' => 'number_format', 'type' => 'string', 'description' => 'How a number is grouped and pointed: one of comma_dot, dot_comma, space_comma or no_separator, or null when they have not chosen and the language decides.'],
    ['name' => 'contact_list_grouping', 'type' => 'string', 'description' => 'Which people the contact list was last showing them: one of all, favourites or names-only, or null until they have opened the list.'],
    ['name' => 'contact_list_sort', 'type' => 'string', 'description' => 'What the contact list was last ordered by: one of name, nickname, last-spoke or added, or null until they have opened the list.'],
    ['name' => 'contact_list_direction', 'type' => 'string', 'description' => 'Which way round that order ran: asc or desc, or null until they have opened the list.'],
    ['name' => 'shows_vault_list', 'type' => 'boolean', 'description' => 'Whether the person lands on the list of their vaults, or goes straight to their default vault. True until they turn it off. While it is false, their default vault cannot be deleted.'],
    ['name' => 'welcomed_at', 'type' => 'timestamp', 'description' => 'When the user dismissed the welcome screen, as a count of seconds, or null if they have not.'],
    ['name' => 'full_access_offer_dismissed_at', 'type' => 'timestamp', 'description' => 'When the user hid the banner offering full access, as a count of seconds, or null if they have not.'],
    ['name' => 'created_at', 'type' => 'timestamp', 'description' => 'When the account was opened, as a count of seconds since 1970 rather than a written date.'],
    ['name' => 'updated_at', 'type' => 'timestamp', 'description' => 'When the profile last changed, as a count of seconds. Equal to created_at until it first changes.'],
];

return [
    'name' => 'Your profile',
    'description' => 'The person behind the account: their name, the language they read in and the zone their days are counted in.',
    'sections' => [
        [
            'id' => 'me-show',
            'returnFields' => ApiDocsFields::one('user', 'person the token acts as', $userAttributes),
            'title' => 'Get your profile',
            'label' => 'Get your profile',
            'method' => 'GET',
            'path' => '/me',
            'description' => 'Retrieve the user the token belongs to. A token acts as one person, so there is nobody else to ask for here and no id in the URL.',
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'returns' => 'A user object. Credentials never appear in it: not the password, not the second factor, not the recovery codes.',
            'response' => ['data' => $user],
        ],
        [
            'id' => 'me-update',
            'returnFields' => ApiDocsFields::one('user', 'person the token acts as', $userAttributes),
            'title' => 'Update your profile',
            'label' => 'Update your profile',
            'method' => 'PUT',
            'path' => '/me',
            'description' => 'Update the name of the user the token belongs to.',
            'body' => [
                'The address the user signs in with is not changed here. Changing it asks for the password again, which only the security settings can do, so an `email` sent here is ignored. Preferences such as the locale, the time zone and the clock are not changed here either.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'bodyParams' => [
                [
                    'name' => 'first_name',
                    'type' => 'string',
                    'required' => false,
                    'description' => 'The first name of the user. Maximum 255 characters. It cannot be null.',
                    'example' => 'Michael',
                ],
                [
                    'name' => 'last_name',
                    'type' => 'string',
                    'required' => false,
                    'description' => 'The last name of the user. Maximum 255 characters. It cannot be null.',
                    'example' => 'Scott',
                ],
            ],
            'returns' => 'The updated user object.',
            'response' => ['data' => $user],
        ],
        [
            'id' => 'me-contact-list-view-update',
            'returnFields' => ApiDocsFields::one('user', 'person the token acts as', $userAttributes),
            'title' => 'Set your contact list view',
            'label' => 'Set your contact list view',
            'method' => 'PUT',
            'path' => '/me/contact-list-view',
            'description' => 'Set the view the contact list opens on for the user the token belongs to.',
            'body' => [
                'The three choices make one view. A choice left out keeps the one stored, so sending a grouping alone changes the grouping and keeps the order. None of the three can be null.',
                'It applies to every vault the user reaches, and it changes what the interface opens on rather than what this API answers: reading a contact list here takes its own filter, sort and direction, and neither reads nor writes this.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'bodyParams' => [
                [
                    'name' => 'grouping',
                    'type' => 'string',
                    'required' => false,
                    'description' => 'Which people the list shows: all, favourites or names-only.',
                    'example' => 'favourites',
                ],
                [
                    'name' => 'sort',
                    'type' => 'string',
                    'required' => false,
                    'description' => 'What the list is ordered by: name, nickname, last-spoke or added.',
                    'example' => 'last-spoke',
                ],
                [
                    'name' => 'direction',
                    'type' => 'string',
                    'required' => false,
                    'description' => 'Which way round that order runs: asc or desc.',
                    'example' => 'desc',
                ],
            ],
            'returns' => 'The updated user object.',
            'response' => ['data' => $user],
        ],
        [
            'id' => 'me-welcome-update',
            'returnFields' => ApiDocsFields::one('user', 'person the token acts as', $userAttributes),
            'title' => 'Dismiss the welcome screen',
            'label' => 'Dismiss the welcome screen',
            'method' => 'PUT',
            'path' => '/me/welcome',
            'description' => 'Record that the user the token belongs to has read the welcome screen.',
            'body' => [
                'A new account is sent to a welcome screen the first time it reaches the web application. An application that shows its own welcome calls this so the web one does not greet the same person twice.',
                'Dismissing it twice keeps the first moment, because that is when it was read. The screen itself stays open to anybody who asks for it, so there is nothing to undo.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'returns' => 'The updated user object.',
            'response' => ['data' => $user],
        ],
        [
            'id' => 'me-full-access-offer-update',
            'returnFields' => ApiDocsFields::one('user', 'person the token acts as', $userAttributes),
            'title' => 'Hide the offer of full access',
            'label' => 'Hide the offer of full access',
            'method' => 'PUT',
            'path' => '/me/full-access-offer',
            'description' => 'Record that the user the token belongs to no longer wants the banner offering full access.',
            'body' => [
                'A free account sees a banner offering full access at the top of the web application. An application that lets its reader hide it calls this, so the banner is gone on every device.',
                'Hiding it twice keeps the first moment. Nothing brings the banner back, not even a later change of access.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'returns' => 'The updated user object.',
            'response' => ['data' => $user],
        ],
        [
            'id' => 'me-timezone-update',
            'returnFields' => ApiDocsFields::one('user', 'person the token acts as', $userAttributes),
            'title' => 'Set your time zone',
            'label' => 'Set your time zone',
            'method' => 'PUT',
            'path' => '/me/timezone',
            'description' => 'Set the time zone the user the token belongs to reads dates in.',
            'body' => [
                'The zone has to be one of the 419 canonical IANA identifiers, which is the same set the interface offers. The deprecated aliases such as US/Pacific are refused, and so are the bare offsets under Etc. Anything else comes back 422 with the stored zone untouched.',
                'It changes rendering and nothing else. No stored value is rewritten, and no reminder already computed moves: a reminder rule freezes the zone it was created in.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'bodyParams' => [
                [
                    'name' => 'timezone',
                    'type' => 'string',
                    'required' => true,
                    'description' => 'An IANA time zone identifier. Maximum 64 characters.',
                    'example' => 'Europe/Lisbon',
                ],
            ],
            'returns' => 'The updated user object.',
            'response' => ['data' => $user],
        ],
        [
            'id' => 'me-vault-list-update',
            'returnFields' => ApiDocsFields::one('user', 'person the token acts as', $userAttributes),
            'title' => 'Show or skip the list of vaults',
            'label' => 'Show or skip the list of vaults',
            'method' => 'PUT',
            'path' => '/me/vault-list',
            'description' => 'Choose whether the user the token belongs to lands on the list of their vaults, or goes straight to their default vault.',
            'body' => [
                'It is the switch Show the list of vaults on the Preferences screen. It changes where the interface takes the person, and nothing this API returns.',
                'While it is false, the default vault cannot be deleted: DELETE /vaults/{vault} answers 422 for it. Set it back to true first.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'bodyParams' => [
                [
                    'name' => 'shows_vault_list',
                    'type' => 'boolean',
                    'required' => true,
                    'description' => 'True to show the list of vaults, false to go straight to the default vault. Anything else comes back 422.',
                    'example' => false,
                ],
            ],
            'returns' => 'The updated user object.',
            'response' => ['data' => array_replace_recursive($user, ['attributes' => ['shows_vault_list' => false]])],
        ],
    ],
];
