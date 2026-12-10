<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Vaults;

use App\Enums\DateFormatEnum;
use App\Enums\KeepInTouchStatusEnum;
use App\Helpers\AvailableLocales;
use App\Helpers\KeepInTouchSchedule;
use App\Models\Contact;
use App\Models\User;
use Carbon\CarbonImmutable;

/**
 * One contact the user keeps in touch with, in the words the contact page and the Keep in touch
 * view of the dashboard share: the rhythm, Last in touch, the next suggested moment and where
 * things stand. The wording stays calm on purpose: no score, no streak, and nothing drawn as an alarm.
 */
class KeepInTouchRow
{
    public function __construct(
        private readonly KeepInTouchSchedule $schedule,
        private readonly User $user,
    ) {}

    public function schedule(): KeepInTouchSchedule
    {
        return $this->schedule;
    }

    public function contact(): Contact
    {
        return $this->schedule->rhythm()->contact;
    }

    public function name(): string
    {
        return $this->contact()->name;
    }

    public function url(): string
    {
        return route('contacts.show', ['vault' => $this->contact()->vault, 'contact' => $this->contact()]);
    }

    public function avatarUrl(): ?string
    {
        $contact = $this->contact();

        if ($contact->avatar === null) {
            return null;
        }

        return route('files.variants.show', ['vault' => $contact->vault, 'file' => $contact->avatar, 'size' => Contact::AVATAR_THUMBNAIL_PIXELS]);
    }

    public function status(): KeepInTouchStatusEnum
    {
        return $this->schedule->status();
    }

    public function frequency(): string
    {
        $rhythm = $this->schedule->rhythm();

        return $rhythm->frequency->wording($rhythm->interval_count);
    }

    public function headline(): string
    {
        return match ($this->status()) {
            KeepInTouchStatusEnum::Overdue => __('It’s been a while'),
            KeepInTouchStatusEnum::DueToday => __('Time to reconnect'),
            default => __('Keep in touch'),
        };
    }

    /**
     * The short word for where things stand, as the badge of a row shows it.
     */
    public function statusLabel(): string
    {
        return match ($this->status()) {
            KeepInTouchStatusEnum::Overdue => __('It’s been a while'),
            KeepInTouchStatusEnum::DueToday => __('Time to reconnect'),
            KeepInTouchStatusEnum::Snoozed => __('Snoozed'),
            default => __('Upcoming'),
        };
    }

    /**
     * The tone of that badge. Overdue is a gentle warning and never an error: the point is a nudge.
     */
    public function tone(): string
    {
        return match ($this->status()) {
            KeepInTouchStatusEnum::Overdue => 'warning',
            KeepInTouchStatusEnum::DueToday => 'info',
            default => 'neutral',
        };
    }

    /**
     * Where things stand, in one line under the rhythm: how long until, how long past, or how long
     * the suggestion stays hidden.
     */
    public function standing(): string
    {
        return match ($this->status()) {
            KeepInTouchStatusEnum::Overdue => __(':span past', ['span' => self::span($this->schedule->overdueDays())]),
            KeepInTouchStatusEnum::DueToday => __('Today'),
            KeepInTouchStatusEnum::Snoozed => __('Snoozed until :date', ['date' => $this->day($this->schedule->effectiveOn())]),
            default => __('Next in :span', ['span' => self::span($this->schedule->daysUntil())]),
        };
    }

    public function lastInTouchOn(): ?string
    {
        $day = $this->schedule->lastInTouchOn();

        return $day === null ? null : $this->day($day);
    }

    /**
     * How long ago Last in touch was, or that there is none yet.
     */
    public function sinceLastInTouch(): string
    {
        $day = $this->schedule->lastInTouchOn();

        if ($day === null) {
            return __('Not yet');
        }

        $days = (int) $day->diffInDays($this->schedule->today());

        if ($days === 0) {
            return __('Today');
        }

        return __(':span ago', ['span' => self::span($days)]);
    }

    public function nextOn(): string
    {
        return $this->day($this->schedule->nextOn());
    }

    public function snoozedUntil(): ?string
    {
        $day = $this->schedule->snoozedUntil();

        return $day === null ? null : $this->day($day);
    }

    /**
     * The days the Snooze menu offers, each named with the date it gives.
     *
     * @return list<array{label: string, until: string, date: string}>
     */
    public function snoozeChoices(): array
    {
        $today = $this->schedule->today();

        return array_map(fn (array $choice): array => [
            'label' => $choice[0],
            'until' => $choice[1]->toDateString(),
            'date' => $this->day($choice[1]),
        ], [
            [__('Until tomorrow'), $today->addDay()],
            [__('For one week'), $today->addWeek()],
            [__('For one month'), $today->addMonthNoOverflow()],
        ]);
    }

    /**
     * Where the moments of the rhythm sit on the line the contact page draws, as percentages of it:
     * Last in touch (or the day the rhythm started) at the start, and the latest of the suggested
     * moment, today and the end of a snooze at the end.
     *
     * @return array{start: string, today: int, next: int, snooze: int|null}
     */
    public function track(): array
    {
        $start = $this->schedule->lastInTouchOn()
            ?? CarbonImmutable::parse($this->schedule->rhythm()->started_on->toDateString(), 'UTC');
        $today = $this->schedule->today();
        $next = $this->schedule->nextOn();
        $snooze = $this->schedule->snoozedUntil();
        $end = max($next, $today, $snooze ?? $today);
        $length = max(1, (int) $start->diffInDays($end));

        $at = fn (CarbonImmutable $day): int => (int) round(100 * max(0, (int) $start->diffInDays($day, false)) / $length);

        return [
            'start' => $this->schedule->lastInTouchOn() === null
                ? __('Started · :date', ['date' => $this->day($start)])
                : __('Last in touch · :date', ['date' => $this->day($start)]),
            'today' => $at($today),
            'next' => $at($next),
            'snooze' => $snooze === null ? null : $at($snooze),
        ];
    }

    /**
     * A length of time in the largest unit that reads naturally: days under two weeks, weeks under
     * two months, months beyond.
     */
    public static function span(int $days): string
    {
        if ($days < 14) {
            return trans_choice(':count day|:count days', $days);
        }

        if ($days < 61) {
            return trans_choice(':count week|:count weeks', intdiv($days, 7));
        }

        if ($days < 730) {
            return trans_choice(':count month|:count months', intdiv($days, 30));
        }

        return trans_choice(':count year|:count years', intdiv($days, 365));
    }

    public function day(CarbonImmutable $day): string
    {
        $format = $this->user->date_format->value
            ?? (string) AvailableLocales::details(app()->getLocale())['date_format'];

        if ($day->year === $this->schedule->today()->year) {
            $format = mb_trim((string) preg_replace('#[/.\-\s]*Y[/.\-\s]*#', ' ', $format));
        }

        return DateFormatEnum::write($day->locale(app()->getLocale()), $format);
    }
}
