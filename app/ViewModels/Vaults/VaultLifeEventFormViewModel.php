<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Vaults;

use App\Models\Contact;
use App\Models\User;
use App\Models\Vault;

/**
 * The screen that writes down a life event from the vault dashboard, on a page
 * of its own so it can be reached from anywhere on the dashboard. The life
 * event is recorded for the signed in person unless somebody else is chosen.
 */
class VaultLifeEventFormViewModel
{
    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
    ) {}

    public function user(): User
    {
        return $this->user;
    }

    public function vault(): Vault
    {
        return $this->vault;
    }

    public function title(): string
    {
        return __('Add a life event');
    }

    public function dashboardUrl(): string
    {
        return route('vaults.show', $this->vault);
    }

    /** A vault without its Me contact offers no form. */
    public function lifeEventForm(): ?LifeEventFormBlock
    {
        return once(function (): ?LifeEventFormBlock {
            $me = $this->vault
                ->contacts()
                ->where('is_me', true)
                ->first();

            if (! $me instanceof Contact) {
                return null;
            }

            return new LifeEventFormBlock(
                user: $this->user,
                vault: $this->vault,
                contact: $me,
                isAskedFor: true,
                choosesSubject: true,
            );
        });
    }
}
