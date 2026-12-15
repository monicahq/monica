<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    /*
     * Middleware run on every route Passport declares, before each route's own. They bind the
     * scopes to the clients allowed to ask for them, keep one session per phone signed in from
     * the mobile apps, and limit how often one address may knock.
     */
    'middleware' => [
        'throttle:oauth',
        'oauth.scopes',
        'oauth.connections',
    ],
];
