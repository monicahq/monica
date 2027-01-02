<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\DestroyReminder;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\Group;
use App\Models\Reminder;
use App\Models\Task;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class DestroyReminderTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_takes_the_reminder_away_and_keeps_it_restorable(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $reminder = $this->ruleOf($user);

        new DestroyReminder(user: $user, reminder: $reminder)->execute();

        $this->assertSoftDeleted($reminder);
        $this->assertEquals(1, Reminder::query()->withTrashed()->count());

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::ReminderRemoval
                && $job->account->id === $user->account_id
                && $job->vault->id === $reminder->vault_id
                && $job->parameters === ['label' => 'Birthday', 'name' => $reminder->remindable->name],
        );
    }

    #[Test]
    public function it_leaves_the_date_it_read_exactly_where_it_was(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $reminder = $this->ruleOf($user);
        $value = $reminder->fieldValue;

        new DestroyReminder(user: $user, reminder: $reminder)->execute();

        $this->assertDatabaseHas('field_values', [
            'id' => $value->id,
            'value_date' => '1984-02-03 00:00:00',
        ]);
    }

    #[Test]
    public function it_leaves_the_date_free_to_carry_a_new_reminder(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $reminder = $this->ruleOf($user);

        new DestroyReminder(user: $user, reminder: $reminder)->execute();

        $this->assertFalse($reminder->fieldValue->reminder()->exists());
    }

    #[Test]
    public function it_destroys_a_reminder_whose_group_was_force_deleted(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $group = Group::factory()->create(['account_id' => $user->account_id, 'name' => 'Scranton branch']);
        $reminder = Reminder::factory()->manual($group, '2027-05-10')->create();
        $group->forceDelete();

        new DestroyReminder(user: $user, reminder: $reminder->refresh())->execute();

        $this->assertSoftDeleted($reminder);
    }

    #[Test]
    public function it_refuses_a_reminder_of_another_account(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $somebodyElse = User::factory()->create();

        $this->expectException(ModelNotFoundException::class);

        new DestroyReminder(user: $user, reminder: $this->ruleOf($somebodyElse))->execute();
    }

    #[Test]
    public function it_keeps_the_title_of_a_task_out_of_the_journal(): void
    {
        Queue::fake();

        $angela = User::factory()->create();
        $task = Task::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $angela->account_id])->id]);
        $reminder = Reminder::factory()->manual($task, '2027-12-01')->create();

        new DestroyReminder(user: $angela, reminder: $reminder)->execute();

        $this->assertSoftDeleted($reminder);
        Queue::assertPushedOn('low', LogUserAction::class, fn (LogUserAction $job): bool => $job->action === UserActionEnum::TaskReminderRemoval && $job->parameters === null);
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
        ]);
    }
}
