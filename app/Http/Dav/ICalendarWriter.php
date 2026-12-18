<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Dav;

use App\Enums\CalendarSystemEnum;
use App\Models\Contact;
use App\Models\FieldValue;
use App\Models\ReminderOccurrence;
use Carbon\CarbonImmutable;
use Sabre\VObject\Component;
use Sabre\VObject\Component\VCalendar;

class ICalendarWriter
{
    public const int YEARS_AHEAD = 4;

    /**
     * The events a recurring date is shown as, keyed by their UID. A Gregorian date is one event
     * repeating every year; a date in another calendar falls on a different day each year, which no
     * device repeats on its own, so it is one event per year, from last year to four years ahead.
     *
     * @return array<string, CarbonImmutable>
     */
    public function datesOf(Contact $contact, FieldValue $value): array
    {
        if ($value->calendar_system->isGregorian()) {
            return [$this->dateUid($contact, $value) => $this->dateOf($value)];
        }

        $days = $value->calendarDate()?->occurrencesBetween($this->windowStart(), $this->windowEnd()) ?? [];
        $dates = [];

        foreach ($days as $day) {
            $dates[$this->occurrenceUid($contact, $value, $day)] = $day;
        }

        return $dates;
    }

    public function recurringDate(Contact $contact, FieldValue $value, string $uid, CarbonImmutable $day): string
    {
        $calendar = new VCalendar;
        $event = $this->componentOf($calendar, 'VEVENT', [
            'UID' => $uid,
            'SUMMARY' => __(':name · :label', ['name' => $contact->name, 'label' => $value->field->label]),
            'TRANSP' => 'TRANSPARENT',
        ]);

        if ($value->calendar_system->isGregorian()) {
            $event->add('RRULE', $this->fallsOnTheLeapDay($value) ? 'FREQ=YEARLY;BYMONTH=2;BYMONTHDAY=-1' : 'FREQ=YEARLY');
        }

        if (! $value->calendar_system->isGregorian()) {
            $event->add('DESCRIPTION', __(':date (:calendar)', [
                'date' => (string) $value->calendarDate()?->format(),
                'calendar' => __($value->calendar_system->label()),
            ]));
        }

        $event->add('DTSTART', $day->toDateTime(), ['VALUE' => 'DATE']);
        $event->add('DTEND', $day->addDay()->toDateTime(), ['VALUE' => 'DATE']);

        return $calendar->serialize();
    }

    public function reminder(ReminderOccurrence $occurrence): string
    {
        $calendar = new VCalendar;
        $task = $this->componentOf($calendar, 'VTODO', [
            'UID' => $occurrence->uuid,
            'SUMMARY' => $this->summaryOf($occurrence),
            'DESCRIPTION' => $this->aboutWhom($occurrence) ?? '',
        ]);

        $task->add('DUE', $occurrence->scheduled_for->utc()->toDateTime());

        return $calendar->serialize();
    }

    /** @param  array<string, string>  $properties */
    private function componentOf(VCalendar $calendar, string $name, array $properties): Component
    {
        $component = $calendar->add($name, $properties);

        if (! $component instanceof Component) {
            throw new \UnexpectedValueException('A calendar component was expected.');
        }

        return $component;
    }

    /**
     * The UID of one year's event, named after the year of the date's own calendar rather than its
     * day, so a corrected day keeps the event. Each year of that calendar holds the date once, even
     * when an Islamic date falls twice in one Gregorian year.
     */
    public function occurrenceUid(Contact $contact, FieldValue $value, CarbonImmutable $day): string
    {
        $year = $value->calendar_system->system()->fromGregorian($day)?->year;

        return "{$this->dateUid($contact, $value)}-{$value->calendar_system->value}-{$year}";
    }

    /**
     * Every UID the value could be shown under in the window, whatever its calendar and its day,
     * so the events of a value moved to another calendar can be reported gone without remembering
     * which calendar it was in.
     *
     * @return list<string>
     */
    public function uidsInTheWindow(Contact $contact, FieldValue $value): array
    {
        $uids = [$this->dateUid($contact, $value)];

        foreach (CalendarSystemEnum::cases() as $calendar) {
            if ($calendar->isGregorian()) {
                continue;
            }

            $system = $calendar->system();
            [$start, $end] = $system->supportedRange();
            $first = $system->fromGregorian($this->windowStart()->max($start))?->year;
            $last = $system->fromGregorian($this->windowEnd()->min($end))?->year;

            if ($first === null || $last === null) {
                continue;
            }

            foreach (range($first, $last) as $year) {
                $uids[] = "{$this->dateUid($contact, $value)}-{$calendar->value}-{$year}";
            }
        }

        return $uids;
    }

    private function windowStart(): CarbonImmutable
    {
        return CarbonImmutable::today()->subYear()->startOfYear();
    }

    private function windowEnd(): CarbonImmutable
    {
        return CarbonImmutable::today()->addYears(self::YEARS_AHEAD)->endOfYear()->startOfDay();
    }

    public function dateUid(Contact $contact, FieldValue $value): string
    {
        return $contact->uuid.'-'.$value->id;
    }

    /**
     * The first day of a Gregorian date. Without a year it starts this year, and a 29 February
     * starts on the last day of this February, since the event then comes round on that last day.
     */
    private function dateOf(FieldValue $value): CarbonImmutable
    {
        $date = CarbonImmutable::parse($value->value_date ?? CarbonImmutable::now());

        if (! $value->year_is_unknown) {
            return $date;
        }

        $thisYear = CarbonImmutable::now()->year;

        if ($this->fallsOnTheLeapDay($value)) {
            return CarbonImmutable::create($thisYear, 2, 1)->endOfMonth()->startOfDay();
        }

        return $date->setYear($thisYear);
    }

    private function fallsOnTheLeapDay(FieldValue $value): bool
    {
        return $value->value_date !== null && $value->value_date->format('m-d') === '02-29';
    }

    private function summaryOf(ReminderOccurrence $occurrence): string
    {
        $name = $occurrence->reminder?->name;

        if ($name !== null && mb_trim($name) !== '') {
            return $name;
        }

        return $this->aboutWhom($occurrence) ?? __('A reminder');
    }

    private function aboutWhom(ReminderOccurrence $occurrence): ?string
    {
        $reminder = $occurrence->reminder;

        return $reminder === null ? null : $reminder->remindable->name;
    }
}
