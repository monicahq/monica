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
        'dashboard_expanded_sections' => ['attention', 'favourites'],
        'uses_readable_addresses' => true,
        'uses_gravatar' => false,
        'shows_vault_list' => true,
        'welcomed_at' => 1756252860,
        'full_access_offer_dismissed_at' => null,
        'has_photo' => true,
        'has_password' => true,
        'uploads_available' => true,
        'has_subscription' => false,
        'created_at' => 1756252800,
        'updated_at' => 1756339200,
    ],
    'links' => [
        'self' => $base.'/me',
        'photo' => $base.'/me/photo/96',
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
    ['name' => 'dashboard_expanded_sections', 'type' => 'array', 'description' => 'The sections of the vault dashboard side column the user keeps open, in the order they stand: attention, keep_in_touch, favourites and recently_viewed. Empty when every section is closed, which is where everybody starts.', 'opaque' => true],
    ['name' => 'uses_readable_addresses', 'type' => 'boolean', 'description' => 'Whether the addresses of the web interface show names, such as /vaults/family/contacts/jim-halpert, or identifiers. True until they change it. It changes no address of this API.'],
    ['name' => 'uses_gravatar', 'type' => 'boolean', 'description' => 'Whether a contact without a photo is drawn with the Gravatar of one of their email addresses, rather than their initials. False until they turn it on. It decides what Get the picture of a contact answers.'],
    ['name' => 'shows_vault_list', 'type' => 'boolean', 'description' => 'Whether the person lands on the list of their vaults, or goes straight to their default vault. True until they turn it off. While it is false, their default vault cannot be deleted.'],
    ['name' => 'welcomed_at', 'type' => 'timestamp', 'description' => 'When the user dismissed the welcome screen, as a count of seconds, or null if they have not.'],
    ['name' => 'full_access_offer_dismissed_at', 'type' => 'timestamp', 'description' => 'When the user hid the banner offering full access, as a count of seconds, or null if they have not.'],
    ['name' => 'has_photo', 'type' => 'boolean', 'description' => 'Whether the person has put up a photo of themselves. When true, links.photo gives where to read it.'],
    ['name' => 'has_password', 'type' => 'boolean', 'description' => 'Whether the account has a password. An account that signs in only through single sign on or a passkey has none, and cannot change its email address or be deleted through this API, since both ask for the password.'],
    ['name' => 'uploads_available', 'type' => 'boolean', 'description' => 'Whether the account may upload files at the moment, a photo included. While it is false, Replace your photo answers 404.'],
    ['name' => 'has_subscription', 'type' => 'boolean', 'description' => 'Whether the account has a running subscription, which deleting the account stops. Always false on an instance that does not bill.'],
    ['name' => 'created_at', 'type' => 'timestamp', 'description' => 'When the account was opened, as a count of seconds since 1970 rather than a written date.'],
    ['name' => 'updated_at', 'type' => 'timestamp', 'description' => 'When the profile last changed, as a count of seconds. Equal to created_at until it first changes.'],
];

$userFields = [
    ...ApiDocsFields::one('user', 'person the token acts as', $userAttributes),
    ['name' => 'data.links.photo', 'type' => 'string', 'description' => 'The absolute address the photo is read from, 96 pixels square, or null when the person has no photo. The address stays the same when the photo is replaced.'],
];

$freshUser = array_replace_recursive($user, [
    'attributes' => ['has_photo' => false],
    'links' => ['photo' => null],
]);

$passwordParam = [
    'name' => 'password',
    'type' => 'string',
    'required' => true,
    'description' => 'The current password of the person, up to 255 characters. It proves the request comes from them rather than from whoever holds the token.',
    'example' => 'correct-horse-battery-staple',
];

return [
    'name' => 'Your profile',
    'description' => 'The person behind the account: their name, the language they read in and the zone their days are counted in.',
    'sections' => [
        [
            'id' => 'me-show',
            'returnFields' => $userFields,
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
            'returnFields' => $userFields,
            'title' => 'Update your profile',
            'label' => 'Update your profile',
            'method' => 'PUT',
            'path' => '/me',
            'description' => 'Update the name of the user the token belongs to.',
            'body' => [
                'The address the user signs in with is not changed here, because changing it asks for the password: use Change your email address. An `email` sent here is ignored. Preferences such as the locale, the time zone and the clock are not changed here either.',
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
            'id' => 'me-destroy',
            'title' => 'Delete your account',
            'label' => 'Delete your account',
            'method' => 'DELETE',
            'path' => '/me',
            'description' => 'Delete the account the token belongs to, with every vault, contact and file in it.',
            'body' => [
                'This cannot be undone. A running subscription is stopped first, and the period already paid for is not refunded. Every key and every session of the person is ended, this token included, so any later call with it answers 401.',
                'The current password is asked for, since a token alone is not proof enough for this. An account with no password answers 422 under password and is deleted from Monica on the web instead, where a passkey can confirm it is the person.',
                'Nothing is deleted when Stripe cannot be reached to stop the subscription, or when the deletion fails: both answer 422 under account, and the request can be sent again.',
            ],
            'rateLimit' => 'Five requests per minute, per user, shared with the password check of the web application.',
            'bodyParams' => [$passwordParam],
            'returns' => 'Nothing at all. A wrong password answers 422 under password with That is not the right password.',
            'responseStatus' => 204,
        ],
        [
            'id' => 'me-contact-list-view-update',
            'returnFields' => $userFields,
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
            'id' => 'me-dashboard-sections-update',
            'returnFields' => $userFields,
            'title' => 'Set the open dashboard sections',
            'label' => 'Set the open dashboard sections',
            'method' => 'PUT',
            'path' => '/me/dashboard-sections',
            'description' => 'Set which sections of the vault dashboard side column stay open for the user the token belongs to.',
            'body' => [
                'The list replaces the one stored: a section named is open, a section left out is closed, and an empty list closes them all. The order sent does not matter, since the sections are always stored in the order they stand on the screen.',
                'It applies to the dashboard of every vault the user reaches.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'bodyParams' => [
                [
                    'name' => 'expanded',
                    'type' => 'array',
                    'required' => true,
                    'description' => 'The sections to keep open, each named once: attention, keep_in_touch, favourites or recently_viewed.',
                    'example' => ['attention', 'favourites'],
                ],
            ],
            'returns' => 'The updated user object. A list that is missing, a section that does not exist or a section named twice answers 422.',
            'response' => ['data' => $user],
        ],
        [
            'id' => 'me-welcome-update',
            'returnFields' => $userFields,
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
            'returnFields' => $userFields,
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
            'id' => 'me-preferences-update',
            'returnFields' => $userFields,
            'title' => 'Change your preferences',
            'label' => 'Change your preferences',
            'method' => 'PUT',
            'path' => '/me/preferences',
            'description' => 'Change the language, the formats, the links and the use of Gravatar of the user the token belongs to, as the Preferences screen does.',
            'body' => [
                'Send only what changes: a field left out keeps its stored value. A date or number format sent as null follows the language again. The language and the clock cannot be null, and a user whose locale is null keeps it null until a locale is sent.',
                'They change how the interface and the emails speak and write dates, numbers and addresses. Nothing this API returns changes: timestamps stay counts of seconds, and numbers stay numbers.',
                'Each field takes exactly the values the screen offers, which are the values the user object returns. Anything else comes back 422 with every stored value untouched.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'bodyParams' => [
                ['name' => 'locale', 'type' => 'string', 'required' => false, 'description' => "The language: one of {$languages}, as List languages gives them.", 'example' => 'fr_FR'],
                ['name' => 'time_format', 'type' => 'string', 'required' => false, 'description' => 'The clock: 24 or 12.', 'example' => '12'],
                ['name' => 'date_format', 'type' => 'string', 'required' => false, 'description' => 'One of d/m/Y, m/d/Y, Y-m-d or j F Y, or null to follow the language.'],
                ['name' => 'number_format', 'type' => 'string', 'required' => false, 'description' => 'One of comma_dot, dot_comma, space_comma or no_separator, or null to follow the language.'],
                ['name' => 'uses_readable_addresses', 'type' => 'boolean', 'required' => false, 'description' => 'True for addresses with names, false for addresses with identifiers.'],
                ['name' => 'uses_gravatar', 'type' => 'boolean', 'required' => false, 'description' => 'True to draw a contact without a photo with their Gravatar, false to draw their initials.'],
            ],
            'returns' => 'The updated user object.',
            'response' => ['data' => array_replace_recursive($user, ['attributes' => ['locale' => 'fr_FR', 'time_format' => '12']])],
        ],
        [
            'id' => 'me-timezone-update',
            'returnFields' => $userFields,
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
            'returnFields' => $userFields,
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
        [
            'id' => 'me-email-update',
            'returnFields' => $userFields,
            'title' => 'Change your email address',
            'label' => 'Change your email address',
            'method' => 'PUT',
            'path' => '/me/email',
            'description' => 'Change the address the user the token belongs to signs in with, and is written to at.',
            'body' => [
                'The current password is asked for, since a token alone is not proof enough for this. It is checked before the address: a wrong password answers 422 under password with That is not the right password, and an account with no password answers 422 under password and changes its address from Monica on the web instead, where a passkey can confirm it is the person.',
                'The new address must be a valid one, in lower case, up to 255 characters, and not used by anybody else on the instance. It is not confirmed yet: email_verified turns false and a message asking to confirm it is sent to the new address.',
            ],
            'rateLimit' => 'Five requests per minute, per user, shared with the password check of the web application.',
            'bodyParams' => [
                [
                    'name' => 'email',
                    'type' => 'string',
                    'required' => true,
                    'description' => 'The new address, in lower case. Maximum 255 characters.',
                    'example' => 'prison.mike@dundermifflin.com',
                ],
                $passwordParam,
            ],
            'returns' => 'The updated user object, with email_verified false until the new address is confirmed.',
            'response' => ['data' => array_replace_recursive($user, ['attributes' => ['email' => 'prison.mike@dundermifflin.com', 'email_verified' => false]])],
        ],
        [
            'id' => 'me-photo-show',
            'title' => 'Get your photo',
            'label' => 'Get your photo',
            'method' => 'GET',
            'path' => '/me/photo/{size}',
            'examplePath' => '/me/photo/96',
            'description' => 'Return the photo of the user the token belongs to, byte for byte.',
            'body' => [
                'This endpoint does not answer in JSON. The body is the picture, square, as a WebP image. links.photo of the user gives the address of the small one.',
                'The address belongs to the person rather than to one photo, so a replaced photo comes back under the same address. The answer may be kept in a private cache for an hour, which is how long a replaced photo can take to show.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => [
                ['name' => 'size', 'type' => 'integer', 'required' => true, 'description' => 'The width of the picture in pixels: 96, or 192 for a screen that draws two pixels for one.'],
            ],
            'returns' => 'The picture. Any other size, a person with no photo, or a photo no longer stored answers 404.',
            'responseMediaType' => 'image/webp',
            'responseIsFile' => true,
        ],
        [
            'id' => 'me-photo-update',
            'flag' => ['file-upload'],
            'returnFields' => $userFields,
            'title' => 'Replace your photo',
            'label' => 'Replace your photo',
            'method' => 'POST',
            'path' => '/me/photo',
            'description' => 'Upload the photo of the user the token belongs to, in place of their initials or of the photo they had.',
            'body' => [
                'Files need file upload to be available to your account. Until it is, this endpoint answers 404, and uploads_available on the user says so beforehand.',
                'Send the file as multipart form data, in a field called photo. This is a POST rather than a PUT because PHP reads an uploaded file on a POST and on nothing else.',
                'The picture is cropped square and kept at 96 and 192 pixels. The previous photo is deleted.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'bodyParams' => [
                ['name' => 'photo', 'type' => 'file', 'required' => true, 'description' => 'A jpeg, png or webp image, at most 5 MB and 8192 pixels on each side. The type is checked on what the file actually is rather than on what its name claims.'],
            ],
            'returns' => 'The updated user object, with has_photo true. A picture with too many pixels to be processed answers 422 under photo, and the person keeps the photo they had.',
            'response' => ['data' => $user],
        ],
        [
            'id' => 'me-photo-destroy',
            'returnFields' => $userFields,
            'title' => 'Remove your photo',
            'label' => 'Remove your photo',
            'method' => 'DELETE',
            'path' => '/me/photo',
            'description' => 'Remove the photo of the user the token belongs to, so their initials are shown again.',
            'body' => [
                'It works whether file upload is available or not. A person who has no photo gets exactly the same answer, so calling this twice does not report a second removal.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'returns' => 'The updated user object, with has_photo false and links.photo null.',
            'response' => ['data' => $freshUser],
        ],
    ],
];
