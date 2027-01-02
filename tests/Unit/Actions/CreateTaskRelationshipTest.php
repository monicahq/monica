<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\CreateTaskRelationship;
use App\Enums\TaskRelationshipTypeEnum;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Task;
use App\Models\TaskRelationship;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class CreateTaskRelationshipTest extends TestCase
{
    use RefreshDatabase;

    private User $oscar;

    private Vault $vault;

    protected function setUp(): void
    {
        parent::setUp();

        Queue::fake();
        $this->oscar = User::factory()->create();
        $this->vault = Vault::factory()->create(['account_id' => $this->oscar->account_id]);
    }

    #[Test]
    public function blocked_by_is_stored_from_the_task_that_comes_first(): void
    {
        $quotes = $this->task();
        $roofer = $this->task();

        $relationship = $this->relate($roofer, $quotes, TaskRelationshipTypeEnum::BlockedBy);

        $this->assertDatabaseHas('task_relationships', [
            'id' => $relationship->id,
            'task_id' => $quotes->id,
            'related_task_id' => $roofer->id,
            'type' => 'blocks',
            'created_by_user_id' => $this->oscar->id,
        ]);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::TaskRelationshipCreation
                && $job->parameters === null
                && $job->isAbout($roofer),
        );
    }

    #[Test]
    public function asking_twice_from_either_side_changes_nothing(): void
    {
        $quotes = $this->task();
        $roofer = $this->task();

        $related = $this->relate($roofer, $quotes, TaskRelationshipTypeEnum::RelatesTo);
        $blocking = $this->relate($quotes, $roofer, TaskRelationshipTypeEnum::Blocks);

        $this->assertSame($quotes->id, $related->task_id);
        $this->assertSame($related->id, $this->relate($quotes, $roofer, TaskRelationshipTypeEnum::RelatesTo)->id);
        $this->assertSame($blocking->id, $this->relate($roofer, $quotes, TaskRelationshipTypeEnum::BlockedBy)->id);
        $this->assertSame(2, TaskRelationship::query()->count());
        Queue::assertPushed(LogUserAction::class, 2);
    }

    #[Test]
    public function two_tasks_cannot_wait_for_each_other(): void
    {
        $quotes = $this->task();
        $roofer = $this->task();
        $this->relate($quotes, $roofer, TaskRelationshipTypeEnum::Blocks);

        $this->assertRefused($quotes, $roofer, TaskRelationshipTypeEnum::BlockedBy);
    }

    #[Test]
    public function a_longer_circle_is_refused_and_leaves_nothing_behind(): void
    {
        $quotes = $this->task();
        $roofer = $this->task();
        $deposit = $this->task();
        $this->relate($quotes, $roofer, TaskRelationshipTypeEnum::Blocks);
        $this->relate($roofer, $deposit, TaskRelationshipTypeEnum::Blocks);

        $this->assertRefused($deposit, $quotes, TaskRelationshipTypeEnum::Blocks);
    }

    #[Test]
    public function two_ways_to_the_same_task_are_not_a_circle(): void
    {
        [$a, $b, $c, $d] = [$this->task(), $this->task(), $this->task(), $this->task()];
        $this->relate($a, $b, TaskRelationshipTypeEnum::Blocks);
        $this->relate($a, $c, TaskRelationshipTypeEnum::Blocks);
        $this->relate($b, $d, TaskRelationshipTypeEnum::Blocks);

        $this->relate($c, $d, TaskRelationshipTypeEnum::Blocks);

        $this->assertSame(4, TaskRelationship::query()->count());
    }

    #[Test]
    public function tasks_only_related_never_form_a_circle(): void
    {
        [$a, $b, $c] = [$this->task(), $this->task(), $this->task()];
        $this->relate($a, $b, TaskRelationshipTypeEnum::RelatesTo);
        $this->relate($b, $c, TaskRelationshipTypeEnum::RelatesTo);

        $this->relate($c, $a, TaskRelationshipTypeEnum::RelatesTo);

        $this->assertSame(3, TaskRelationship::query()->count());
    }

    #[Test]
    public function a_task_is_not_related_to_itself(): void
    {
        $quotes = $this->task();

        $this->expectException(ValidationException::class);

        $this->relate($quotes, $quotes, TaskRelationshipTypeEnum::RelatesTo);
    }

    #[Test]
    public function a_task_of_another_vault_is_not_found(): void
    {
        $elsewhere = Task::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $this->oscar->account_id])->id]);

        $this->expectException(ModelNotFoundException::class);

        $this->relate($this->task(), $elsewhere, TaskRelationshipTypeEnum::Blocks);
    }

    #[Test]
    public function a_task_of_another_account_is_not_found(): void
    {
        $theirs = Task::factory()->create();

        $this->expectException(ModelNotFoundException::class);

        $this->relate($theirs, Task::factory()->create(['vault_id' => $theirs->vault_id]), TaskRelationshipTypeEnum::Blocks);
    }

    private function task(): Task
    {
        return Task::factory()->create(['vault_id' => $this->vault->id]);
    }

    private function relate(Task $task, Task $other, TaskRelationshipTypeEnum $type): TaskRelationship
    {
        return new CreateTaskRelationship(user: $this->oscar, task: $task, relatedTask: $other, type: $type)->execute();
    }

    private function assertRefused(Task $task, Task $other, TaskRelationshipTypeEnum $type): void
    {
        $before = TaskRelationship::query()->count();

        try {
            $this->relate($task, $other, $type);
            $this->fail('These tasks would wait for one another.');
        } catch (ValidationException $e) {
            $this->assertSame(['related_task' => ['These tasks would end up waiting for one another.']], $e->errors());
            $this->assertSame($before, TaskRelationship::query()->count());
        }
    }
}
