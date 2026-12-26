<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Jobs;

use App\Enums\ReminderInactiveReasonEnum;
use App\Jobs\GenerateDueReminderOccurrences;
use App\Models\FieldValue;
use App\Models\Reminder;
use App\Models\ReminderOccurrence;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class GenerateDueReminderOccurrencesTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_expands_every_live_rule_it_finds(): void
    {
        CarbonImmutable::setTestNow('2027-05-01 06:00:00');
        $first = $this->rule('1984-05-12');
        $second = $this->rule('1984-05-20');

        new GenerateDueReminderOccurrences()->handle();

        $this->assertSame(1, ReminderOccurrence::query()->where('reminder_id', $first->id)->count());
        $this->assertSame(1, ReminderOccurrence::query()->where('reminder_id', $second->id)->count());
    }

    #[Test]
    public function it_generates_the_next_biennial_deadline_when_the_window_opens_in_december(): void
    {
        config(['monica.reminder_generation_window_in_days' => 90]);
        $this->travelTo(CarbonImmutable::parse('2026-01-01 06:00:00', 'UTC'));
        $value = FieldValue::factory()->recurringDateWithoutAYear()->create([
            'value_date' => FieldValue::PLACEHOLDER_YEAR.'-03-15',
        ]);
        $reminder = Reminder::factory()->for($value, 'fieldValue')->everyFewYears(2)->create([
            'schedule_changed_at' => now(),
            'generate_from' => now(),
        ]);

        new GenerateDueReminderOccurrences()->handle();
        $this->assertSame('2027-12-16', $reminder->refresh()->generate_from->toDateString());

        $this->travelTo(CarbonImmutable::parse('2027-12-17 06:00:00', 'UTC'));
        new GenerateDueReminderOccurrences()->handle();

        $dates = ReminderOccurrence::query()->where('reminder_id', $reminder->id)->orderBy('local_date')->get()
            ->map(fn (ReminderOccurrence $occurrence): string => $occurrence->local_date->toDateString());

        $this->assertSame(['2026-03-15', '2028-03-15'], $dates->all());
    }

    #[Test]
    public function it_leaves_a_rule_that_has_gone_quiet_alone(): void
    {
        CarbonImmutable::setTestNow('2027-05-01 06:00:00');
        $reminder = $this->rule('1984-05-12');
        $reminder->update([
            'is_active' => false,
            'inactive_reason' => ReminderInactiveReasonEnum::RecordArchived,
        ]);

        new GenerateDueReminderOccurrences()->handle();

        $this->assertDatabaseCount('reminder_occurrences', 0);
    }

    #[Test]
    public function it_leaves_a_rule_alone_until_its_window_reaches_the_next_deadline(): void
    {
        CarbonImmutable::setTestNow('2027-05-01 06:00:00');
        $reminder = $this->rule('1984-05-12');
        $reminder->update(['generate_from' => '2027-05-02 06:00:00']);

        new GenerateDueReminderOccurrences()->handle();

        $this->assertDatabaseCount('reminder_occurrences', 0);
    }

    private function rule(string $date): Reminder
    {
        $value = FieldValue::factory()->recurringDate($date)->create();

        return Reminder::factory()->for($value, 'fieldValue')->create([
            'account_id' => $value->account_id,
            'vault_id' => $value->vault_id,
            'field_id' => $value->field_id,
            'remindable_id' => $value->valuable_id,
            'generate_from' => now(),
        ]);
    }
}
