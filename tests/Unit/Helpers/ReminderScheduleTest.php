<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Enums\CalendarSystemEnum;
use App\Enums\ReminderCadenceEnum;
use App\Helpers\CalendarDate;
use App\Helpers\ReminderSchedule;
use App\Models\Contact;
use App\Models\FieldValue;
use App\Models\Reminder;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ReminderScheduleTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_finds_a_first_deadline_several_years_ahead(): void
    {
        $date = new CalendarDate(CalendarSystemEnum::Chinese, 2030, 1, 1);

        foreach ([ReminderCadenceEnum::Once, ReminderCadenceEnum::Yearly] as $cadence) {
            $rule = $this->ruleInCalendar($date, $cadence);

            $this->assertSame('2030-02-03', ReminderSchedule::nextDate($rule, CarbonImmutable::parse('2026-12-17'))?->toDateString());
        }
    }

    #[Test]
    public function it_finds_the_next_anniversary_of_a_yearly_rule(): void
    {
        $reminder = $this->ruleOn('1984-02-03', ReminderCadenceEnum::Yearly);

        $this->assertEquals('2027-02-03', $this->next($reminder, '2026-09-02'));
        $this->assertEquals('2026-02-03', $this->next($reminder, '2026-01-01'));
    }

    #[Test]
    public function it_keeps_the_day_a_yearly_rule_falls_on_when_it_is_the_day_itself(): void
    {
        $reminder = $this->ruleOn('1984-02-03', ReminderCadenceEnum::Yearly);

        $this->assertEquals('2026-02-03', $this->next($reminder, '2026-02-03'));
    }

    #[Test]
    public function it_counts_a_rhythm_from_the_year_the_date_names(): void
    {
        $reminder = $this->ruleOn('2020-06-15', ReminderCadenceEnum::Yearly, interval: 3);

        $this->assertEquals('2026-06-15', $this->next($reminder, '2026-01-01'));
        $this->assertEquals('2029-06-15', $this->next($reminder, '2026-07-01'));
    }

    #[Test]
    public function it_lands_on_a_real_day_when_a_yearly_rule_is_anchored_on_the_twenty_ninth_of_february(): void
    {
        $reminder = $this->ruleOn('2024-02-29', ReminderCadenceEnum::Yearly);

        $this->assertEquals('2027-02-28', $this->next($reminder, '2026-03-01'));
        $this->assertEquals('2028-02-29', $this->next($reminder, '2027-03-01'));
    }

    #[Test]
    public function it_lands_on_a_real_day_when_a_monthly_rule_is_anchored_on_the_thirty_first(): void
    {
        $reminder = $this->ruleOn('2026-01-31', ReminderCadenceEnum::Monthly);

        $this->assertEquals('2026-02-28', $this->next($reminder, '2026-02-01'));
        $this->assertEquals('2026-03-31', $this->next($reminder, '2026-03-01'));
    }

    #[Test]
    public function it_finds_the_next_week_of_a_weekly_rule(): void
    {
        $reminder = $this->ruleOn('2026-08-31', ReminderCadenceEnum::Weekly);

        $this->assertEquals('2026-09-07', $this->next($reminder, '2026-09-02'));
    }

    #[Test]
    public function it_spaces_a_weekly_rule_out_by_its_interval(): void
    {
        $reminder = $this->ruleOn('2026-08-31', ReminderCadenceEnum::Weekly, interval: 2);

        $this->assertEquals('2026-09-14', $this->next($reminder, '2026-09-02'));
    }

    #[Test]
    public function it_reads_a_date_whose_year_nobody_knows_as_the_day_and_the_month_alone(): void
    {
        $value = FieldValue::factory()->recurringDateWithoutAYear()->create();
        $reminder = Reminder::factory()->for($value, 'fieldValue')->create([
            'account_id' => $value->account_id,
            'vault_id' => $value->vault_id,
            'field_id' => $value->field_id,
            'remindable_id' => $value->valuable_id,
            'cadence' => ReminderCadenceEnum::Yearly,
        ]);

        $this->assertEquals('2027-03-15', $this->next($reminder, '2026-09-02'));
        $this->assertEquals('2026-03-15', $this->next($reminder, '2026-01-01'));
    }

    #[Test]
    public function it_keeps_the_twenty_ninth_of_february_in_a_leap_year_when_nobody_knows_the_year(): void
    {
        $value = FieldValue::factory()->recurringDateWithoutAYear()->create([
            'value_date' => FieldValue::PLACEHOLDER_YEAR.'-02-29',
        ]);
        $reminder = Reminder::factory()->for($value, 'fieldValue')->create([
            'account_id' => $value->account_id,
            'vault_id' => $value->vault_id,
            'field_id' => $value->field_id,
            'remindable_id' => $value->valuable_id,
            'cadence' => ReminderCadenceEnum::Yearly,
        ]);

        $this->assertEquals('2027-02-28', $this->next($reminder, '2026-03-01'));
        $this->assertEquals('2028-02-29', $this->next($reminder, '2027-03-01'));
        $this->assertEquals('2028-02-29', $this->next($reminder, '2028-01-01'));
        $this->assertEquals(['2028-02-29 08:00'], $this->between($reminder, '2027-03-01', '2028-12-31'));
    }

    #[Test]
    public function it_fires_once_on_the_twenty_ninth_of_february_or_the_twenty_eighth_when_nobody_knows_the_year(): void
    {
        $commonYear = $this->ruleWithoutAYear('02-29', ReminderCadenceEnum::Once, scheduleChangedAt: '2027-01-01');
        $leapYear = $this->ruleWithoutAYear('02-29', ReminderCadenceEnum::Once, scheduleChangedAt: '2028-01-01');

        $this->assertEquals('2027-02-28', $this->next($commonYear, '2027-01-01'));
        $this->assertEquals('2028-02-29', $this->next($leapYear, '2028-01-01'));
    }

    #[Test]
    public function it_fires_once_and_never_again_when_nobody_knows_the_year(): void
    {
        $reminder = $this->ruleWithoutAYear('12-20', ReminderCadenceEnum::Once, scheduleChangedAt: '2026-11-12');

        $this->assertSame(['2026-12-20 08:00'], $this->between($reminder, '2026-11-12', '2026-12-31'));
        $this->assertSame([], $this->between($reminder, '2027-01-01', '2027-12-31'));
    }

    #[Test]
    public function it_fires_once_next_year_when_the_day_has_gone_by_the_time_the_rule_is_set(): void
    {
        $reminder = $this->ruleWithoutAYear('12-20', ReminderCadenceEnum::Once, scheduleChangedAt: '2026-12-25');

        $this->assertEquals('2027-12-20', $this->next($reminder, '2026-12-25'));
        $this->assertEquals('2027-12-20', $this->next($reminder, '2027-06-01'));
    }

    #[Test]
    public function it_counts_a_date_without_a_year_from_the_last_change_of_the_schedule_rather_than_from_the_rule(): void
    {
        $reminder = $this->ruleWithoutAYear('03-15', ReminderCadenceEnum::Once, scheduleChangedAt: '2026-06-01');
        $reminder->forceFill(['created_at' => '2025-01-10 10:00:00'])->save();

        $this->assertEquals('2027-03-15', $this->next($reminder->refresh(), '2026-06-01'));
    }

    #[Test]
    public function it_keeps_a_yearly_rhythm_counted_from_the_last_change_of_the_schedule_when_nobody_knows_the_year(): void
    {
        $reminder = $this->ruleWithoutAYear('03-15', ReminderCadenceEnum::Yearly, scheduleChangedAt: '2026-01-01', interval: 2);

        $this->assertEquals('2026-03-15', $this->next($reminder, '2026-01-01'));
        $this->assertEquals('2028-03-15', $this->next($reminder, '2027-01-01'));
        $this->assertSame(['2028-03-15 08:00', '2030-03-15 08:00'], $this->between($reminder, '2027-01-01', '2030-12-31'));
    }

    #[Test]
    public function it_keeps_the_schedule_year_for_february_29_even_when_that_year_is_not_a_leap_year(): void
    {
        $odd = $this->ruleWithoutAYear('02-29', ReminderCadenceEnum::Yearly, scheduleChangedAt: '2027-01-01', interval: 2);
        $even = $this->ruleWithoutAYear('02-29', ReminderCadenceEnum::Yearly, scheduleChangedAt: '2026-01-01', interval: 2);

        $this->assertSame('2027-02-28', $this->next($odd, '2027-01-01'));
        $this->assertSame('2029-02-28', $this->next($odd, '2027-03-01'));
        $this->assertSame(['2027-02-28 08:00', '2029-02-28 08:00'], $this->between($odd, '2027-01-01', '2030-12-31'));
        $this->assertSame(['2026-02-28 08:00', '2028-02-29 08:00'], $this->between($even, '2026-01-01', '2028-12-31'));
    }

    #[Test]
    public function it_keeps_a_monthly_rhythm_across_the_new_year_when_nobody_knows_the_year(): void
    {
        $reminder = $this->ruleWithoutAYear('12-20', ReminderCadenceEnum::Monthly, scheduleChangedAt: '2026-11-12');

        $this->assertSame(
            ['2027-02-20 08:00', '2027-03-20 08:00', '2027-04-20 07:00'],
            $this->between($reminder, '2027-02-01', '2027-04-30'),
        );
    }

    #[Test]
    public function it_keeps_a_weekly_rhythm_and_its_weekday_across_the_new_year_when_nobody_knows_the_year(): void
    {
        $reminder = $this->ruleWithoutAYear('12-20', ReminderCadenceEnum::Weekly, scheduleChangedAt: '2026-11-12');

        $this->assertSame(
            ['2027-02-14 08:00', '2027-02-21 08:00', '2027-02-28 08:00'],
            $this->between($reminder, '2027-02-10', '2027-03-01'),
        );
    }

    #[Test]
    public function it_says_a_rule_that_fires_once_has_a_day_ahead_of_it_until_that_day_has_gone(): void
    {
        $reminder = $this->ruleOn('2026-12-25', ReminderCadenceEnum::Once);

        $this->assertEquals('2026-12-25', $this->next($reminder, '2026-09-02'));
        $this->assertEquals('2026-12-25', $this->next($reminder, '2026-12-25'));
        $this->assertNull(ReminderSchedule::nextDate($reminder, CarbonImmutable::parse('2026-12-26', 'Europe/Paris')));
    }

    #[Test]
    public function it_has_nothing_ahead_of_it_once_the_value_it_reads_is_gone(): void
    {
        $reminder = $this->ruleOn('1984-02-03', ReminderCadenceEnum::Yearly);

        $reminder->fieldValue->delete();

        $this->assertNull(ReminderSchedule::nextDate($reminder->fresh(), CarbonImmutable::parse('2026-09-02', 'Europe/Paris')));
    }

    #[Test]
    public function it_enumerates_one_deadline_per_cycle_on_the_day_itself(): void
    {
        $reminder = $this->ruleOn('1984-05-12', ReminderCadenceEnum::Yearly);

        $found = $this->between($reminder, '2027-01-01', '2027-12-31');

        $this->assertEquals(['2027-05-12 07:00'], $found);
    }

    #[Test]
    public function it_anchors_a_manual_rule_on_the_date_it_carries(): void
    {
        $contact = Contact::factory()->create();
        $reminder = Reminder::factory()->manual($contact, '2026-11-02')->create([
            'cadence' => ReminderCadenceEnum::Monthly,
            'frequency_interval' => 3,
        ]);

        $this->assertEquals('2026-11-02', $this->next($reminder, '2026-09-26'));
        $this->assertEquals('2027-02-02', $this->next($reminder, '2026-11-03'));
        $this->assertEquals(['2026-11-02 08:00', '2027-02-02 08:00'], $this->between($reminder, '2026-09-26', '2027-03-31'));
    }

    #[Test]
    public function it_enumerates_nothing_for_a_manual_rule_without_a_date(): void
    {
        $reminder = Reminder::factory()->manual(Contact::factory()->create(), '2026-11-02')->create();
        $reminder->starts_on = null;

        $this->assertEquals([], $this->between($reminder, '2026-09-26', '2027-03-31'));
    }

    #[Test]
    public function it_reads_the_hour_in_the_zone_frozen_on_the_rule_and_not_the_reader_one(): void
    {
        $reminder = $this->ruleOn('1984-05-12', ReminderCadenceEnum::Yearly);
        $reminder->update(['timezone' => 'America/New_York']);

        $this->assertEquals(['2027-05-12 13:00'], $this->between($reminder, '2027-01-01', '2027-12-31'));
    }

    #[Test]
    public function it_moves_a_local_time_the_clocks_went_forward_through_past_the_gap(): void
    {
        $reminder = $this->ruleOn('2027-03-28', ReminderCadenceEnum::Yearly);
        $reminder->update(['time_of_day' => '02:30:00']);

        $this->assertEquals(['2027-03-28 01:30'], $this->between($reminder, '2027-03-01', '2027-03-31'));
    }

    #[Test]
    public function it_resolves_a_local_time_that_happens_twice_to_the_later_of_them(): void
    {
        $reminder = $this->ruleOn('2027-10-31', ReminderCadenceEnum::Yearly);
        $reminder->update(['time_of_day' => '02:30:00']);

        $this->assertEquals(['2027-10-31 01:30'], $this->between($reminder, '2027-10-01', '2027-10-31'));
    }

    #[Test]
    public function it_enumerates_every_cycle_a_weekly_rule_falls_on_inside_the_window(): void
    {
        $reminder = $this->ruleOn('2027-01-04', ReminderCadenceEnum::Weekly);

        $this->assertEquals([
            '2027-01-04 08:00',
            '2027-01-11 08:00',
            '2027-01-18 08:00',
        ], $this->between($reminder, '2027-01-01', '2027-01-20'));
    }

    #[Test]
    public function it_never_drifts_off_the_twenty_ninth_of_february_while_enumerating(): void
    {
        $reminder = $this->ruleOn('2024-02-29', ReminderCadenceEnum::Yearly);

        $this->assertEquals(['2028-02-29 08:00'], $this->between($reminder, '2028-01-01', '2028-12-31'));
    }

    #[Test]
    public function it_clamps_a_monthly_rule_anchored_on_the_thirty_first_onto_a_shorter_month(): void
    {
        $reminder = $this->ruleOn('2027-01-31', ReminderCadenceEnum::Monthly);

        $this->assertEquals(['2027-02-28 08:00'], $this->between($reminder, '2027-02-01', '2027-02-28'));
    }

    #[Test]
    public function it_enumerates_a_rule_that_fires_once_exactly_once(): void
    {
        $reminder = $this->ruleOn('2027-05-12', ReminderCadenceEnum::Once);

        $this->assertEquals(['2027-05-12 07:00'], $this->between($reminder, '2027-01-01', '2030-12-31'));
        $this->assertEquals([], $this->between($reminder, '2028-01-01', '2030-12-31'));
    }

    #[Test]
    public function it_enumerates_nothing_for_a_rule_whose_value_has_been_cleared(): void
    {
        $reminder = $this->ruleOn('1984-05-12', ReminderCadenceEnum::Yearly);
        $reminder->fieldValue->delete();
        $reminder->refresh()->load('fieldValue');

        $this->assertEquals([], $this->between($reminder, '2027-01-01', '2027-12-31'));
    }

    #[Test]
    public function it_enumerates_nothing_when_the_window_ends_before_it_starts(): void
    {
        $reminder = $this->ruleOn('1984-05-12', ReminderCadenceEnum::Yearly);

        $this->assertEquals([], $this->between($reminder, '2027-12-31', '2027-01-01'));
    }

    /** @return array<string, array{string, ReminderCadenceEnum, int, string, string, string, string, string}> */
    public static function calendar(): array
    {
        return [
            'every three months from the 31st, onto a 30 day month' => ['2026-01-31', ReminderCadenceEnum::Monthly, 3, 'Europe/Paris', '09:00', '2026-02-01', '2026-04-30', '2026-04-30 07:00'],
            'every three months from the 31st, back onto the 31st' => ['2026-01-31', ReminderCadenceEnum::Monthly, 3, 'Europe/Paris', '09:00', '2026-05-01', '2026-07-31', '2026-07-31 07:00'],
            'every two months from the 31st, onto February of a common year' => ['2026-12-31', ReminderCadenceEnum::Monthly, 2, 'Europe/Paris', '09:00', '2027-01-01', '2027-02-28', '2027-02-28 08:00'],
            'every two months from the 31st, onto February of a leap year' => ['2027-12-31', ReminderCadenceEnum::Monthly, 2, 'Europe/Paris', '09:00', '2028-01-01', '2028-02-29', '2028-02-29 08:00'],
            'monthly from the 30th, onto the 29th of February' => ['2028-01-30', ReminderCadenceEnum::Monthly, 1, 'Europe/Paris', '09:00', '2028-02-01', '2028-02-29', '2028-02-29 08:00'],
            'monthly from the 30th, back onto the 30th after February' => ['2028-01-30', ReminderCadenceEnum::Monthly, 1, 'Europe/Paris', '09:00', '2028-03-01', '2028-03-30', '2028-03-30 07:00'],
            '29 February in 2100, which is not a leap year' => ['2096-02-29', ReminderCadenceEnum::Yearly, 1, 'UTC', '09:00', '2100-01-01', '2100-02-28', '2100-02-28 09:00'],
            '29 February in 2104, a leap year again' => ['2096-02-29', ReminderCadenceEnum::Yearly, 1, 'UTC', '09:00', '2103-03-01', '2104-02-29', '2104-02-29 09:00'],
            '29 February every three years, in a common year' => ['2024-02-29', ReminderCadenceEnum::Yearly, 3, 'UTC', '09:00', '2026-03-01', '2027-02-28', '2027-02-28 09:00'],
            '29 February every three years, back on a leap year' => ['2024-02-29', ReminderCadenceEnum::Yearly, 3, 'UTC', '09:00', '2034-01-01', '2036-02-29', '2036-02-29 09:00'],
            'weekly in Sydney, once summer time has ended' => ['2026-03-29', ReminderCadenceEnum::Weekly, 1, 'Australia/Sydney', '09:00', '2026-03-30', '2026-04-05', '2026-04-04 23:00'],
            'weekly on Lord Howe Island, whose clocks move by half an hour' => ['2026-03-29', ReminderCadenceEnum::Weekly, 1, 'Australia/Lord_Howe', '09:00', '2026-03-30', '2026-04-05', '2026-04-04 22:30'],
            'weekly in New York, once summer time has ended' => ['2026-10-25', ReminderCadenceEnum::Weekly, 1, 'America/New_York', '09:00', '2026-10-26', '2026-11-01', '2026-11-01 14:00'],
            'weekly in Kolkata, early enough to fall on the day before in UTC' => ['2026-06-01', ReminderCadenceEnum::Weekly, 1, 'Asia/Kolkata', '02:00', '2026-06-02', '2026-06-08', '2026-06-07 20:30'],
            'yearly on Kiritimati, fourteen hours ahead of UTC' => ['1990-07-04', ReminderCadenceEnum::Yearly, 1, 'Pacific/Kiritimati', '09:00', '2026-07-01', '2026-07-04', '2026-07-03 19:00'],
            'every two weeks across the end of a year of 53 weeks' => ['2026-12-24', ReminderCadenceEnum::Weekly, 2, 'UTC', '09:00', '2026-12-25', '2027-01-07', '2027-01-07 09:00'],
        ];
    }

    #[Test]
    #[DataProvider('calendar')]
    public function it_lands_on_the_day_and_the_moment_worked_out_from_the_calendar(string $date, ReminderCadenceEnum $cadence, int $interval, string $timezone, string $time, string $from, string $expectedDay, string $expectedInstant): void
    {
        $reminder = $this->ruleIn($date, $cadence, $interval, $timezone, $time);

        $day = ReminderSchedule::nextDate($reminder, CarbonImmutable::parse($from, $timezone));

        $this->assertEquals($expectedDay, $day->format('Y-m-d'));
        $this->assertEquals($expectedInstant, ReminderSchedule::instantOf($reminder, $day)->format('Y-m-d H:i'));
    }

    #[Test]
    public function it_enumerates_a_weekly_rule_in_sydney_at_the_same_local_hour_across_the_end_of_summer_time(): void
    {
        $reminder = $this->ruleIn('2026-03-29', ReminderCadenceEnum::Weekly, 1, 'Australia/Sydney', '09:00');

        $this->assertSame(
            ['2026-03-28 22:00', '2026-04-04 23:00', '2026-04-11 23:00'],
            $this->between($reminder, '2026-03-28', '2026-04-12'),
        );
    }

    #[Test]
    public function it_enumerates_a_deadline_by_its_moment_in_utc_and_not_by_its_local_day(): void
    {
        $reminder = $this->ruleIn('1990-07-04', ReminderCadenceEnum::Yearly, 1, 'Pacific/Kiritimati', '09:00');

        $this->assertSame(['2026-07-03 19:00'], $this->between($reminder, '2026-07-03', '2026-07-03'));
        $this->assertSame([], $this->between($reminder, '2026-07-04', '2026-07-04'));
    }

    #[Test]
    public function it_follows_a_date_in_another_calendar_for_twenty_years(): void
    {
        foreach ([CalendarSystemEnum::Chinese, CalendarSystemEnum::Korean, CalendarSystemEnum::Hebrew, CalendarSystemEnum::IslamicCivil, CalendarSystemEnum::IslamicUmmAlQura, CalendarSystemEnum::Persian] as $calendar) {
            $date = new CalendarDate(calendar: $calendar, year: null, month: 3, day: 10);
            $reminder = $this->ruleInCalendar($date, ReminderCadenceEnum::Yearly);

            $expected = array_map(
                fn (CarbonImmutable $day): string => $day->toDateString(),
                $date->occurrencesBetween(CarbonImmutable::parse('2026-01-01'), CarbonImmutable::parse('2045-12-31')),
            );
            $days = array_map(fn (string $instant): string => mb_substr($instant, 0, 10), $this->between($reminder, '2026-01-01', '2045-12-31'));

            $this->assertSame($expected, $days, $calendar->value);
            $this->assertGreaterThanOrEqual(19, count($expected), $calendar->value);
        }
    }

    #[Test]
    public function it_reminds_twice_in_a_gregorian_year_holding_two_islamic_new_years(): void
    {
        $reminder = $this->ruleInCalendar(new CalendarDate(calendar: CalendarSystemEnum::IslamicCivil, year: null, month: 1, day: 1), ReminderCadenceEnum::Yearly);

        $this->assertSame(['2008-01-10 08:00', '2008-12-29 08:00'], $this->between($reminder, '2008-01-01', '2008-12-31'));
    }

    #[Test]
    public function it_counts_a_rhythm_of_several_years_in_the_years_of_the_calendar(): void
    {
        $reminder = $this->ruleInCalendar(new CalendarDate(calendar: CalendarSystemEnum::Hebrew, year: 5750, month: 1, day: 1), ReminderCadenceEnum::Yearly, interval: 2);

        $this->assertSame(['2027-10-02 07:00', '2029-09-10 07:00'], $this->between($reminder, '2026-01-01', '2030-12-31'));
    }

    #[Test]
    public function it_reminds_once_on_the_next_day_a_date_without_a_year_falls_on(): void
    {
        $reminder = $this->ruleInCalendar(new CalendarDate(calendar: CalendarSystemEnum::Chinese, year: null, month: 8, day: 15), ReminderCadenceEnum::Once);

        $this->assertSame('2027-09-15', $this->next($reminder, '2026-12-17'));
        $this->assertSame(['2027-09-15 07:00'], $this->between($reminder, '2026-01-01', '2030-12-31'));
    }

    #[Test]
    public function it_keeps_the_zone_the_rule_was_written_in_for_a_date_in_another_calendar(): void
    {
        $reminder = $this->ruleInCalendar(new CalendarDate(calendar: CalendarSystemEnum::Chinese, year: null, month: 8, day: 15), ReminderCadenceEnum::Yearly);
        $reminder->update(['timezone' => 'Asia/Tokyo', 'time_of_day' => '09:00:00']);

        $this->assertSame(['2027-09-15 00:00'], $this->between($reminder->refresh(), '2027-01-01', '2027-12-31'));
    }

    #[Test]
    public function it_gives_no_deadline_to_a_weekly_rule_on_a_date_in_another_calendar(): void
    {
        $reminder = $this->ruleInCalendar(new CalendarDate(calendar: CalendarSystemEnum::Hebrew, year: null, month: 1, day: 1), ReminderCadenceEnum::Weekly);

        $this->assertSame([], $this->between($reminder, '2026-01-01', '2026-12-31'));
    }

    private function ruleInCalendar(CalendarDate $date, ReminderCadenceEnum $cadence, int $interval = 1): Reminder
    {
        $value = FieldValue::factory()->recurringDate()->create([
            'value_date' => $date->toGregorian()?->toDateString(),
            'year_is_unknown' => $date->year === null,
            'calendar_system' => $date->calendar,
            'calendar_year' => $date->year,
            'calendar_month' => $date->month,
            'calendar_day' => $date->day,
            'calendar_is_leap_month' => $date->isLeapMonth,
        ]);

        return Reminder::factory()->for($value, 'fieldValue')->create([
            'account_id' => $value->account_id,
            'vault_id' => $value->vault_id,
            'field_id' => $value->field_id,
            'remindable_id' => $value->valuable_id,
            'cadence' => $cadence,
            'frequency_interval' => $interval,
            'schedule_changed_at' => CarbonImmutable::parse('2026-12-17 10:00', 'Europe/Paris'),
        ]);
    }

    private function ruleOn(string $date, ReminderCadenceEnum $cadence, int $interval = 1): Reminder
    {
        $value = FieldValue::factory()->recurringDate($date)->create();

        return Reminder::factory()->for($value, 'fieldValue')->create([
            'account_id' => $value->account_id,
            'vault_id' => $value->vault_id,
            'field_id' => $value->field_id,
            'remindable_id' => $value->valuable_id,
            'cadence' => $cadence,
            'frequency_interval' => $interval,
        ]);
    }

    private function ruleWithoutAYear(string $monthAndDay, ReminderCadenceEnum $cadence, string $scheduleChangedAt, int $interval = 1): Reminder
    {
        $value = FieldValue::factory()->recurringDateWithoutAYear()->create([
            'value_date' => FieldValue::PLACEHOLDER_YEAR."-{$monthAndDay}",
        ]);

        return Reminder::factory()->for($value, 'fieldValue')->create([
            'account_id' => $value->account_id,
            'vault_id' => $value->vault_id,
            'field_id' => $value->field_id,
            'remindable_id' => $value->valuable_id,
            'cadence' => $cadence,
            'frequency_interval' => $interval,
            'schedule_changed_at' => CarbonImmutable::parse("{$scheduleChangedAt} 10:00", 'Europe/Paris'),
        ]);
    }

    private function next(Reminder $reminder, string $from): string
    {
        return ReminderSchedule::nextDate($reminder, CarbonImmutable::parse($from, 'Europe/Paris'))->format('Y-m-d');
    }

    /** @return list<string> */
    private function between(Reminder $reminder, string $from, string $to): array
    {
        $occurrences = ReminderSchedule::occurrencesBetween(
            reminder: $reminder,
            from: CarbonImmutable::parse($from, 'UTC')->startOfDay(),
            to: CarbonImmutable::parse($to, 'UTC')->endOfDay(),
        );

        return array_map(
            fn (array $occurrence): string => $occurrence['scheduled_for']->format('Y-m-d H:i'),
            $occurrences,
        );
    }

    private function ruleIn(string $date, ReminderCadenceEnum $cadence, int $interval, string $timezone, string $time): Reminder
    {
        $reminder = $this->ruleOn($date, $cadence, $interval);
        $reminder->update(['timezone' => $timezone, 'time_of_day' => "{$time}:00"]);

        return $reminder->refresh();
    }
}
