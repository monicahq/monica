<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

$userEndpoints = [
    'GET /me',
    'PUT /me',
    'PUT /me/email',
    'PUT /me/timezone',
    'PUT /me/vault-list',
    'PUT /me/contact-list-view',
    'PUT /me/welcome',
    'PUT /me/full-access-offer',
    'POST /me/photo',
    'DELETE /me/photo',
];

return [
    'date' => '2026-12-08',
    'entries' => [
        [
            'id' => 'profile-photo-email-and-account-deletion',
            'kind' => 'Added',
            'group' => 'Your profile',
            'title' => 'Manage your photo, your email address and your account',
            'summary' => 'Five endpoints read, replace and remove the photo of the person the token acts as, change the address they sign in with, and delete their account. Changing the address and deleting the account take the current password in the body and allow five requests per minute. The user object gains has_photo, has_password, uploads_available, has_subscription and links.photo, so an application knows beforehand which of these it can offer.',
            'why' => 'The profile screen of the web application could do all of this, but an application using the API could only change the name.',
            'breaking' => false,
            'changes' => [
                ['field' => 'has_photo', 'change' => 'Added', 'endpoints' => $userEndpoints],
                ['field' => 'has_password', 'change' => 'Added', 'endpoints' => $userEndpoints],
                ['field' => 'uploads_available', 'change' => 'Added', 'endpoints' => $userEndpoints],
                ['field' => 'has_subscription', 'change' => 'Added', 'endpoints' => $userEndpoints],
                ['field' => 'links.photo', 'change' => 'Added', 'endpoints' => $userEndpoints],
                ['field' => 'photo', 'change' => 'Added', 'endpoints' => [
                    'GET /me/photo/{size}',
                    'POST /me/photo',
                    'DELETE /me/photo',
                ]],
                ['field' => 'email', 'change' => 'Added', 'endpoints' => ['PUT /me/email']],
                ['field' => 'password', 'change' => 'Added', 'endpoints' => ['PUT /me/email', 'DELETE /me']],
            ],
        ],
    ],
];
