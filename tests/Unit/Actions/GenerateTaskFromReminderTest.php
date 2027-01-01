<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\DestroyTask;
use App\Actions\GenerateTaskFromReminder;
use App\Helpers\VaultPeople;
use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\Group;
use App\Models\Reminder;
use App\Models\ReminderOccurrence;
use App\Models\Task;
use App\Models\TaskGeneration;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Helpers\SharedVaultPeople;
use Tests\TestCase;

final class GenerateTaskFromReminderTest extends TestCase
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
    public function it_creates_the_task_of_the_day_with_the_record_it_is_about(): void
    {
        $committee = Group::factory()->create(['vault_id' => $this->vault->id]);
        $occurrence = $this->dateOf(Reminder::factory()->manual($committee, '2027-02-10')->create(['name' => 'Order the cake']));

        $task = new GenerateTaskFromReminder(occurrence: $occurrence)->execute();

        $this->assertInstanceOf(Task::class, $task);
        $task->refresh();
        $this->assertSame('Order the cake', $task->title);
        $this->assertSame('2027-02-10', $task->due_date?->toDateString());
        $this->assertSame($this->vault->id, $task->vault_id);
        $this->assertSame($this->vault->account_id, $task->account_id);
        $this->assertNull($task->created_by_user_id);
        $this->assertFalse($task->is_sensitive);
        $this->assertSame(0, $task->assignments()->count());
        $this->assertTrue($task->links()->sole()->linkable->is($committee));
        $this->assertSame('2027-02-10', $task->generation?->local_date->toDateString());
        $this->assertSame($occurrence->reminder_id, $task->generation->reminder_id);
        $this->assertNull($occurrence->refresh()->answer);
    }

    #[Test]
    public function the_same_day_never_gives_a_second_task_even_once_the_first_is_deleted(): void
    {
        $occurrence = $this->dateOf($this->aboutKevin());

        $task = new GenerateTaskFromReminder(occurrence: $occurrence)->execute();
        $this->assertNull(new GenerateTaskFromReminder(occurrence: $occurrence)->execute());
        $this->assertSame(1, Task::query()->count());

        new DestroyTask(user: $this->oscar, task: $task)->execute();
        $this->assertNull(new GenerateTaskFromReminder(occurrence: $occurrence)->execute());

        $this->assertSame(0, Task::query()->count());
        $this->assertNull(TaskGeneration::query()->sole()->task_id);
    }

    #[Test]
    public function it_assigns_only_the_people_who_still_have_access(): void
    {
        $angela = User::factory()->create();
        $left = User::factory()->create();
        $this->app->instance(VaultPeople::class, new SharedVaultPeople($this->oscar, $angela));
        $reminder = $this->aboutKevin();
        $reminder->taskAssignees()->attach([$left->id, $angela->id]);

        $task = new GenerateTaskFromReminder(occurrence: $this->dateOf($reminder))->execute();

        $assignment = $task->assignments()->sole();
        $this->assertSame($angela->id, $assignment->user_id);
        $this->assertNull($assignment->assigned_by_user_id);
    }

    #[Test]
    public function a_task_created_from_a_sensitive_date_is_marked(): void
    {
        $field = Field::factory()->recurringDate()->sensitive()->create(['account_id' => $this->vault->account_id]);
        $kevin = Contact::factory()->create(['account_id' => $this->vault->account_id, 'vault_id' => $this->vault->id]);
        $value = FieldValue::factory()->recurringDate('2010-02-10')->create(['valuable_id' => $kevin->id, 'field_id' => $field->id]);

        $task = new GenerateTaskFromReminder(occurrence: $this->dateOf(Reminder::factory()->create(['field_value_id' => $value->id])))->execute();

        $this->assertTrue($task->refresh()->is_sensitive);
    }

    private function aboutKevin(): Reminder
    {
        return Reminder::factory()->manual(Contact::factory()->create(['account_id' => $this->vault->account_id, 'vault_id' => $this->vault->id]), '2027-02-10')->create();
    }

    private function dateOf(Reminder $reminder): ReminderOccurrence
    {
        return ReminderOccurrence::factory()->create(['reminder_id' => $reminder->id, 'local_date' => '2027-02-10', 'scheduled_for' => '2027-02-10 09:00:00']);
    }
}
