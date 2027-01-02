<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\CancelTask;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\LifeEvent;
use App\Models\Notification;
use App\Models\Reminder;
use App\Models\ReminderOccurrence;
use App\Models\Task;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class CancelTaskTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_says_who_and_when(): void
    {
        Queue::fake();
        $this->travelTo(CarbonImmutable::parse('2027-02-10 10:00:00'));

        $oscar = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $oscar->account_id]);
        $task = Task::factory()->create(['vault_id' => $vault->id]);

        new CancelTask(user: $oscar, task: $task)->execute();

        $task->refresh();
        $this->assertSame('cancelled', $task->status->value);
        $this->assertSame($oscar->id, $task->cancelled_by_user_id);
        $this->assertSame('2027-02-10 10:00:00', $task->cancelled_at?->toDateTimeString());
        $this->assertSame(0, LifeEvent::query()->count());

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::TaskCancellation
                && $job->parameters === null
                && $job->isAbout($task),
        );
    }

    #[Test]
    public function asked_twice_it_keeps_the_first_person_and_moment(): void
    {
        Queue::fake();

        $oscar = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $oscar->account_id]);
        $task = Task::factory()->cancelled()->create(['vault_id' => $vault->id, 'cancelled_at' => '2027-01-05 08:00:00']);

        new CancelTask(user: $oscar, task: $task)->execute();

        $task->refresh();
        $this->assertNull($task->cancelled_by_user_id);
        $this->assertSame('2027-01-05 08:00:00', $task->cancelled_at?->toDateTimeString());
        Queue::assertNothingPushed();
    }

    #[Test]
    public function a_completed_task_has_to_be_reopened_first(): void
    {
        $oscar = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $oscar->account_id]);
        $task = Task::factory()->completed()->create(['vault_id' => $vault->id]);

        try {
            new CancelTask(user: $oscar, task: $task)->execute();
            $this->fail('The task is completed.');
        } catch (ValidationException) {
            $this->assertSame('completed', $task->refresh()->status->value);
            $this->assertNull($task->cancelled_at);
        }
    }

    #[Test]
    public function a_task_of_another_account_is_not_found(): void
    {
        $this->expectException(ModelNotFoundException::class);

        new CancelTask(user: User::factory()->create(), task: Task::factory()->create())->execute();
    }

    #[Test]
    public function a_notification_already_waiting_is_abandoned(): void
    {
        Queue::fake();

        $angela = User::factory()->create();
        $task = Task::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $angela->account_id])->id]);
        $reminder = Reminder::factory()->manual($task, '2027-01-01')->create();
        $occurrence = ReminderOccurrence::factory()->today()->create(['reminder_id' => $reminder->id]);
        $waiting = Notification::factory()->create(['account_id' => $angela->account_id, 'user_id' => $angela->id, 'notifiable_id' => $occurrence->id]);

        new CancelTask(user: $angela, task: $task)->execute();

        $this->assertFalse($reminder->refresh()->is_active);
        $this->assertSame('task_closed', $occurrence->refresh()->cancelled_reason?->value);
        $this->assertNotNull($waiting->refresh()->failed_at);
    }
}
