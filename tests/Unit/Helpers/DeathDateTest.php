<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Enums\DatePrecisionEnum;
use App\Helpers\DeathDate;
use App\Models\Contact;
use App\Models\FieldValue;
use App\Models\User;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class DeathDateTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        CarbonImmutable::setTestNow('2026-12-11');
    }

    #[Test]
    public function it_stores_each_precision_in_the_columns_of_the_contact(): void
    {
        $this->assertSame(
            ['deceased_on' => '2024-03-04', 'deceased_date_precision' => DatePrecisionEnum::Day, 'deceased_year_is_unknown' => false],
            new DeathDate(day: 4, month: 3, year: 2024)->columns(),
        );
        $this->assertSame(
            ['deceased_on' => '2024-03-01', 'deceased_date_precision' => DatePrecisionEnum::Month, 'deceased_year_is_unknown' => false],
            new DeathDate(day: null, month: 3, year: 2024)->columns(),
        );
        $this->assertSame(
            ['deceased_on' => '2024-01-01', 'deceased_date_precision' => DatePrecisionEnum::Year, 'deceased_year_is_unknown' => false],
            new DeathDate(day: null, month: null, year: 2024)->columns(),
        );
        $this->assertSame(
            ['deceased_on' => FieldValue::PLACEHOLDER_YEAR.'-03-04', 'deceased_date_precision' => DatePrecisionEnum::Day, 'deceased_year_is_unknown' => true],
            new DeathDate(day: 4, month: 3, year: null)->columns(),
        );
        $this->assertSame(
            ['deceased_on' => null, 'deceased_date_precision' => null, 'deceased_year_is_unknown' => false],
            new DeathDate(day: null, month: null, year: null)->columns(),
        );
    }

    #[Test]
    public function it_reads_back_the_parts_it_stored(): void
    {
        foreach ([[4, 3, 2024], [null, 3, 2024], [null, null, 2024], [4, 3, null], [null, null, null]] as [$day, $month, $year]) {
            $contact = new Contact;
            $contact->forceFill(['is_deceased' => true, ...new DeathDate(day: $day, month: $month, year: $year)->columns()]);

            $read = DeathDate::of($contact);

            $this->assertSame([$day, $month, $year], [$read->day, $read->month, $read->year]);
        }
    }

    #[Test]
    public function it_refuses_a_day_without_a_month_and_a_month_alone(): void
    {
        $this->assertSame('Choose a month to go with the day.', new DeathDate(day: 4, month: null, year: 2024)->refusal(birthday: null, today: CarbonImmutable::today()));
        $this->assertSame('Add a year to go with the month.', new DeathDate(day: null, month: 3, year: null)->refusal(birthday: null, today: CarbonImmutable::today()));
    }

    #[Test]
    public function it_refuses_a_day_the_month_does_not_have_and_accepts_29_february_without_a_year(): void
    {
        $this->assertSame('April has 30 days.', new DeathDate(day: 31, month: 4, year: 2024)->refusal(birthday: null, today: CarbonImmutable::today()));
        $this->assertSame('February has 28 days.', new DeathDate(day: 29, month: 2, year: 2023)->refusal(birthday: null, today: CarbonImmutable::today()));
        $this->assertNull(new DeathDate(day: 29, month: 2, year: null)->refusal(birthday: null, today: CarbonImmutable::today()));
    }

    #[Test]
    public function it_refuses_a_date_in_the_future_at_the_precision_it_is_known(): void
    {
        $today = CarbonImmutable::today();

        $this->assertNull(new DeathDate(day: 11, month: 12, year: 2026)->refusal(birthday: null, today: $today));
        $this->assertNull(new DeathDate(day: null, month: 12, year: 2026)->refusal(birthday: null, today: $today));
        $this->assertSame('The date of death cannot be in the future.', new DeathDate(day: 12, month: 12, year: 2026)->refusal(birthday: null, today: $today));
        $this->assertSame('The date of death cannot be in the future.', new DeathDate(day: null, month: null, year: 2027)->refusal(birthday: null, today: $today));
        $this->assertNull(new DeathDate(day: 25, month: 12, year: null)->refusal(birthday: null, today: $today));
    }

    #[Test]
    public function it_refuses_a_date_before_the_birthday_at_the_precision_both_share(): void
    {
        $today = CarbonImmutable::today();
        $birthday = $this->birthday('1958-06-12');

        $this->assertSame('The date of death cannot be before the date of birth.', new DeathDate(day: 11, month: 6, year: 1958)->refusal(birthday: $birthday, today: $today));
        $this->assertSame('The date of death cannot be before the date of birth.', new DeathDate(day: null, month: 5, year: 1958)->refusal(birthday: $birthday, today: $today));
        $this->assertNull(new DeathDate(day: null, month: 6, year: 1958)->refusal(birthday: $birthday, today: $today));
        $this->assertNull(new DeathDate(day: null, month: null, year: 1958)->refusal(birthday: $birthday, today: $today));
        $this->assertNull(new DeathDate(day: 1, month: 1, year: 1958)->refusal(birthday: $this->birthday('1958-06-12', monthIsUnknown: true), today: $today));
        $this->assertNull(new DeathDate(day: 1, month: 1, year: 1900)->refusal(birthday: $this->birthday('1958-06-12', yearIsUnknown: true), today: $today));
    }

    #[Test]
    public function it_gives_the_age_at_death_only_when_both_days_are_known(): void
    {
        $birthday = $this->birthday('1958-06-12');

        $this->assertSame(65, new DeathDate(day: 4, month: 3, year: 2024)->ageAt($birthday));
        $this->assertSame(66, new DeathDate(day: 12, month: 6, year: 2024)->ageAt($birthday));
        $this->assertSame(65, new DeathDate(day: null, month: 3, year: 2024)->ageAt($birthday));
        $this->assertSame(66, new DeathDate(day: null, month: null, year: 2024)->ageAt($birthday));
        $this->assertNull(new DeathDate(day: 4, month: 3, year: null)->ageAt($birthday));
        $this->assertNull(new DeathDate(day: 4, month: 3, year: 2024)->ageAt($this->birthday('1958-06-12', yearIsUnknown: true)));
        $this->assertNull(new DeathDate(day: 4, month: 3, year: 2024)->ageAt(null));
    }

    #[Test]
    public function it_writes_the_years_of_life_when_both_years_are_known(): void
    {
        $this->assertSame('1958–2024', new DeathDate(day: null, month: null, year: 2024)->years($this->birthday('1958-06-12')));
        $this->assertNull(new DeathDate(day: 4, month: 3, year: null)->years($this->birthday('1958-06-12')));
        $this->assertNull(new DeathDate(day: null, month: null, year: 2024)->years($this->birthday('1958-06-12', yearIsUnknown: true)));
        $this->assertNull(new DeathDate(day: null, month: null, year: 2024)->years(null));
    }

    #[Test]
    public function it_writes_the_date_as_precisely_as_it_is_known(): void
    {
        $user = new User;
        $user->forceFill(['date_format' => null]);

        $this->assertSame('March 2024', new DeathDate(day: null, month: 3, year: 2024)->words($user));
        $this->assertSame('2024', new DeathDate(day: null, month: null, year: 2024)->words($user));
        $this->assertSame('4 March, year unknown', new DeathDate(day: 4, month: 3, year: null)->words($user));
        $this->assertNull(new DeathDate(day: null, month: null, year: null)->words($user));
        $this->assertNotNull(new DeathDate(day: 4, month: 3, year: 2024)->words($user));
    }

    private function birthday(string $date, bool $yearIsUnknown = false, bool $monthIsUnknown = false): FieldValue
    {
        $value = new FieldValue;
        $value->forceFill([
            'value_date' => $date,
            'year_is_unknown' => $yearIsUnknown,
            'month_is_unknown' => $monthIsUnknown,
        ]);

        return $value;
    }
}
