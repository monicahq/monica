<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\UnlinkTaskFromRecord;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Task;
use App\Models\TaskLink;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class UnlinkTaskFromRecordTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_removes_the_link_and_keeps_both_sides(): void
    {
        Queue::fake();

        $oscar = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $oscar->account_id]);
        $task = Task::factory()->create(['vault_id' => $vault->id]);
        $link = TaskLink::factory()->create(['task_id' => $task->id]);
        $record = $link->linkable;

        new UnlinkTaskFromRecord(user: $oscar, task: $task, link: $link)->execute();

        $this->assertModelMissing($link);
        $this->assertModelExists($task);
        $this->assertModelExists($record);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::TaskLinkDeletion
                && $job->parameters === null
                && $job->isAbout($task),
        );
    }

    #[Test]
    public function the_link_of_another_task_is_not_found(): void
    {
        $oscar = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $oscar->account_id]);

        $this->expectException(ModelNotFoundException::class);

        new UnlinkTaskFromRecord(
            user: $oscar,
            task: Task::factory()->create(['vault_id' => $vault->id]),
            link: TaskLink::factory()->create(['task_id' => Task::factory()->create(['vault_id' => $vault->id])->id]),
        )->execute();
    }

    #[Test]
    public function a_task_of_another_account_is_not_found(): void
    {
        $this->expectException(ModelNotFoundException::class);

        new UnlinkTaskFromRecord(user: User::factory()->create(), task: Task::factory()->create(), link: TaskLink::factory()->create())->execute();
    }
}
