<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Jobs;

use App\Actions\CreateDefaultPossessionTypes;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Give an account the possession types it starts with. It waits on the queue because twenty five
 * types and their fields are a few hundred rows nobody is looking at while the sign-up page is still
 * open.
 */
class SeedPossessionTypes implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public User $user,
    ) {}

    public function handle(): void
    {
        new CreateDefaultPossessionTypes(user: $this->user)->execute();
    }
}
