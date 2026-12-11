<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\KeepInTouchStatusEnum;
use App\Enums\RhythmUnitEnum;
use App\Models\ContactRhythm;
use App\Models\User;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

/**
 * When the user should reconnect with one contact, worked out from the contact's Last in touch and
 * the rhythm they chose. Every screen, the API, the tools and the email ask this class, so a contact
 * never reads one way on one surface and another way on the next.
 *
 * Everything is a day, with no time: Last in touch is the day of a life event, and today is the
 * user's today in their own zone.
 */
class KeepInTouchSchedule
{
    private readonly ?CarbonImmutable $lastInTouchDay;

    private readonly CarbonImmutable $todayDay;

    public function __construct(
        private readonly ContactRhythm $rhythm,
        ?CarbonInterface $lastInTouchOn,
        CarbonInterface $today,
    ) {
        $this->lastInTouchDay = $lastInTouchOn === null ? null : self::day($lastInTouchOn);
        $this->todayDay = self::day($today);
    }

    public static function for(ContactRhythm $rhythm, User $user): self
    {
        return new self(
            rhythm: $rhythm,
            lastInTouchOn: $rhythm->contact->last_interaction_at,
            today: CarbonImmutable::now($user->timezone),
        );
    }

    public function rhythm(): ContactRhythm
    {
        return $this->rhythm;
    }

    public function today(): CarbonImmutable
    {
        return $this->todayDay;
    }

    public function lastInTouchOn(): ?CarbonImmutable
    {
        return $this->lastInTouchDay;
    }

    public function nextOn(): CarbonImmutable
    {
        $from = $this->lastInTouchDay ?? self::day($this->rhythm->started_on);
        $count = $this->rhythm->interval_count;

        return match ($this->rhythm->interval_unit) {
            RhythmUnitEnum::Day => $from->addDays($count),
            RhythmUnitEnum::Week => $from->addWeeks($count),
            RhythmUnitEnum::Month => $from->addMonthsNoOverflow($count),
            RhythmUnitEnum::Year => $from->addYearsNoOverflow($count),
        };
    }

    /**
     * The day a snooze ends, while it still hides something: a snooze that has ended, or that ends
     * before the contact would come up anyway, changes nothing and is not reported.
     */
    public function snoozedUntil(): ?CarbonImmutable
    {
        if ($this->rhythm->snoozed_until === null) {
            return null;
        }

        $until = self::day($this->rhythm->snoozed_until);

        if ($until->lessThanOrEqualTo($this->todayDay) || $until->lessThanOrEqualTo($this->nextOn())) {
            return null;
        }

        return $until;
    }

    public function effectiveOn(): CarbonImmutable
    {
        return $this->snoozedUntil() ?? $this->nextOn();
    }

    public function status(): KeepInTouchStatusEnum
    {
        if ($this->snoozedUntil() !== null) {
            return KeepInTouchStatusEnum::Snoozed;
        }

        $next = $this->nextOn();

        if ($next->greaterThan($this->todayDay)) {
            return KeepInTouchStatusEnum::Upcoming;
        }

        if ($next->equalTo($this->todayDay)) {
            return KeepInTouchStatusEnum::DueToday;
        }

        return KeepInTouchStatusEnum::Overdue;
    }

    public function overdueDays(): int
    {
        if ($this->status() !== KeepInTouchStatusEnum::Overdue) {
            return 0;
        }

        return (int) $this->nextOn()->diffInDays($this->todayDay);
    }

    public function daysUntil(): int
    {
        return max(0, (int) $this->todayDay->diffInDays($this->effectiveOn()));
    }

    private static function day(CarbonInterface $moment): CarbonImmutable
    {
        return CarbonImmutable::parse($moment->toDateString(), 'UTC');
    }
}
