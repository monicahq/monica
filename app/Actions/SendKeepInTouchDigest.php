<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\EmailType;
use App\Enums\KeepInTouchDigestEnum;
use App\Enums\KeepInTouchViewEnum;
use App\Helpers\KeepInTouchList;
use App\Helpers\KeepInTouchSchedule;
use App\Models\Account;
use App\Models\EmailSent;
use App\Models\NotificationPreference;
use App\Notifications\KeepInTouchDigest;
use App\ViewModels\Vaults\KeepInTouchRow;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Traits\Localizable;

/**
 * Email the person of an account the people it may be time to reconnect with, grouped by vault, once
 * per period. Nothing is sent when nobody needs attention, or when the email already went out since
 * the chosen time. The list is worked out when it is sent, from Last in touch as it stands then.
 */
class SendKeepInTouchDigest
{
    use Localizable;

    public function __construct(
        private readonly Account $account,
        private readonly CarbonInterface $since,
    ) {}

    public function execute(): int
    {
        $user = $this->account->user;

        if ($user === null) {
            return 0;
        }

        $frequency = NotificationPreference::query()
            ->where('account_id', $this->account->id)
            ->first()
            ?->keep_in_touch_digest;

        if ($frequency === null || $frequency === KeepInTouchDigestEnum::Off) {
            return 0;
        }

        if ($this->alreadySent()) {
            return 0;
        }

        $needing = KeepInTouchList::view(new KeepInTouchList($user)->schedules(), KeepInTouchViewEnum::NeedsAttention);

        if ($needing->isEmpty()) {
            return 0;
        }

        $vaults = $this->withLocale($user->preferredLocale(), fn (): array => $needing
            ->groupBy(fn (KeepInTouchSchedule $schedule): int => $schedule->rhythm()->contact->vault_id)
            ->map(function (Collection $schedules) use ($user): array {
                $vault = $schedules->first()->rhythm()->contact->vault;

                return [
                    'name' => $vault->name,
                    'url' => route(KeepInTouchViewEnum::NeedsAttention->routeName(), $vault),
                    'people' => $schedules->map(function (KeepInTouchSchedule $schedule) use ($user): array {
                        $row = new KeepInTouchRow(schedule: $schedule, user: $user);

                        return [
                            'name' => $row->name(),
                            'url' => $row->url(),
                            'lastInTouch' => $row->lastInTouchOn() === null
                                ? __('Not in touch yet')
                                : __('Last in touch :date · :since', ['date' => $row->lastInTouchOn(), 'since' => $row->sinceLastInTouch()]),
                        ];
                    })->values()->all(),
                ];
            })
            ->sortBy('name')
            ->values()
            ->all());

        $user->notifyNow(new KeepInTouchDigest(
            frequency: $frequency,
            count: $needing->count(),
            vaults: $vaults,
        ));

        return $needing->count();
    }

    private function alreadySent(): bool
    {
        return EmailSent::query()
            ->where('account_id', $this->account->id)
            ->where('email_type', EmailType::KeepInTouchDigest->value)
            ->where('sent_at', '>=', $this->since)
            ->exists();
    }
}
