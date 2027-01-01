<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\UpdateTask;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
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

final class UpdateTaskTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_changes_what_the_task_says_and_nothing_else(): void
    {
        Queue::fake();

        $oscar = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $oscar->account_id]);
        $task = Task::factory()->completed()->create(['vault_id' => $vault->id, 'description' => 'Ask Bob']);

        new UpdateTask(
            user: $oscar,
            task: $task,
            title: 'Choose a roofer',
            description: null,
            dueDate: CarbonImmutable::parse('2027-03-01'),
        )->execute();

        $task->refresh();
        $this->assertSame('Choose a roofer', $task->title);
        $this->assertNull($task->description);
        $this->assertSame('2027-03-01', $task->due_date?->toDateString());
        $this->assertSame('completed', $task->status->value);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::TaskUpdate
                && $job->parameters === null
                && $job->isAbout($task),
        );
    }

    #[Test]
    public function a_title_is_never_emptied(): void
    {
        $oscar = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $oscar->account_id]);

        $this->expectException(ValidationException::class);

        new UpdateTask(user: $oscar, task: Task::factory()->create(['vault_id' => $vault->id]), title: ' ', description: null, dueDate: null)->execute();
    }

    #[Test]
    public function a_task_of_another_account_is_not_found(): void
    {
        $this->expectException(ModelNotFoundException::class);

        new UpdateTask(user: User::factory()->create(), task: Task::factory()->create(), title: 'Spy', description: null, dueDate: null)->execute();
    }
}
