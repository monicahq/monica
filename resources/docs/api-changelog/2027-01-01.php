<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'date' => '2027-01-01',
    'entries' => [
        [
            'id' => 'getting-started-guide',
            'kind' => 'Added',
            'group' => 'Your profile',
            'title' => 'Read and change the getting started guide',
            'summary' => 'The user object says whether the getting started guide is shown, whether it is minimised, and when each of its eight steps was completed. A new endpoint, PUT /me/getting-started, shows, hides, minimises or unfolds it.',
            'why' => 'An application of your own can offer the same guide, without asking for what the person has already done.',
            'changes' => [
                ['field' => 'shows_getting_started_guide', 'change' => 'Added', 'endpoints' => ['GET /me', 'PUT /me', 'PUT /me/preferences', 'PUT /me/timezone', 'PUT /me/vault-list', 'PUT /me/getting-started', 'PUT /me/contact-list-view', 'PUT /me/dashboard-sections', 'PUT /me/welcome', 'PUT /me/full-access-offer']],
                ['field' => 'is_getting_started_guide_minimized', 'change' => 'Added', 'endpoints' => ['GET /me', 'PUT /me', 'PUT /me/preferences', 'PUT /me/timezone', 'PUT /me/vault-list', 'PUT /me/getting-started', 'PUT /me/contact-list-view', 'PUT /me/dashboard-sections', 'PUT /me/welcome', 'PUT /me/full-access-offer']],
                ['field' => 'getting_started_steps', 'change' => 'Added', 'endpoints' => ['GET /me', 'PUT /me', 'PUT /me/preferences', 'PUT /me/timezone', 'PUT /me/vault-list', 'PUT /me/getting-started', 'PUT /me/contact-list-view', 'PUT /me/dashboard-sections', 'PUT /me/welcome', 'PUT /me/full-access-offer']],
            ],
        ],
        [
            'id' => 'vault-list-off-for-new-accounts',
            'kind' => 'Changed',
            'group' => 'Your profile',
            'title' => 'The list of vaults is off for a new account',
            'summary' => 'shows_vault_list is now false for an account created from today, including through the registration endpoint. Accounts that already exist keep their value.',
            'why' => 'A new account has one vault, so the list held a single card to click.',
            'breaking' => true,
            'impact' => 'Deleting the default vault of a new account answers 422 until PUT /me/vault-list sets shows_vault_list to true.',
            'changes' => [
                ['field' => 'shows_vault_list', 'change' => 'Changed', 'endpoints' => ['GET /me']],
            ],
        ],
    ],
];
