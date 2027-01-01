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
}
