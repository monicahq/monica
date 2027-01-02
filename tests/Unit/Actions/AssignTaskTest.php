<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\AssignTask;
use App\Enums\UserActionEnum;
use App\Helpers\VaultPeople;
use App\Jobs\LogUserAction;
use App\Models\Task;
use App\Models\TaskAssignment;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Helpers\SharedVaultPeople;
use Tests\TestCase;

final class AssignTaskTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_adds_people_to_a_task_even_a_completed_one(): void
    {
        Queue::fake();

        $phyllis = User::factory()->create();
        $bob = User::factory()->create();
        $this->app->instance(VaultPeople::class, new SharedVaultPeople($phyllis, $bob));
        $vault = Vault::factory()->create(['account_id' => $phyllis->account_id]);
        $task = Task::factory()->completed()->create(['vault_id' => $vault->id]);
        TaskAssignment::factory()->create(['task_id' => $task->id, 'user_id' => $phyllis->id, 'assigned_by_user_id' => null]);

        new AssignTask(user: $phyllis, task: $task, assignees: [$phyllis->id, $bob->id])->execute();

        $this->assertDatabaseHas('task_assignments', ['task_id' => $task->id, 'user_id' => $phyllis->id, 'assigned_by_user_id' => null]);
        $this->assertDatabaseHas('task_assignments', ['task_id' => $task->id, 'user_id' => $bob->id, 'assigned_by_user_id' => $phyllis->id]);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::TaskAssigneesUpdate
                && $job->parameters === null
                && $job->isAbout($task),
        );

        new AssignTask(user: $phyllis, task: $task, assignees: [$bob->id])->execute();

        $this->assertSame(2, $task->assignments()->count());
        Queue::assertPushed(LogUserAction::class, 1);
    }

    #[Test]
    public function one_person_refused_adds_nobody(): void
    {
        Queue::fake();

        $phyllis = User::factory()->create();
        $bob = User::factory()->create();
        $this->app->instance(VaultPeople::class, new SharedVaultPeople($phyllis, $bob));
        $vault = Vault::factory()->create(['account_id' => $phyllis->account_id]);
        $task = Task::factory()->create(['vault_id' => $vault->id]);

        try {
            new AssignTask(user: $phyllis, task: $task, assignees: [$bob->id, User::factory()->create()->id])->execute();
            $this->fail('The second person has no access.');
        } catch (ValidationException) {
            $this->assertSame(0, $task->assignments()->count());
        }
    }

    #[Test]
    public function a_task_of_another_account_is_not_found(): void
    {
        $this->expectException(ModelNotFoundException::class);

        new AssignTask(user: User::factory()->create(), task: Task::factory()->create(), assignees: [])->execute();
    }
}
