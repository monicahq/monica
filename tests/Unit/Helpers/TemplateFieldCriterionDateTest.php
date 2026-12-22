<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Actions\ProjectRecurringDateOccurrences;
use App\Enums\CalendarSystemEnum;
use App\Enums\FieldTypeEnum;
use App\Helpers\CalendarDate;
use App\Models\Field;
use App\Models\StructureVersion;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Helpers\BuildsVersionedTemplates;
use Tests\TestCase;

final class TemplateFieldCriterionDateTest extends TestCase
{
    use BuildsVersionedTemplates;
    use RefreshDatabase;

    private User $user;

    private Vault $vault;

    private StructureVersion $version;

    private Field $birthday;

    #[Test]
    public function it_finds_birthdays_coming_round_across_the_end_of_the_year(): void
    {
        $this->build('2026-12-20');
        $this->born('Michael', '1964-03-15');
        $this->born('Jim', '1978-12-28');
        $this->born('Pam', '1979-01-05');
        $this->born('Kelly', '1904-01-10', yearIsUnknown: true);

        $this->assertSame(['Jim', 'Kelly', 'Pam'], $this->matching('occurs_within_the_next', ['amount' => 30, 'unit' => 'days']));
    }

    #[Test]
    public function it_brings_a_leap_day_birthday_round_on_the_twenty_eighth_of_february(): void
    {
        $this->build('2027-02-28');
        $this->born('Kevin', '1968-02-29');

        $this->assertSame(['Kevin'], $this->matching('occurs_today'));
    }

    #[Test]
    public function it_keeps_a_date_without_a_year_out_of_comparisons_that_need_one(): void
    {
        $this->build('2026-12-10');
        $this->born('Creed', '1904-06-01', yearIsUnknown: true);
        $this->born('Stanley', '1958-06-01');

        $this->assertSame(['Stanley'], $this->matching('is_before', '1990-01-01'));
        $this->assertSame(['Creed', 'Stanley'], $this->matching('is_in_month', 6));
        $this->assertSame(['Stanley'], $this->matching('is_after', '1900-01-01'));
    }

    #[Test]
    public function it_keeps_a_date_without_a_month_out_of_a_month(): void
    {
        $this->build('2026-12-10');
        $this->born('Toby', '1970-01-01', monthIsUnknown: true);

        $this->assertSame([], $this->matching('is_in_month', 1));
        $this->assertSame([], $this->matching('occurs_this_month'));
    }

    #[Test]
    public function it_counts_days_in_the_timezone_of_the_reader(): void
    {
        $this->build('2026-12-10 23:30', 'America/New_York');
        $this->born('Dwight', '1970-12-11');
        $this->born('Angela', '1971-12-10');

        $this->assertSame(['Angela'], $this->matching('occurs_today'));
    }

    #[Test]
    public function it_compares_a_date_with_days_counted_from_today(): void
    {
        $this->build('2026-12-10');
        $this->born('Ryan', '2026-12-01');
        $this->born('Erin', '2026-10-01');

        $this->assertSame(['Ryan'], $this->matching('within_the_last', ['amount' => 2, 'unit' => 'weeks']));
        $this->assertSame(['Erin'], $this->matching('more_than_ago', ['amount' => 1, 'unit' => 'months']));
        $this->assertSame(['Erin', 'Ryan'], $this->matching('is_between', ['2026-10-01', '2026-12-01']));
    }

    #[Test]
    public function it_finds_dates_written_in_other_calendars_on_the_days_they_come_round(): void
    {
        $this->build('2026-12-20', type: FieldTypeEnum::RecurringDate);
        $this->born('Michael', '1964-03-15');
        $this->bornIn('Oscar', CalendarSystemEnum::Hebrew, year: 5744, month: 4, day: 10);
        $this->bornIn('Kelly', CalendarSystemEnum::IslamicCivil, year: null, month: 9, day: 1);
        $this->bornIn('Ryan', CalendarSystemEnum::Chinese, year: null, month: 1, day: 15);
        $this->bornIn('Darryl', CalendarSystemEnum::Persian, year: null, month: 1, day: 1);

        $this->assertSame(['Oscar'], $this->matching('occurs_today'));
        $this->assertSame(['Oscar'], $this->matching('occurs_this_month'));
        $this->assertSame(['Kelly', 'Oscar'], $this->matching('occurs_within_the_next', ['amount' => 60, 'unit' => 'days']));
        $this->assertSame(['Kelly', 'Ryan'], $this->matching('is_in_month', 2));
        $this->assertSame(['Darryl', 'Michael'], $this->matching('is_in_month', 3));
        $this->assertSame(['Michael', 'Oscar'], $this->matching('is_before', '1990-01-01'));
    }

    /** @return list<string> */
    private function matching(string $operator, mixed $value = null): array
    {
        return $this->namesMatching($this->user, $this->vault, [
            'match' => 'all',
            'conditions' => [$this->fieldCondition($this->birthday, $operator, $value)],
        ]);
    }

    private function born(string $name, string $date, bool $yearIsUnknown = false, bool $monthIsUnknown = false): void
    {
        $this->valueOf($this->contactOn($this->vault, $this->version, $name), $this->birthday, [
            'value_date' => $date,
            'year_is_unknown' => $yearIsUnknown,
            'month_is_unknown' => $monthIsUnknown,
        ]);
    }

    private function bornIn(string $name, CalendarSystemEnum $calendar, ?int $year, int $month, int $day): void
    {
        $date = new CalendarDate(calendar: $calendar, year: $year, month: $month, day: $day);
        $value = $this->valueOf($this->contactOn($this->vault, $this->version, $name), $this->birthday, [
            'value_date' => $date->toGregorian()?->toDateString(),
            'year_is_unknown' => $year === null,
            'calendar_system' => $calendar,
            'calendar_year' => $year,
            'calendar_month' => $month,
            'calendar_day' => $day,
        ]);

        new ProjectRecurringDateOccurrences(fieldValue: $value)->execute();
    }

    private function build(string $now, string $timezone = 'UTC', FieldTypeEnum $type = FieldTypeEnum::Date): void
    {
        $this->travelTo(CarbonImmutable::parse($now, $timezone));
        $this->user = User::factory()->create(['timezone' => $timezone]);
        $this->vault = Vault::factory()->create(['account_id' => $this->user->account_id]);

        $sectionVersion = $this->sectionVersionOf($this->sectionFor($this->user, 'Personal information'), [
            ['key' => 'birthday', 'type' => $type],
        ]);

        $this->birthday = $sectionVersion->fields->first();
        $this->version = $this->versionOf($this->templateFor($this->user, 'Friend'), [$sectionVersion]);
    }
}
