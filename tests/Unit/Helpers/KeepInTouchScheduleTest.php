<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Enums\KeepInTouchStatusEnum;
use App\Enums\RhythmUnitEnum;
use App\Helpers\KeepInTouchSchedule;
use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class KeepInTouchScheduleTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{int, RhythmUnitEnum, string, string}> */
    public static function intervals(): array
    {
        return [
            'a week' => [1, RhythmUnitEnum::Week, '2026-12-06', '2026-12-13'],
            'two weeks' => [2, RhythmUnitEnum::Week, '2026-12-06', '2026-12-20'],
            'a month' => [1, RhythmUnitEnum::Month, '2026-12-06', '2027-01-06'],
            'a month from the 31st of January' => [1, RhythmUnitEnum::Month, '2027-01-31', '2027-02-28'],
            'a month from the 31st of January in a leap year' => [1, RhythmUnitEnum::Month, '2028-01-31', '2028-02-29'],
            'three months from the 30th of November' => [3, RhythmUnitEnum::Month, '2026-11-30', '2027-02-28'],
            'six months across the year end' => [6, RhythmUnitEnum::Month, '2026-08-31', '2027-02-28'],
            'a year from the 29th of February' => [1, RhythmUnitEnum::Year, '2028-02-29', '2029-02-28'],
            'forty five days' => [45, RhythmUnitEnum::Day, '2026-12-06', '2027-01-20'],
        ];
    }

    #[Test]
    #[DataProvider('intervals')]
    public function it_adds_the_interval_to_last_in_touch_without_overflowing_a_shorter_month(int $count, RhythmUnitEnum $unit, string $lastInTouch, string $next): void
    {
        $schedule = $this->schedule(rhythm: ['interval_count' => $count, 'interval_unit' => $unit], lastInTouch: $lastInTouch, today: '2026-12-07');

        $this->assertSame($next, $schedule->nextOn()->toDateString());
    }

    #[Test]
    public function it_counts_from_the_day_it_was_turned_on_while_there_is_no_last_in_touch(): void
    {
        $schedule = $this->schedule(rhythm: ['started_on' => '2026-12-07'], lastInTouch: null, today: '2026-12-07');

        $this->assertSame('2027-01-07', $schedule->nextOn()->toDateString());
        $this->assertNull($schedule->lastInTouchOn());
    }

    #[Test]
    public function it_prefers_last_in_touch_to_the_day_it_was_turned_on_whichever_is_older(): void
    {
        $schedule = $this->schedule(rhythm: ['started_on' => '2026-12-07'], lastInTouch: '2026-09-01', today: '2026-12-07');

        $this->assertSame('2026-10-01', $schedule->nextOn()->toDateString());
    }

    #[Test]
    public function it_reads_a_next_date_after_today_as_upcoming(): void
    {
        $schedule = $this->schedule(rhythm: [], lastInTouch: '2026-12-06', today: '2026-12-07');

        $this->assertSame(KeepInTouchStatusEnum::Upcoming, $schedule->status());
        $this->assertSame(0, $schedule->overdueDays());
        $this->assertSame(30, $schedule->daysUntil());
    }

    #[Test]
    public function it_reads_a_next_date_of_today_as_due_today(): void
    {
        $schedule = $this->schedule(rhythm: [], lastInTouch: '2026-11-07', today: '2026-12-07');

        $this->assertSame(KeepInTouchStatusEnum::DueToday, $schedule->status());
        $this->assertTrue($schedule->status()->needsAttention());
    }

    #[Test]
    public function it_reads_months_without_contact_as_one_overdue_suggestion(): void
    {
        $schedule = $this->schedule(rhythm: [], lastInTouch: '2026-07-07', today: '2026-12-07');

        $this->assertSame(KeepInTouchStatusEnum::Overdue, $schedule->status());
        $this->assertSame('2026-08-07', $schedule->nextOn()->toDateString());
        $this->assertSame(122, $schedule->overdueDays());
    }

    #[Test]
    public function it_hides_an_overdue_contact_until_the_snooze_ends(): void
    {
        $schedule = $this->schedule(rhythm: ['snoozed_until' => '2026-12-14'], lastInTouch: '2026-10-03', today: '2026-12-07');

        $this->assertSame(KeepInTouchStatusEnum::Snoozed, $schedule->status());
        $this->assertSame('2026-11-03', $schedule->nextOn()->toDateString());
        $this->assertSame('2026-12-14', $schedule->effectiveOn()->toDateString());
        $this->assertSame('2026-12-14', $schedule->snoozedUntil()?->toDateString());
    }

    #[Test]
    public function it_brings_the_contact_back_on_the_day_the_snooze_ends(): void
    {
        $schedule = $this->schedule(rhythm: ['snoozed_until' => '2026-12-07'], lastInTouch: '2026-10-03', today: '2026-12-07');

        $this->assertSame(KeepInTouchStatusEnum::Overdue, $schedule->status());
        $this->assertNull($schedule->snoozedUntil());
        $this->assertSame('2026-11-03', $schedule->effectiveOn()->toDateString());
    }

    #[Test]
    public function it_ignores_a_snooze_that_ends_before_the_next_date(): void
    {
        $schedule = $this->schedule(rhythm: ['snoozed_until' => '2026-12-10'], lastInTouch: '2026-12-06', today: '2026-12-07');

        $this->assertSame(KeepInTouchStatusEnum::Upcoming, $schedule->status());
        $this->assertSame('2027-01-06', $schedule->effectiveOn()->toDateString());
    }

    #[Test]
    public function it_reads_today_in_the_timezone_of_the_user(): void
    {
        CarbonImmutable::setTestNow('2026-12-07 23:30:00');
        $user = User::factory()->create(['timezone' => 'Asia/Tokyo']);
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create([
            'vault_id' => $vault->id,
            'last_interaction_at' => '2026-11-08 00:00:00',
        ]);
        $rhythm = ContactRhythm::factory()->create(['contact_id' => $contact->id]);

        $schedule = KeepInTouchSchedule::for(rhythm: $rhythm, user: $user);

        $this->assertSame('2026-12-08', $schedule->today()->toDateString());
        $this->assertSame(KeepInTouchStatusEnum::DueToday, $schedule->status());
    }

    /** @param  array<string, mixed>  $rhythm */
    private function schedule(array $rhythm, ?string $lastInTouch, string $today): KeepInTouchSchedule
    {
        return new KeepInTouchSchedule(
            rhythm: new ContactRhythm([
                'interval_count' => 1,
                'interval_unit' => RhythmUnitEnum::Month,
                'started_on' => '2026-12-01',
                ...$rhythm,
            ]),
            lastInTouchOn: $lastInTouch === null ? null : CarbonImmutable::parse($lastInTouch),
            today: CarbonImmutable::parse($today),
        );
    }
}
