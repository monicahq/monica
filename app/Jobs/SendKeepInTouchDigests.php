<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Jobs;

use App\Actions\SendKeepInTouchDigest;
use App\Enums\KeepInTouchDigestEnum;
use App\Models\NotificationPreference;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Send each account that asked for it the Keep in touch email, at the hour its other summaries arrive:
 * every day, or on Mondays only. It runs every hour and decides per account, because that hour is
 * local to them. A time already passed today keeps being due until the email went out, so a run that
 * failed is made up by the next one, never by a second email.
 */
class SendKeepInTouchDigests implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    /** How long the lock may outlive a worker that died holding it. */
    public int $uniqueFor = 3600;

    public function handle(): void
    {
        $sent = 0;

        NotificationPreference::query()
            ->where('keep_in_touch_digest', '!=', KeepInTouchDigestEnum::Off->value)
            ->with('account.user')
            ->chunkById(200, function ($preferences) use (&$sent): void {
                foreach ($preferences as $preference) {
                    $slot = $this->slot($preference);

                    if ($slot === null) {
                        continue;
                    }

                    try {
                        $sent += new SendKeepInTouchDigest(account: $preference->account, since: $slot)->execute() > 0 ? 1 : 0;
                    } catch (Throwable $e) {
                        report($e);
                    }
                }
            });

        Log::info('Sent the Keep in touch emails.', ['emails' => $sent]);
    }

    private function slot(NotificationPreference $preference): ?CarbonImmutable
    {
        $time = $preference->digest_time ?? NotificationPreference::DEFAULT_DIGEST_TIME;
        [$hour, $minute] = array_map(intval(...), explode(':', mb_substr($time, 0, 5)));

        $local = CarbonImmutable::now($preference->timezone);
        $slot = $local->setTime($hour, $minute);

        if ($slot->greaterThan($local)) {
            $slot = $slot->subDay();
        }

        if (! $slot->isSameDay($local) && $slot->lessThan($local->subHour())) {
            return null;
        }

        if ($preference->keep_in_touch_digest === KeepInTouchDigestEnum::Weekly && ! $slot->isMonday()) {
            return null;
        }

        return $slot->utc();
    }
}
