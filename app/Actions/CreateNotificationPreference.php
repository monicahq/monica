<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\NotificationChannelEnum;
use App\Enums\NotificationDeliveryModeEnum;
use App\Models\Account;
use App\Models\NotificationChannel;
use App\Models\NotificationPreference;
use Illuminate\Support\Facades\DB;

/**
 * Give an account the row that says how it wants to be told things, and one row
 * per channel it could be told them on. Both are written together or not at all, so a run that
 * failed halfway starts over on its next attempt.
 */
class CreateNotificationPreference
{
    public function __construct(
        private readonly Account $account,
    ) {}

    public function execute(): NotificationPreference
    {
        $existing = NotificationPreference::query()->where('account_id', $this->account->id)->first();

        if ($existing instanceof NotificationPreference) {
            return $existing;
        }

        return DB::transaction(function (): NotificationPreference {
            $preference = NotificationPreference::query()->create([
                'account_id' => $this->account->id,
                'quiet_hours_are_enabled' => false,
                'quiet_hours_start' => null,
                'quiet_hours_end' => null,
                'delivery_mode' => NotificationDeliveryModeEnum::Immediate,
                'digest_time' => null,
                'digest_weekdays' => null,
                'timezone' => $this->zone(),
                'type_overrides' => null,
            ]);

            $this->channels();

            return $preference;
        });
    }

    private function channels(): void
    {
        $existing = NotificationChannel::query()
            ->where('account_id', $this->account->id)
            ->pluck('channel')
            ->map(fn (NotificationChannelEnum $channel): string => $channel->value)
            ->all();

        $now = now();

        $missing = array_filter(
            NotificationChannelEnum::cases(),
            fn (NotificationChannelEnum $channel): bool => ! in_array($channel->value, $existing, true),
        );

        NotificationChannel::query()->insert(array_map(fn (NotificationChannelEnum $channel): array => [
            'account_id' => $this->account->id,
            'channel' => $channel->value,
            'is_enabled' => ! $channel->needsDestination(),
            'created_at' => $now,
            'updated_at' => $now,
        ], array_values($missing)));
    }

    private function zone(): string
    {
        $zone = $this->account->user?->timezone;

        return is_string($zone) && $zone !== '' ? $zone : 'UTC';
    }
}
