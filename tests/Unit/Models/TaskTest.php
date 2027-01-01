<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Models;

use App\Enums\TaskStatusEnum;
use App\Models\Contact;
use App\Models\Task;
use App\Models\TaskAssignment;
use App\Models\TaskLink;
use App\Models\TaskRelationship;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

final class TaskTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    #[TestWith(['2027-02-15 04:59:00', false])]
    #[TestWith(['2027-02-16 04:59:00', false])]
    #[TestWith(['2027-02-16 05:01:00', true])]
    public function it_is_overdue_once_its_day_is_over_where_the_reader_lives(string $now, bool $isOverdue): void
    {
        $this->travelTo(CarbonImmutable::parse($now, 'UTC'));
        $pam = User::factory()->create(['timezone' => 'America/New_York']);
        $task = Task::factory()->create(['due_date' => '2027-02-15']);

        $this->assertSame($isOverdue, $task->isOverdueFor($pam));
    }

    #[Test]
    public function a_closed_or_undated_task_is_never_overdue(): void
    {
        $pam = User::factory()->create();

        $this->assertFalse(Task::factory()->completed()->create(['due_date' => '2019-01-01'])->isOverdueFor($pam));
        $this->assertFalse(Task::factory()->create()->isOverdueFor($pam));
    }

    #[Test]
    public function it_waits_only_while_a_task_directly_before_it_is_pending(): void
    {
        $vault = Vault::factory()->create();
        $pam = User::factory()->create();
        [$a, $b, $c] = Task::factory()->count(3)->create(['vault_id' => $vault->id])->all();
        TaskRelationship::factory()->create(['task_id' => $a->id, 'related_task_id' => $b->id]);
        TaskRelationship::factory()->create(['task_id' => $b->id, 'related_task_id' => $c->id]);
        $blocked = fn (): array => Task::query()->blocked($pam)->orderBy('id')->pluck('id')->all();

        $this->assertFalse($a->isBlocked());
        $this->assertTrue($b->isBlocked());
        $this->assertSame([$b->id, $c->id], $blocked());

        $a->update(['status' => TaskStatusEnum::Cancelled]);

        $this->assertFalse($b->fresh()->isBlocked());
        $this->assertSame([$c->id], $blocked());

        $b->update(['status' => TaskStatusEnum::Completed]);

        $this->assertSame([], $blocked());

        $a->update(['status' => TaskStatusEnum::Pending]);

        $this->assertFalse($b->fresh()->isBlocked());
        $this->assertSame([], $blocked());
    }

    #[Test]
    public function a_link_hides_with_its_record_and_comes_back_with_it(): void
    {
        $link = TaskLink::factory()->create();
        $account = $link->task->account;
        $contact = Contact::query()->findOrFail($link->linkable_id);

        $this->assertTrue($link->fresh()->isShownTo($account));

        $contact->delete();

        $this->assertFalse($link->fresh()->isShownTo($account));

        $contact->restore();

        $this->assertTrue($link->fresh()->isShownTo($account));
    }

    #[Test]
    public function deleting_a_person_erases_them_from_the_history_of_a_task_that_stays(): void
    {
        $bob = User::factory()->create();
        $task = Task::factory()->completed()->create(['created_by_user_id' => $bob->id, 'completed_by_user_id' => $bob->id, 'cancelled_by_user_id' => $bob->id]);
        $assignment = TaskAssignment::factory()->create(['task_id' => $task->id, 'assigned_by_user_id' => $bob->id]);
        $link = TaskLink::factory()->create(['task_id' => $task->id, 'created_by_user_id' => $bob->id]);
        $relationship = TaskRelationship::factory()->create(['task_id' => $task->id, 'created_by_user_id' => $bob->id]);

        $bob->forceDelete();

        $task->refresh();
        $this->assertNull($task->created_by_user_id);
        $this->assertNull($task->completed_by_user_id);
        $this->assertNull($task->cancelled_by_user_id);
        $this->assertNotNull($task->completed_at);
        $this->assertNull($assignment->refresh()->assigned_by_user_id);
        $this->assertNull($link->refresh()->created_by_user_id);
        $this->assertNull($relationship->refresh()->created_by_user_id);
    }
}
