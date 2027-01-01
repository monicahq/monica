<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\SetTaskAssignees;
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

final class SetTaskAssigneesTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_replaces_everybody_and_keeps_the_trace_of_who_stays(): void
    {
        Queue::fake();

        $phyllis = User::factory()->create();
        $bob = User::factory()->create();
        $this->app->instance(VaultPeople::class, new SharedVaultPeople($phyllis, $bob));
        $vault = Vault::factory()->create(['account_id' => $phyllis->account_id]);
        $creed = User::factory()->create();
        $task = Task::factory()->create(['vault_id' => $vault->id]);
        TaskAssignment::factory()->create(['task_id' => $task->id, 'user_id' => $phyllis->id, 'assigned_by_user_id' => $bob->id]);
        TaskAssignment::factory()->create(['task_id' => $task->id, 'user_id' => $creed->id]);

        new SetTaskAssignees(user: $phyllis, task: $task, assignees: [$phyllis->id, $bob->id])->execute();

        $this->assertEqualsCanonicalizing(
            [[$phyllis->id, $bob->id], [$bob->id, $phyllis->id]],
            $task->assignments()->get()->map(fn (TaskAssignment $assignment): array => [$assignment->user_id, $assignment->assigned_by_user_id])->all(),
        );

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::TaskAssigneesUpdate
                && $job->parameters === null
                && $job->isAbout($task),
        );

        new SetTaskAssignees(user: $phyllis, task: $task, assignees: [$bob->id, $phyllis->id])->execute();

        Queue::assertPushed(LogUserAction::class, 1);
    }

    #[Test]
    public function an_empty_list_leaves_nobody_and_a_refusal_changes_nothing(): void
    {
        Queue::fake();

        $phyllis = User::factory()->create();
        $bob = User::factory()->create();
        $this->app->instance(VaultPeople::class, new SharedVaultPeople($phyllis, $bob));
        $vault = Vault::factory()->create(['account_id' => $phyllis->account_id]);
        $task = Task::factory()->create(['vault_id' => $vault->id]);
        TaskAssignment::factory()->create(['task_id' => $task->id, 'user_id' => $phyllis->id]);

        try {
            new SetTaskAssignees(user: $phyllis, task: $task, assignees: [User::factory()->create()->id])->execute();
            $this->fail('This person has no access.');
        } catch (ValidationException) {
            $this->assertSame(1, $task->assignments()->count());
        }

        new SetTaskAssignees(user: $phyllis, task: $task, assignees: [])->execute();

        $this->assertSame(0, $task->assignments()->count());
    }

    #[Test]
    public function a_task_of_another_account_is_not_found(): void
    {
        $this->expectException(ModelNotFoundException::class);

        new SetTaskAssignees(user: User::factory()->create(), task: Task::factory()->create(), assignees: [])->execute();
    }
}
