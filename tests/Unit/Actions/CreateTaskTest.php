<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\CreateTask;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\Possession;
use App\Models\Task;
use App\Models\TaskLink;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class CreateTaskTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_creates_a_pending_task_assigned_to_its_author(): void
    {
        Queue::fake();

        $pam = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $pam->account_id]);

        $task = new CreateTask(
            user: $pam,
            vault: $vault,
            title: 'Renew the home insurance',
            description: "    indented\n",
            dueDate: CarbonImmutable::parse('2019-02-15'),
        )->execute();

        $this->assertInstanceOf(Task::class, $task);
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'account_id' => $pam->account_id,
            'vault_id' => $vault->id,
            'title' => 'Renew the home insurance',
            'description' => "    indented\n",
            'status' => 'pending',
            'created_by_user_id' => $pam->id,
        ]);
        $this->assertSame('2019-02-15', $task->refresh()->due_date?->toDateString());
        $this->assertDatabaseHas('task_assignments', ['task_id' => $task->id, 'user_id' => $pam->id, 'assigned_by_user_id' => $pam->id]);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::TaskCreation
                && $job->parameters === null
                && $job->isAbout($task),
        );
    }

    #[Test]
    public function an_empty_list_of_people_assigns_nobody(): void
    {
        Queue::fake();

        $pam = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $pam->account_id]);

        $task = new CreateTask(user: $pam, vault: $vault, title: 'Water the plants', assignees: [])->execute();

        $this->assertSame(0, $task->assignments()->count());
    }

    #[Test]
    public function one_person_without_access_writes_nothing(): void
    {
        $pam = User::factory()->create();
        $jan = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $pam->account_id]);

        try {
            new CreateTask(user: $pam, vault: $vault, title: 'Water the plants', assignees: [$pam->id, $jan->id])->execute();
            $this->fail('Jan has no access to this vault.');
        } catch (ValidationException $e) {
            $this->assertSame(['assignees' => ['That person does not exist.']], $e->errors());
        }

        $this->assertSame(0, Task::query()->count());
    }

    #[Test]
    public function it_links_every_record_or_writes_nothing(): void
    {
        Queue::fake();

        $jim = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $jim->account_id]);
        $pam = Contact::factory()->create(['account_id' => $jim->account_id, 'vault_id' => $vault->id]);
        $teapot = Possession::factory()->create(['account_id' => $jim->account_id, 'vault_id' => $vault->id]);
        $elsewhere = Contact::factory()->create();

        $task = new CreateTask(user: $jim, vault: $vault, title: 'Return the teapot', links: [
            ['type' => 'contact', 'id' => $pam->uuid],
            ['type' => 'possession', 'id' => $teapot->uuid],
        ])->execute();

        $this->assertSame(2, $task->links()->count());

        try {
            new CreateTask(user: $jim, vault: $vault, title: 'Call them', links: [
                ['type' => 'contact', 'id' => $pam->uuid],
                ['type' => 'contact', 'id' => $elsewhere->uuid],
            ])->execute();
            $this->fail('The second record is in another vault.');
        } catch (ValidationException) {
            $this->assertSame(1, Task::query()->count());
            $this->assertSame(2, TaskLink::query()->count());
        }
    }

    #[Test]
    public function a_title_of_markup_alone_is_refused(): void
    {
        $pam = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $pam->account_id]);

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('Give the task a title.');

        new CreateTask(user: $pam, vault: $vault, title: '<b></b> ')->execute();
    }

    #[Test]
    public function a_vault_of_another_account_is_not_found(): void
    {
        $this->expectException(ModelNotFoundException::class);

        new CreateTask(user: User::factory()->create(), vault: Vault::factory()->create(), title: 'Spy')->execute();
    }
}
