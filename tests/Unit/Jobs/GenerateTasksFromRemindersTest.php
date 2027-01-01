<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Jobs;

use App\Actions\CreateManualReminder;
use App\Actions\SetReminderTaskGeneration;
use App\Actions\UpdateReminder;
use App\Enums\ReminderCadenceEnum;
use App\Jobs\GenerateDueReminderOccurrences;
use App\Jobs\GenerateTasksFromReminders;
use App\Models\Contact;
use App\Models\Reminder;
use App\Models\ReminderOccurrence;
use App\Models\Task;
use App\Models\TaskGeneration;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\TestCase;

final class GenerateTasksFromRemindersTest extends TestCase
{
    use RefreshDatabase;

    private User $oscar;

    private Vault $vault;

    private Contact $kevin;

    protected function setUp(): void
    {
        parent::setUp();

        Queue::fake();
        $this->travelTo(CarbonImmutable::parse('2027-01-01 08:00:00'));
        $this->oscar = User::factory()->create(['timezone' => 'UTC']);
        $this->vault = Vault::factory()->create(['account_id' => $this->oscar->account_id]);
        $this->kevin = Contact::factory()->create(['account_id' => $this->oscar->account_id, 'vault_id' => $this->vault->id]);
    }

    #[Test]
    public function three_months_of_a_monthly_reminder_give_three_tasks_however_often_it_runs(): void
    {
        $reminder = new CreateManualReminder(
            user: $this->oscar,
            record: $this->kevin,
            name: 'Close the month',
            startsOn: '2027-01-15',
            cadence: ReminderCadenceEnum::Monthly,
            timeOfDay: '09:00',
            timezone: 'UTC',
        )->execute();
        new SetReminderTaskGeneration(user: $this->oscar, reminder: $reminder, requiresAction: true)->execute();

        foreach (['2027-01-15 08:59:00', '2027-01-15 09:00:00', '2027-01-15 09:05:00', '2027-02-15 09:00:00', '2027-03-15 09:00:00', '2027-04-01 09:00:00'] as $moment) {
            $this->travelTo(CarbonImmutable::parse($moment));
            new GenerateDueReminderOccurrences()->handle();
            new GenerateTasksFromReminders()->handle();
        }

        $this->assertSame(['2027-01-15', '2027-02-15', '2027-03-15'], $this->daysOfTheTasks());
        $this->assertNull(ReminderOccurrence::query()->whereNotNull('notified_at')->first());
    }

    #[Test]
    public function a_date_answered_early_or_missed_while_nothing_ran_still_gives_its_task(): void
    {
        $reminder = $this->reminder();
        ReminderOccurrence::factory()->daysFromNow(-9)->create(['reminder_id' => $reminder->id]);
        ReminderOccurrence::factory()->daysFromNow(-2)->remembered()->notified()->create(['reminder_id' => $reminder->id]);

        new GenerateTasksFromReminders()->handle();

        $this->assertSame(['2026-12-23', '2026-12-30'], $this->daysOfTheTasks());
    }

    #[Test]
    public function nothing_comes_of_a_date_that_does_not_ask_for_a_task(): void
    {
        $asking = $this->reminder();
        ReminderOccurrence::factory()->past()->cancelled()->create(['reminder_id' => $asking->id]);
        ReminderOccurrence::factory()->daysFromNow(1)->create(['reminder_id' => $asking->id]);
        ReminderOccurrence::factory()->past()->create(['reminder_id' => $this->reminder(['requires_action_from' => null])->id]);
        ReminderOccurrence::factory()->past()->create(['reminder_id' => $this->reminder(['requires_action_from' => now()->subDay()])->id]);
        ReminderOccurrence::factory()->past()->create(['reminder_id' => $this->reminder()->id])->reminder->delete();

        $deleted = Vault::factory()->create(['account_id' => $this->oscar->account_id]);
        $toby = Contact::factory()->create(['account_id' => $this->oscar->account_id, 'vault_id' => $deleted->id]);
        ReminderOccurrence::factory()->past()->create(['reminder_id' => Reminder::factory()->manual($toby, '2026-12-01')->create(['requires_action_from' => now()->subMonth()])->id]);
        $deleted->delete();

        new GenerateTasksFromReminders()->handle();

        $this->assertSame([], $this->daysOfTheTasks());
    }

    #[Test]
    public function a_reminder_moved_later_the_same_day_gives_no_second_task(): void
    {
        $reminder = new CreateManualReminder(
            user: $this->oscar,
            record: $this->kevin,
            name: 'Close the month',
            startsOn: '2027-01-01',
            cadence: ReminderCadenceEnum::Monthly,
            timeOfDay: '09:00',
            timezone: 'UTC',
        )->execute();
        new SetReminderTaskGeneration(user: $this->oscar, reminder: $reminder, requiresAction: true)->execute();

        $this->travelTo(CarbonImmutable::parse('2027-01-01 09:05:00'));
        new GenerateTasksFromReminders()->handle();
        new UpdateReminder(user: $this->oscar, reminder: $reminder->refresh(), cadence: ReminderCadenceEnum::Weekly, timeOfDay: '17:00')->execute();
        $this->travelTo(CarbonImmutable::parse('2027-01-01 17:05:00'));
        new GenerateTasksFromReminders()->handle();

        $this->assertSame(['2027-01-01'], $this->daysOfTheTasks());
    }

    #[Test]
    public function one_failure_does_not_stop_the_others_and_is_tried_again(): void
    {
        Exceptions::fake();
        $failing = $this->reminder(['name' => 'Fails']);
        $working = $this->reminder(['name' => 'Works']);
        ReminderOccurrence::factory()->past()->create(['reminder_id' => $failing->id]);
        ReminderOccurrence::factory()->past()->create(['reminder_id' => $working->id]);
        $isBroken = true;
        Task::creating(function (Task $task) use (&$isBroken): void {
            throw_if($isBroken && $task->title === 'Fails', RuntimeException::class, 'The database went away.');
        });

        new GenerateTasksFromReminders()->handle();

        Exceptions::assertReported(RuntimeException::class);
        $this->assertSame(['Works'], Task::query()->pluck('title')->all());
        $this->assertSame([$working->id], TaskGeneration::query()->pluck('reminder_id')->all());

        $isBroken = false;
        new GenerateTasksFromReminders()->handle();

        $this->assertEqualsCanonicalizing(['Works', 'Fails'], Task::query()->pluck('title')->all());
    }

    /** @param  array<string, mixed>  $attributes */
    private function reminder(array $attributes = []): Reminder
    {
        return Reminder::factory()->manual($this->kevin, '2026-12-01')->create(['requires_action_from' => now()->subMonth(), ...$attributes]);
    }

    /** @return list<string|null> */
    private function daysOfTheTasks(): array
    {
        return array_values(Task::query()->orderBy('due_date')->get()->map(fn (Task $task): ?string => $task->due_date?->toDateString())->all());
    }
}
