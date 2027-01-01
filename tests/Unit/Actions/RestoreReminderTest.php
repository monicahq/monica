<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\CompleteTask;
use App\Actions\DestroyReminder;
use App\Actions\ReopenTask;
use App\Actions\RestoreReminder;
use App\Enums\ReminderInactiveReasonEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\CannotRestoreFromTheTrash;
use App\Jobs\LogUserAction;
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

final class RestoreReminderTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_brings_it_back_from_the_trash(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $group = Group::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $reminder = Reminder::factory()->manual($group, '2027-12-01')->create(['deleted_at' => now()]);

        new RestoreReminder(user: $user, vault: $vault, reminder: $reminder)->execute();

        $this->assertNotSoftDeleted($reminder);

        Queue::assertPushedOn('low', LogUserAction::class, fn (LogUserAction $job): bool => $job->action === UserActionEnum::ReminderRestoration);
    }

    #[Test]
    public function it_refuses_a_record_of_another_vault(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $group = Group::factory()->create(['account_id' => $user->account_id]);
        $reminder = Reminder::factory()->manual($group, '2027-12-01')->create(['deleted_at' => now()]);

        $this->expectException(ModelNotFoundException::class);

        new RestoreReminder(user: $user, vault: $vault, reminder: $reminder)->execute();
    }

    #[Test]
    public function it_refuses_a_reminder_on_a_date_that_was_given_another_one(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $reminder = Reminder::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'deleted_at' => now()]);
        Reminder::factory()->create(['field_value_id' => $reminder->field_value_id, 'account_id' => $user->account_id, 'vault_id' => $vault->id]);

        try {
            new RestoreReminder(user: $user, vault: $vault, reminder: $reminder)->execute();
            $this->fail('A second reminder was restored on the same date.');
        } catch (CannotRestoreFromTheTrash $e) {
            $this->assertSame('There is already a reminder on this date.', $e->getMessage());
        }

        $this->assertSoftDeleted($reminder);
    }

    #[Test]
    public function a_reminder_restored_about_a_closed_task_waits_for_it_to_be_reopened(): void
    {
        Queue::fake();

        $angela = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $angela->account_id]);
        $task = Task::factory()->create(['vault_id' => $vault->id]);
        $reminder = Reminder::factory()->manual($task, now()->addDays(10)->toDateString())->once()->create();

        new DestroyReminder(user: $angela, reminder: $reminder)->execute();
        new CompleteTask(user: $angela, task: $task)->execute();
        new RestoreReminder(user: $angela, vault: $vault, reminder: $reminder->refresh())->execute();

        $this->assertFalse($reminder->refresh()->is_active);
        $this->assertSame(ReminderInactiveReasonEnum::TaskClosed, $reminder->inactive_reason);
        $this->assertSame(0, $reminder->occurrences()->active()->count());

        new ReopenTask(user: $angela, task: $task)->execute();

        $this->assertTrue($reminder->refresh()->is_active);
        $this->assertSame(1, $reminder->occurrences()->active()->count());
    }

    #[Test]
    public function a_reminder_deleted_while_its_task_was_closed_comes_back_with_the_reopened_task(): void
    {
        Queue::fake();

        $angela = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $angela->account_id]);
        $task = Task::factory()->create(['vault_id' => $vault->id]);
        $reminder = Reminder::factory()->manual($task, now()->addDays(10)->toDateString())->once()->create();

        new CompleteTask(user: $angela, task: $task)->execute();
        new DestroyReminder(user: $angela, reminder: $reminder->refresh())->execute();
        new ReopenTask(user: $angela, task: $task)->execute();
        new RestoreReminder(user: $angela, vault: $vault, reminder: $reminder->refresh())->execute();

        $this->assertTrue($reminder->refresh()->is_active);
        $this->assertSame(1, $reminder->occurrences()->active()->count());
    }
}
