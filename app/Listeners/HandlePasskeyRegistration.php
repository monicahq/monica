<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Listeners;

use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Passkey;
use App\Models\User;
use App\Notifications\PasskeyAdded;
use Laravel\Passkeys\Events\PasskeyRegistered;

class HandlePasskeyRegistration
{
    public function handle(PasskeyRegistered $event): void
    {
        $passkey = $event->passkey;
        $user = $event->user;

        if (! $passkey instanceof Passkey || ! $user instanceof User) {
            return;
        }

        LogUserAction::dispatch(
            account: $user->account,
            user: $user,
            action: UserActionEnum::PasskeyAdded,
            parameters: ['name' => $passkey->displayName()],
            loggable: $passkey,
        );

        $user->notify(new PasskeyAdded(name: $passkey->displayName()));
    }
}
