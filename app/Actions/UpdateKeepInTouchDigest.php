<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\KeepInTouchDigestEnum;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\NotificationPreference;
use App\Models\User;

/**
 * Choose how often the account receives the Keep in touch email: never, every day or every Monday.
 * The rest of the notification preferences stay as they are.
 */
class UpdateKeepInTouchDigest
{
    private NotificationPreference $preference;

    public function __construct(
        private readonly User $user,
        private readonly KeepInTouchDigestEnum $digest,
    ) {}

    public function execute(): NotificationPreference
    {
        $this->update();
        $this->log();

        return $this->preference;
    }

    private function update(): void
    {
        $this->preference = new CreateNotificationPreference(account: $this->user->account)->execute();

        $this->preference->keep_in_touch_digest = $this->digest;
        $this->preference->save();
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::KeepInTouchDigestUpdate,
            parameters: ['frequency' => __($this->digest->label())],
        );
    }
}
