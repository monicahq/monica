<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\NotificationPreference;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Change the time zone a user reads dates in. The account's notification time zone, which the daily
 * summary, the Keep in touch email and quiet hours are read in, follows it unless it was set apart.
 */
class UpdateTimezone
{
    public function __construct(
        private readonly User $user,
        private readonly string $timezone,
    ) {}

    public function execute(): User
    {
        $this->update();
        $this->log();

        return $this->user;
    }

    private function update(): void
    {
        DB::transaction(function (): void {
            NotificationPreference::query()
                ->where('account_id', $this->user->account_id)
                ->where('timezone', $this->user->timezone)
                ->update(['timezone' => $this->timezone]);

            $this->user->timezone = $this->timezone;
            $this->user->save();
        });
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::UserTimezoneUpdate,
            parameters: ['name' => $this->timezone],
        );
    }
}
