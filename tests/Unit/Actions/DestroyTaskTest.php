<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\DestroyTask;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\IntegrationCall;
use App\Models\Notification;
use App\Models\Reminder;
use App\Models\ReminderOccurrence;
use App\Models\Task;
use App\Models\TaskAssignment;
use App\Models\TaskLink;
use App\Models\TaskRelationship;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class DestroyTaskTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_deletes_the_task_and_keeps_what_it_pointed_at(): void
    {
        Queue::fake();

        $oscar = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $oscar->account_id]);
        $task = Task::factory()->create(['vault_id' => $vault->id]);
        $assignment = TaskAssignment::factory()->create(['task_id' => $task->id, 'user_id' => $oscar->id]);
        $link = TaskLink::factory()->create(['task_id' => $task->id]);
        $relationship = TaskRelationship::factory()->create(['related_task_id' => $task->id, 'task_id' => Task::factory()->create(['vault_id' => $vault->id])->id]);

        new DestroyTask(user: $oscar, task: $task)->execute();

        $this->assertModelMissing($task);
        $this->assertModelMissing($assignment);
        $this->assertModelMissing($link);
        $this->assertModelMissing($relationship);
        $this->assertSame(1, Contact::query()->count());
        $this->assertModelExists($relationship->task);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::TaskDeletion
                && $job->parameters === null
                && $job->isAbout($task),
        );
    }

    #[Test]
    public function a_task_of_another_account_is_not_found(): void
    {
        $this->expectException(ModelNotFoundException::class);

        new DestroyTask(user: User::factory()->create(), task: Task::factory()->create())->execute();
    }

    #[Test]
    public function its_reminders_go_with_it_even_from_the_trash(): void
    {
        Queue::fake();

        $angela = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $angela->account_id]);
        $task = Task::factory()->create(['vault_id' => $vault->id]);
        $reminder = Reminder::factory()->manual($task, '2027-12-01')->create();
        $trashed = Reminder::factory()->manual($task, '2027-12-02')->create(['deleted_at' => now()]);
        $other = Reminder::factory()->manual(Task::factory()->create(['vault_id' => $vault->id]), '2027-12-01')->create();
        $notification = Notification::factory()->sent()->create([
            'account_id' => $angela->account_id,
            'user_id' => $angela->id,
            'notifiable_id' => ReminderOccurrence::factory()->create(['reminder_id' => $reminder->id])->id,
        ]);
        $call = IntegrationCall::factory()->create(['subject_type' => $reminder->getMorphClass(), 'subject_id' => $reminder->id, 'subject_label' => 'Order the cake']);

        new DestroyTask(user: $angela, task: $task)->execute();

        $this->assertModelMissing($reminder);
        $this->assertModelMissing($trashed);
        $this->assertModelMissing($notification);
        $this->assertModelExists($other);
        $this->assertNull($call->refresh()->subject_label);
    }
}
