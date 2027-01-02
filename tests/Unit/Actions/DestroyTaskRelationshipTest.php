<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\DestroyTaskRelationship;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Task;
use App\Models\TaskRelationship;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class DestroyTaskRelationshipTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_is_removed_from_either_side(): void
    {
        Queue::fake();

        $oscar = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $oscar->account_id]);
        $task = Task::factory()->create(['vault_id' => $vault->id]);
        $relationship = TaskRelationship::factory()->create(['task_id' => $task->id]);

        new DestroyTaskRelationship(user: $oscar, task: $relationship->relatedTask, relationship: $relationship)->execute();

        $this->assertModelMissing($relationship);
        $this->assertModelExists($task);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::TaskRelationshipDeletion
                && $job->parameters === null
                && $job->isAbout($relationship->relatedTask),
        );
    }

    #[Test]
    public function the_relationship_of_two_other_tasks_is_not_found(): void
    {
        $oscar = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $oscar->account_id]);

        $this->expectException(ModelNotFoundException::class);

        new DestroyTaskRelationship(user: $oscar, task: Task::factory()->create(['vault_id' => $vault->id]), relationship: TaskRelationship::factory()->create())->execute();
    }

    #[Test]
    public function a_task_of_another_account_is_not_found(): void
    {
        $this->expectException(ModelNotFoundException::class);

        new DestroyTaskRelationship(user: User::factory()->create(), task: Task::factory()->create(), relationship: TaskRelationship::factory()->create())->execute();
    }
}
