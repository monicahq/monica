<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Jobs;

use App\Models\User;
use App\Notifications\UserIpChanged;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;

/**
 * Compare where the user just signed in from with where they signed in last time, and warn them
 * when it moved. The very first sign-in has nothing to compare against, so it records the address
 * and says nothing. The address is recorded only once the warning is on its way, so a run that
 * failed to send it warns on its next attempt.
 */
class CheckLastLogin implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public User $user,
        public string $ip,
    ) {}

    public function handle(): void
    {
        $previous = $this->user->last_login_ip;

        DB::transaction(function () use ($previous): void {
            $this->user->last_login_ip = $this->ip;
            $this->user->save();

            if ($previous === null || $previous === $this->ip) {
                return;
            }

            $this->user->notify(new UserIpChanged(
                email: $this->user->email,
                ip: $this->ip,
            ));
        });
    }
}
