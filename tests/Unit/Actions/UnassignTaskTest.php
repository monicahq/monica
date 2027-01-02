<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\UnassignTask;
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
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Helpers\SharedVaultPeople;
use Tests\TestCase;

final class UnassignTaskTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_removes_one_person_and_asked_twice_changes_nothing(): void
    {
        Queue::fake();

        $phyllis = User::factory()->create();
        $bob = User::factory()->create();
        $this->app->instance(VaultPeople::class, new SharedVaultPeople($phyllis, $bob));
        $vault = Vault::factory()->create(['account_id' => $phyllis->account_id]);
        $task = Task::factory()->cancelled()->create(['vault_id' => $vault->id]);
        TaskAssignment::factory()->create(['task_id' => $task->id, 'user_id' => $phyllis->id]);
        TaskAssignment::factory()->create(['task_id' => $task->id, 'user_id' => $bob->id]);

        new UnassignTask(user: $phyllis, task: $task, person: $bob)->execute();
        new UnassignTask(user: $phyllis, task: $task, person: $bob)->execute();

        $this->assertSame([$phyllis->id], $task->assignments()->pluck('user_id')->all());
        Queue::assertPushed(LogUserAction::class, 1);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::TaskAssigneesUpdate
                && $job->parameters === null
                && $job->isAbout($task),
        );
    }

    #[Test]
    public function a_task_of_another_account_is_not_found(): void
    {
        $this->expectException(ModelNotFoundException::class);

        new UnassignTask(user: User::factory()->create(), task: Task::factory()->create(), person: User::factory()->create())->execute();
    }
}
