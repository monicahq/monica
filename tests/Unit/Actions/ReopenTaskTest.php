<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\ReopenTask;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Task;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

final class ReopenTaskTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    #[TestWith(['completed'])]
    #[TestWith(['cancelled'])]
    public function it_forgets_who_closed_it(string $status): void
    {
        Queue::fake();

        $oscar = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $oscar->account_id]);
        $task = Task::factory()->create([
            'vault_id' => $vault->id,
            'status' => $status,
            "{$status}_by_user_id" => $oscar->id,
            "{$status}_at" => now(),
        ]);

        new ReopenTask(user: $oscar, task: $task)->execute();

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => 'pending',
            'completed_by_user_id' => null,
            'completed_at' => null,
            'cancelled_by_user_id' => null,
            'cancelled_at' => null,
        ]);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::TaskReopening
                && $job->parameters === null
                && $job->isAbout($task),
        );
    }

    #[Test]
    public function a_pending_task_is_refused(): void
    {
        $oscar = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $oscar->account_id]);

        $this->expectException(ValidationException::class);

        new ReopenTask(user: $oscar, task: Task::factory()->create(['vault_id' => $vault->id]))->execute();
    }

    #[Test]
    public function a_task_of_another_account_is_not_found(): void
    {
        $this->expectException(ModelNotFoundException::class);

        new ReopenTask(user: User::factory()->create(), task: Task::factory()->create())->execute();
    }
}
