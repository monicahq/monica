<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\GenerateReminderOccurrences;
use App\Actions\UpdateReminder;
use App\Enums\CalendarSystemEnum;
use App\Enums\ReminderCadenceEnum;
use App\Enums\ReminderOccurrenceCancelledReasonEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\ReminderIsNotValid;
use App\Helpers\VaultPeople;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\Group;
use App\Models\Reminder;
use App\Models\Task;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Helpers\SharedVaultPeople;
use Tests\TestCase;

final class UpdateReminderTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_changes_what_the_reminder_says_and_when_it_fires(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $reminder = $this->ruleOf($user);

        new UpdateReminder(
            user: $user,
            reminder: $reminder,
            cadence: ReminderCadenceEnum::Monthly,
            timeOfDay: '18:30',
            name: 'Send a card',
            frequencyInterval: 2,
        )->execute();

        $this->assertDatabaseHas('reminders', [
            'id' => $reminder->id,
            'name' => 'Send a card',
            'cadence' => ReminderCadenceEnum::Monthly->value,
            'frequency_interval' => 2,
        ]);
        $this->assertStringStartsWith('18:30', (string) $reminder->fresh()->time_of_day);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::ReminderUpdate
                && $job->account->id === $user->account_id
                && $job->vault->id === $reminder->vault_id
                && $job->isAbout($reminder)
                && $job->parameters === ['label' => 'Birthday', 'name' => $reminder->remindable->name],
        );
    }

    #[Test]
    public function it_leaves_the_frozen_zone_alone_when_the_save_does_not_mention_it(): void
    {
        Queue::fake();

        $user = User::factory()->create(['timezone' => 'Asia/Tokyo']);
        $reminder = $this->ruleOf($user);

        $this->assertEquals('Europe/Paris', $reminder->timezone);

        new UpdateReminder(
            user: $user,
            reminder: $reminder,
            cadence: ReminderCadenceEnum::Yearly,
            timeOfDay: '09:00',
        )->execute();

        $this->assertEquals('Europe/Paris', $reminder->fresh()->timezone);
    }

    #[Test]
    public function it_moves_the_zone_when_somebody_moves_it(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $reminder = $this->ruleOf($user);

        new UpdateReminder(
            user: $user,
            reminder: $reminder,
            cadence: ReminderCadenceEnum::Yearly,
            timeOfDay: '09:00',
            timezone: 'America/Los_Angeles',
        )->execute();

        $this->assertEquals('America/Los_Angeles', $reminder->fresh()->timezone);
    }

    #[Test]
    public function it_goes_back_to_the_field_and_the_record_when_the_wording_is_emptied(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $reminder = $this->ruleOf($user);

        new UpdateReminder(
            user: $user,
            reminder: $reminder,
            cadence: ReminderCadenceEnum::Yearly,
            timeOfDay: '09:00',
            name: '   ',
        )->execute();

        $this->assertEquals("Birthday — {$reminder->remindable->name}", $reminder->fresh()->name);
    }

    #[Test]
    public function it_forgets_an_interval_a_rule_that_fires_once_can_never_use(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $reminder = $this->ruleOf($user);
        $reminder->fieldValue->update(['value_date' => now()->addMonth()->toDateString()]);

        new UpdateReminder(
            user: $user,
            reminder: $reminder->refresh(),
            cadence: ReminderCadenceEnum::Once,
            timeOfDay: '09:00',
            frequencyInterval: 5,
        )->execute();

        $this->assertEquals(1, $reminder->fresh()->frequency_interval);
    }

    #[Test]
    public function it_refuses_to_make_a_reminder_sent_once_on_a_date_already_gone(): void
    {
        Queue::fake();

        $user = User::factory()->create();

        try {
            new UpdateReminder(
                user: $user,
                reminder: $this->ruleOf($user),
                cadence: ReminderCadenceEnum::Once,
                timeOfDay: '09:00',
            )->execute();

            $this->fail('The reminder should have been refused.');
        } catch (ReminderIsNotValid $e) {
            $this->assertSame('cadence', $e->field);
        }
    }

    #[Test]
    public function it_writes_nothing_to_the_journal_when_nothing_changes(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $reminder = $this->ruleOf($user);

        new UpdateReminder(
            user: $user,
            reminder: $reminder,
            cadence: $reminder->cadence,
            timeOfDay: '09:00',
            name: $reminder->name,
        )->execute();

        Queue::assertNotPushed(LogUserAction::class);
    }

    #[Test]
    public function it_refuses_a_monthly_rhythm_on_a_date_in_another_calendar(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $reminder = $this->ruleOf($user);
        $reminder->fieldValue->update(['calendar_system' => CalendarSystemEnum::Persian, 'calendar_year' => 1362, 'calendar_month' => 11, 'calendar_day' => 14]);

        $this->expectException(ReminderIsNotValid::class);
        $this->expectExceptionMessage('Only once or yearly for a date in this calendar.');

        new UpdateReminder(
            user: $user,
            reminder: $reminder->refresh(),
            cadence: ReminderCadenceEnum::Monthly,
            timeOfDay: '09:00',
        )->execute();
    }

    #[Test]
    public function it_refuses_a_zone_the_product_does_not_know(): void
    {
        Queue::fake();

        $user = User::factory()->create();

        $this->expectException(ReminderIsNotValid::class);

        new UpdateReminder(
            user: $user,
            reminder: $this->ruleOf($user),
            cadence: ReminderCadenceEnum::Yearly,
            timeOfDay: '09:00',
            timezone: 'Middle/Earth',
        )->execute();
    }

    #[Test]
    public function it_refuses_a_reminder_of_another_account(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $somebodyElse = User::factory()->create();

        $this->expectException(ModelNotFoundException::class);

        new UpdateReminder(
            user: $user,
            reminder: $this->ruleOf($somebodyElse),
            cadence: ReminderCadenceEnum::Yearly,
            timeOfDay: '09:00',
        )->execute();
    }

    #[Test]
    public function it_moves_the_first_date_of_a_manual_reminder_and_replaces_what_was_ahead(): void
    {
        Queue::fake();
        CarbonImmutable::setTestNow('2027-05-01 06:00:00');

        $user = User::factory()->create();
        $contact = Contact::factory()->create(['account_id' => $user->account_id, 'first_name' => 'Jim']);
        $reminder = Reminder::factory()->manual($contact, '2027-05-10')->once()->create(['timezone' => 'UTC']);
        new GenerateReminderOccurrences(reminder: $reminder)->execute();

        new UpdateReminder(
            user: $user,
            reminder: $reminder->refresh(),
            cadence: ReminderCadenceEnum::Once,
            timeOfDay: '09:00',
            name: 'Ask Jim about Stamford',
            startsOn: '2027-05-20',
        )->execute();

        $this->assertSame('2027-05-20', $reminder->refresh()->starts_on->format('Y-m-d'));
        $this->assertDatabaseHas('reminder_occurrences', [
            'reminder_id' => $reminder->id,
            'local_date' => '2027-05-10',
            'cancelled_reason' => ReminderOccurrenceCancelledReasonEnum::RuleChanged->value,
        ]);
        $this->assertDatabaseHas('reminder_occurrences', [
            'reminder_id' => $reminder->id,
            'local_date' => '2027-05-20',
            'cancelled_at' => null,
        ]);
    }

    #[Test]
    public function it_updates_a_reminder_whose_group_was_force_deleted(): void
    {
        Queue::fake();
        CarbonImmutable::setTestNow('2027-05-01 06:00:00');

        $user = User::factory()->create();
        $group = Group::factory()->create(['account_id' => $user->account_id, 'name' => 'Scranton branch']);
        $reminder = Reminder::factory()->manual($group, '2027-05-10')->once()->create(['timezone' => 'UTC']);
        $group->forceDelete();

        new UpdateReminder(
            user: $user,
            reminder: $reminder->refresh(),
            cadence: ReminderCadenceEnum::Once,
            timeOfDay: '09:00',
            name: 'Ask about the branch',
        )->execute();

        $this->assertSame('Ask about the branch', $reminder->refresh()->name);
    }

    #[Test]
    public function it_refuses_to_move_the_first_date_of_a_manual_reminder_into_the_past(): void
    {
        Queue::fake();
        CarbonImmutable::setTestNow('2027-05-15 06:00:00');

        $user = User::factory()->create();
        $contact = Contact::factory()->create(['account_id' => $user->account_id, 'first_name' => 'Jim']);
        $reminder = Reminder::factory()->manual($contact, '2027-05-20')->once()->create(['timezone' => 'UTC']);

        $this->expectException(ReminderIsNotValid::class);

        new UpdateReminder(
            user: $user,
            reminder: $reminder,
            cadence: ReminderCadenceEnum::Once,
            timeOfDay: '09:00',
            name: 'Ask Jim about Stamford',
            startsOn: '2027-05-01',
        )->execute();
    }

    #[Test]
    public function it_refuses_a_first_date_for_a_reminder_reading_a_date_on_the_contact(): void
    {
        Queue::fake();

        $user = User::factory()->create();

        $this->expectException(ReminderIsNotValid::class);

        new UpdateReminder(
            user: $user,
            reminder: $this->ruleOf($user),
            cadence: ReminderCadenceEnum::Yearly,
            timeOfDay: '09:00',
            startsOn: '2027-05-20',
        )->execute();
    }

    #[Test]
    public function it_changes_who_receives_a_reminder_about_a_task(): void
    {
        Queue::fake();

        $angela = User::factory()->create();
        $dwight = User::factory()->create();
        $this->app->instance(VaultPeople::class, new SharedVaultPeople($angela, $dwight));
        $task = Task::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $angela->account_id])->id]);
        $reminder = Reminder::factory()->manual($task, now()->addMonth()->toDateString())->once()->create();
        $reminder->recipients()->attach($angela);
        $update = fn (?array $recipients, ?bool $notifiesAssignees): Reminder => new UpdateReminder(
            user: $angela,
            reminder: $reminder,
            cadence: $reminder->cadence,
            timeOfDay: $reminder->time_of_day,
            name: $reminder->name,
            recipients: $recipients,
            notifiesAssignees: $notifiesAssignees,
        )->execute();

        $update(null, null);
        Queue::assertNothingPushed();
        $this->assertSame([$angela->id], $reminder->recipients()->pluck('users.id')->all());

        $update([$dwight->id], null);
        $this->assertSame([$dwight->id], $reminder->recipients()->pluck('users.id')->all());
        Queue::assertPushed(LogUserAction::class, fn (LogUserAction $job): bool => $job->action === UserActionEnum::TaskReminderUpdate && $job->parameters === null);

        $update([], true);
        $this->assertSame(0, $reminder->recipients()->count());
        $this->assertTrue($reminder->refresh()->notifies_assignees);

        $this->expectException(ReminderIsNotValid::class);

        $update(null, false);
    }

    private function ruleOf(User $user): Reminder
    {
        $contact = Contact::factory()->create(['account_id' => $user->account_id]);
        $field = Field::factory()->recurringDate()->create(['account_id' => $user->account_id]);
        $value = FieldValue::factory()->create([
            'valuable_type' => Contact::class,
            'valuable_id' => $contact->id,
            'account_id' => $contact->account_id,
            'vault_id' => $contact->vault_id,
            'field_id' => $field->id,
            'value_string' => null,
            'value_date' => '1984-02-03',
        ]);

        return Reminder::factory()->for($value, 'fieldValue')->create([
            'account_id' => $contact->account_id,
            'vault_id' => $contact->vault_id,
            'remindable_type' => Contact::class,
            'remindable_id' => $contact->id,
            'field_id' => $field->id,
            'timezone' => 'Europe/Paris',
        ]);
    }
}
