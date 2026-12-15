<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Jobs;

use App\Actions\CreateDefaultPossessionConditions;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Give an account the possession conditions it starts with. It runs in the chain with the rest of
 * the seeding of a new account, so every default the account receives is written in one place.
 */
class SeedPossessionConditions implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public User $user,
    ) {}

    public function handle(): void
    {
        new CreateDefaultPossessionConditions(user: $this->user)->execute();
    }
}
