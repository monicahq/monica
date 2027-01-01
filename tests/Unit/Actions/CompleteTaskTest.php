<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\CompleteTask;
use App\Actions\CreateManualReminder;
use App\Actions\ReopenTask;
use App\Enums\ReminderCadenceEnum;
use App\Enums\UserActionEnum;
use App\Jobs\DeliverDueNotifications;
use App\Jobs\LogUserAction;
use App\Models\LifeEvent;
use App\Models\Notification;
use App\Models\NotificationPreference;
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

final class CompleteTaskTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_says_who_and_when(): void
    {
        Queue::fake();
        $this->travelTo(CarbonImmutable::parse('2027-02-10 10:00:00'));

        $oscar = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $oscar->account_id]);
        $task = Task::factory()->create(['vault_id' => $vault->id]);

        new CompleteTask(user: $oscar, task: $task)->execute();

        $task->refresh();
        $this->assertSame('completed', $task->status->value);
        $this->assertSame($oscar->id, $task->completed_by_user_id);
        $this->assertSame('2027-02-10 10:00:00', $task->completed_at?->toDateTimeString());
        $this->assertSame(0, LifeEvent::query()->count());

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::TaskCompletion
                && $job->parameters === null
                && $job->isAbout($task),
        );
    }

    #[Test]
    public function asked_twice_it_keeps_the_first_person_and_moment(): void
    {
        Queue::fake();

        $oscar = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $oscar->account_id]);
        $task = Task::factory()->completed()->create(['vault_id' => $vault->id, 'completed_at' => '2027-01-05 08:00:00']);

        new CompleteTask(user: $oscar, task: $task)->execute();

        $task->refresh();
        $this->assertNull($task->completed_by_user_id);
        $this->assertSame('2027-01-05 08:00:00', $task->completed_at?->toDateTimeString());
        Queue::assertNothingPushed();
    }

    #[Test]
    public function a_cancelled_task_has_to_be_reopened_first(): void
    {
        $oscar = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $oscar->account_id]);
        $task = Task::factory()->cancelled()->create(['vault_id' => $vault->id]);

        try {
            new CompleteTask(user: $oscar, task: $task)->execute();
            $this->fail('The task is cancelled.');
        } catch (ValidationException) {
            $this->assertSame('cancelled', $task->refresh()->status->value);
            $this->assertNull($task->completed_at);
        }
    }

    #[Test]
    public function a_task_of_another_account_is_not_found(): void
    {
        $this->expectException(ModelNotFoundException::class);

        new CompleteTask(user: User::factory()->create(), task: Task::factory()->create())->execute();
    }

    #[Test]
    public function its_reminders_go_quiet_and_only_the_later_ones_come_back(): void
    {
        $this->travelTo(CarbonImmutable::parse('2027-02-01 08:00:00', 'UTC'));

        $angela = User::factory()->create(['timezone' => 'UTC']);
        NotificationPreference::factory()->create(['account_id' => $angela->account_id]);
        $vault = Vault::factory()->create(['account_id' => $angela->account_id]);
        $task = Task::factory()->create(['vault_id' => $vault->id]);

        foreach (['2027-02-03', '2027-02-09', '2027-02-20'] as $day) {
            new CreateManualReminder(user: $angela, record: $task, name: "On {$day}", startsOn: $day, cadence: ReminderCadenceEnum::Once, timeOfDay: '09:00')->execute();
        }

        $this->travelTo(CarbonImmutable::parse('2027-02-03 09:01:00', 'UTC'));
        new DeliverDueNotifications()->handle();
        new CompleteTask(user: $angela, task: $task)->execute();

        $this->travelTo(CarbonImmutable::parse('2027-02-09 09:01:00', 'UTC'));
        new DeliverDueNotifications()->handle();
        new ReopenTask(user: $angela, task: $task)->execute();
        new DeliverDueNotifications()->handle();

        $this->travelTo(CarbonImmutable::parse('2027-02-20 09:01:00', 'UTC'));
        new DeliverDueNotifications()->handle();

        $sent = Notification::query()->whereNotNull('sent_at')->where('user_id', $angela->id)->orderBy('id')->pluck('title')->unique()->values()->all();
        $this->assertSame(['On 2027-02-03', 'On 2027-02-20'], $sent);
    }
}
