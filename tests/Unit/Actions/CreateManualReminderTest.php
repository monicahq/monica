<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\CreateManualReminder;
use App\Enums\ReminderCadenceEnum;
use App\Enums\ReminderSourceEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\ReminderIsNotValid;
use App\Helpers\VaultPeople;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\Group;
use App\Models\Reminder;
use App\Models\Task;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Helpers\SharedVaultPeople;
use Tests\TestCase;

final class CreateManualReminderTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_writes_a_reminder_with_its_own_date_and_its_first_deadline(): void
    {
        Queue::fake();
        CarbonImmutable::setTestNow('2027-05-01 06:00:00');

        $user = User::factory()->create(['timezone' => 'America/New_York']);
        $contact = $this->contactOf($user);

        $reminder = new CreateManualReminder(
            user: $user,
            record: $contact,
            name: 'Ask Jim about Stamford',
            startsOn: '2027-05-20',
            cadence: ReminderCadenceEnum::Monthly,
            timeOfDay: '09:00',
        )->execute();

        $this->assertInstanceOf(Reminder::class, $reminder);
        $this->assertDatabaseHas('reminders', [
            'id' => $reminder->id,
            'account_id' => $user->account_id,
            'vault_id' => $contact->vault_id,
            'remindable_type' => Contact::class,
            'remindable_id' => $contact->id,
            'field_id' => null,
            'field_value_id' => null,
            'name' => 'Ask Jim about Stamford',
            'source' => ReminderSourceEnum::Manual->value,
            'cadence' => ReminderCadenceEnum::Monthly->value,
            'timezone' => 'America/New_York',
            'is_active' => true,
        ]);
        $this->assertSame('2027-05-20', $reminder->starts_on->format('Y-m-d'));
        $this->assertDatabaseHas('reminder_occurrences', [
            'reminder_id' => $reminder->id,
            'local_date' => '2027-05-20',
        ]);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::ReminderCreation
                && $job->account->id === $user->account_id
                && $job->isAbout($reminder)
                && $job->parameters === ['label' => 'Ask Jim about Stamford', 'name' => $contact->name],
        );
    }

    #[Test]
    public function it_accepts_a_one_off_today_while_its_hour_is_still_ahead(): void
    {
        Queue::fake();
        CarbonImmutable::setTestNow('2027-05-12 06:00:00');

        $user = User::factory()->create(['timezone' => 'UTC']);

        $reminder = new CreateManualReminder(
            user: $user,
            record: $this->contactOf($user),
            name: 'Ask Jim about Stamford',
            startsOn: '2027-05-12',
            cadence: ReminderCadenceEnum::Once,
            timeOfDay: '09:00',
        )->execute();

        $this->assertDatabaseHas('reminder_occurrences', ['reminder_id' => $reminder->id, 'local_date' => '2027-05-12']);
    }

    #[Test]
    public function it_refuses_a_one_off_today_whose_hour_has_already_passed(): void
    {
        Queue::fake();
        CarbonImmutable::setTestNow('2027-05-12 15:00:00');

        $user = User::factory()->create(['timezone' => 'UTC']);

        $this->expectException(ReminderIsNotValid::class);

        new CreateManualReminder(
            user: $user,
            record: $this->contactOf($user),
            name: 'Ask Jim about Stamford',
            startsOn: '2027-05-12',
            cadence: ReminderCadenceEnum::Once,
            timeOfDay: '09:00',
        )->execute();
    }

    #[Test]
    public function it_starts_a_recurring_reminder_created_late_today_at_its_next_date(): void
    {
        Queue::fake();
        CarbonImmutable::setTestNow('2027-05-12 15:00:00');

        $user = User::factory()->create(['timezone' => 'UTC']);

        $reminder = new CreateManualReminder(
            user: $user,
            record: $this->contactOf($user),
            name: 'Ask Jim about Stamford',
            startsOn: '2027-05-12',
            cadence: ReminderCadenceEnum::Weekly,
            timeOfDay: '09:00',
        )->execute();

        $this->assertDatabaseMissing('reminder_occurrences', ['reminder_id' => $reminder->id, 'local_date' => '2027-05-12']);
        $this->assertDatabaseHas('reminder_occurrences', ['reminder_id' => $reminder->id, 'local_date' => '2027-05-19']);
    }

    #[Test]
    public function it_refuses_a_start_in_the_past(): void
    {
        Queue::fake();
        CarbonImmutable::setTestNow('2027-05-12 06:00:00');

        $user = User::factory()->create(['timezone' => 'UTC']);

        $this->expectException(ReminderIsNotValid::class);

        new CreateManualReminder(
            user: $user,
            record: $this->contactOf($user),
            name: 'Ask Jim about Stamford',
            startsOn: '2027-05-11',
            cadence: ReminderCadenceEnum::Yearly,
            timeOfDay: '09:00',
        )->execute();
    }

    #[Test]
    public function it_refuses_a_reminder_that_says_nothing(): void
    {
        Queue::fake();
        CarbonImmutable::setTestNow('2027-05-12 06:00:00');

        $user = User::factory()->create(['timezone' => 'UTC']);

        $this->expectException(ReminderIsNotValid::class);

        new CreateManualReminder(
            user: $user,
            record: $this->contactOf($user),
            name: '   ',
            startsOn: '2027-05-20',
            cadence: ReminderCadenceEnum::Yearly,
            timeOfDay: '09:00',
        )->execute();
    }

    #[Test]
    public function it_refuses_a_contact_who_is_archived(): void
    {
        Queue::fake();
        CarbonImmutable::setTestNow('2027-05-12 06:00:00');

        $user = User::factory()->create(['timezone' => 'UTC']);
        $contact = $this->contactOf($user);
        $contact->update(['is_archived' => true]);

        $this->expectException(ReminderIsNotValid::class);

        new CreateManualReminder(
            user: $user,
            record: $contact,
            name: 'Ask Jim about Stamford',
            startsOn: '2027-05-20',
            cadence: ReminderCadenceEnum::Yearly,
            timeOfDay: '09:00',
        )->execute();
    }

    #[Test]
    public function it_refuses_a_contact_of_another_account(): void
    {
        Queue::fake();
        CarbonImmutable::setTestNow('2027-05-12 06:00:00');

        $user = User::factory()->create(['timezone' => 'UTC']);
        $somebodyElse = User::factory()->create();

        $this->expectException(ModelNotFoundException::class);

        new CreateManualReminder(
            user: $user,
            record: $this->contactOf($somebodyElse),
            name: 'Ask Jim about Stamford',
            startsOn: '2027-05-20',
            cadence: ReminderCadenceEnum::Yearly,
            timeOfDay: '09:00',
        )->execute();
    }

    #[Test]
    public function it_writes_a_reminder_about_a_group(): void
    {
        Queue::fake();
        CarbonImmutable::setTestNow('2027-05-01 06:00:00');

        $user = User::factory()->create(['timezone' => 'America/New_York']);
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $group = Group::factory()->create(['vault_id' => $vault->id, 'name' => 'Party planning committee']);

        $reminder = new CreateManualReminder(
            user: $user,
            record: $group,
            name: 'Plan the Christmas party',
            startsOn: '2027-05-20',
            cadence: ReminderCadenceEnum::Yearly,
            timeOfDay: '09:00',
        )->execute();

        $this->assertDatabaseHas('reminders', [
            'id' => $reminder->id,
            'vault_id' => $vault->id,
            'remindable_type' => Group::class,
            'remindable_id' => $group->id,
            'source' => ReminderSourceEnum::Manual->value,
        ]);
        $this->assertDatabaseHas('reminder_occurrences', ['reminder_id' => $reminder->id, 'local_date' => '2027-05-20']);
    }

    #[Test]
    public function a_reminder_about_a_task_goes_to_its_author_and_keeps_the_title_out_of_the_journal(): void
    {
        Queue::fake();
        $this->travelTo(CarbonImmutable::parse('2027-02-01 08:00:00'));

        $angela = User::factory()->create();
        $task = Task::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $angela->account_id])->id]);

        $reminder = new CreateManualReminder(
            user: $angela,
            record: $task,
            name: 'Order the cake',
            startsOn: '2027-02-10',
            cadence: ReminderCadenceEnum::Once,
            timeOfDay: '09:00',
        )->execute();

        $this->assertTrue($reminder->remindable->is($task));
        $this->assertSame([$angela->id], $reminder->recipients->pluck('id')->all());
        $this->assertFalse($reminder->notifies_assignees);
        $this->assertSame(1, $reminder->occurrences()->count());

        Queue::assertPushedOn('low', LogUserAction::class, fn (LogUserAction $job): bool => $job->action === UserActionEnum::TaskReminderCreation && $job->parameters === null);
    }

    #[Test]
    public function a_reminder_about_a_task_names_people_or_its_assignees_and_never_nobody(): void
    {
        Queue::fake();
        $this->travelTo(CarbonImmutable::parse('2027-02-01 08:00:00'));

        $angela = User::factory()->create();
        $dwight = User::factory()->create();
        $this->app->instance(VaultPeople::class, new SharedVaultPeople($angela, $dwight));
        $task = Task::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $angela->account_id])->id]);
        $create = fn (?array $recipients, bool $notifiesAssignees): Reminder => new CreateManualReminder(
            user: $angela,
            record: $task,
            name: 'Order the cake',
            startsOn: '2027-02-10',
            cadence: ReminderCadenceEnum::Once,
            timeOfDay: '09:00',
            recipients: $recipients,
            notifiesAssignees: $notifiesAssignees,
        )->execute();

        $this->assertSame([], $create(null, true)->recipients->pluck('id')->all());
        $this->assertSame([$dwight->id], $create([$dwight->id, $dwight->id], false)->recipients->pluck('id')->all());

        try {
            $create([], false);
            $this->fail('A reminder was written for nobody.');
        } catch (ReminderIsNotValid $e) {
            $this->assertSame('recipients', $e->field);
        }

        $this->expectException(ValidationException::class);

        $create([User::factory()->create()->id], false);
    }

    #[Test]
    public function it_refuses_a_task_that_is_closed(): void
    {
        $angela = User::factory()->create();
        $task = Task::factory()->cancelled()->create(['vault_id' => Vault::factory()->create(['account_id' => $angela->account_id])->id]);

        $this->expectException(ReminderIsNotValid::class);

        new CreateManualReminder(
            user: $angela,
            record: $task,
            name: 'Order the cake',
            startsOn: now()->addMonth()->toDateString(),
            cadence: ReminderCadenceEnum::Once,
            timeOfDay: '09:00',
        )->execute();
    }

    private function contactOf(User $user): Contact
    {
        return Contact::factory()->create(['account_id' => $user->account_id, 'first_name' => 'Jim', 'last_name' => 'Halpert']);
    }
}
