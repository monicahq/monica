<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\RemovePersonFromVaultTasks;
use App\Enums\UserActionEnum;
use App\Helpers\VaultPeople;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\Notification;
use App\Models\Reminder;
use App\Models\ReminderOccurrence;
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

final class RemovePersonFromVaultTasksTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_takes_somebody_off_the_tasks_of_one_vault_and_keeps_the_history(): void
    {
        Queue::fake();

        $phyllis = User::factory()->create();
        $bob = User::factory()->create();
        $this->app->instance(VaultPeople::class, new SharedVaultPeople($phyllis, $bob));
        $vault = Vault::factory()->create(['account_id' => $phyllis->account_id]);
        $shared = Task::factory()->create(['vault_id' => $vault->id]);
        $done = Task::factory()->completed()->create(['vault_id' => $vault->id, 'created_by_user_id' => $bob->id, 'completed_by_user_id' => $bob->id]);
        $elsewhere = Task::factory()->create();

        foreach ([[$shared, $phyllis], [$shared, $bob], [$done, $bob], [$elsewhere, $bob]] as [$task, $person]) {
            TaskAssignment::factory()->create(['task_id' => $task->id, 'user_id' => $person->id]);
        }

        new RemovePersonFromVaultTasks(user: $phyllis, vault: $vault, person: $bob)->execute();

        $this->assertSame([$phyllis->id], $shared->assignments()->pluck('user_id')->all());
        $this->assertSame(0, $done->assignments()->count());
        $this->assertSame([$bob->id], $elsewhere->assignments()->pluck('user_id')->all());
        $this->assertSame($bob->id, $done->refresh()->completed_by_user_id);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::TaskPersonRemoval
                && $job->parameters === ['name' => $bob->name, 'vault' => $vault->name],
        );
    }

    #[Test]
    public function they_are_no_longer_named_on_the_tasks_reminders_will_create(): void
    {
        Queue::fake();

        $phyllis = User::factory()->create();
        $bob = User::factory()->create();
        $asking = function (Vault $vault) use ($phyllis, $bob): Reminder {
            $contact = Contact::factory()->create(['account_id' => $vault->account_id, 'vault_id' => $vault->id]);
            $reminder = Reminder::factory()->manual($contact, '2027-02-10')->create(['requires_action_from' => now()]);
            $reminder->taskAssignees()->attach([$phyllis->id, $bob->id]);

            return $reminder;
        };
        $vault = Vault::factory()->create(['account_id' => $phyllis->account_id]);
        $here = $asking($vault);
        $elsewhere = $asking(Vault::factory()->create(['account_id' => $phyllis->account_id]));

        new RemovePersonFromVaultTasks(user: $phyllis, vault: $vault, person: $bob)->execute();

        $this->assertSame([$phyllis->id], $here->taskAssignees()->pluck('users.id')->all());
        $this->assertNotNull($here->refresh()->requires_action_from);
        $this->assertSame(2, $elsewhere->taskAssignees()->count());
    }

    #[Test]
    public function a_vault_of_another_account_is_not_found(): void
    {
        $this->expectException(ModelNotFoundException::class);

        new RemovePersonFromVaultTasks(user: User::factory()->create(), vault: Vault::factory()->create(), person: User::factory()->create())->execute();
    }

    #[Test]
    public function they_receive_nothing_more_about_the_tasks_of_that_vault(): void
    {
        Queue::fake();

        $phyllis = User::factory()->create();
        $bob = User::factory()->create();
        $notify = function (Vault $vault) use ($phyllis, $bob): array {
            $reminder = Reminder::factory()->manual(Task::factory()->create(['vault_id' => $vault->id]), '2027-01-01')->create();
            $reminder->recipients()->attach([$phyllis->id, $bob->id]);
            $occurrence = ReminderOccurrence::factory()->today()->create(['reminder_id' => $reminder->id]);

            return [$reminder, ...array_map(fn (User $person): Notification => Notification::factory()->create([
                'account_id' => $vault->account_id,
                'user_id' => $person->id,
                'notifiable_id' => $occurrence->id,
            ]), [$phyllis, $bob])];
        };
        $vault = Vault::factory()->create(['account_id' => $phyllis->account_id]);
        [$reminder, $kept, $dropped] = $notify($vault);
        [$elsewhere, , $alsoKept] = $notify(Vault::factory()->create(['account_id' => $phyllis->account_id]));

        new RemovePersonFromVaultTasks(user: $phyllis, vault: $vault, person: $bob)->execute();

        $this->assertSame([$phyllis->id], $reminder->recipients()->pluck('users.id')->all());
        $this->assertSame(2, $elsewhere->recipients()->count());
        $this->assertNotNull($dropped->refresh()->failed_at);
        $this->assertNull($kept->refresh()->failed_at);
        $this->assertNull($alsoKept->refresh()->failed_at);
    }
}
