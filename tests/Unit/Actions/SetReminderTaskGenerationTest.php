<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\SetReminderTaskGeneration;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\Reminder;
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

final class SetReminderTaskGenerationTest extends TestCase
{
    use RefreshDatabase;

    private User $oscar;

    private Vault $vault;

    private Reminder $reminder;

    protected function setUp(): void
    {
        parent::setUp();

        Queue::fake();
        $this->travelTo(CarbonImmutable::parse('2027-02-01 08:00:00'));
        $this->oscar = User::factory()->create();
        $this->vault = Vault::factory()->create(['account_id' => $this->oscar->account_id]);
        $kevin = Contact::factory()->create(['account_id' => $this->oscar->account_id, 'vault_id' => $this->vault->id, 'first_name' => 'Kevin']);
        $this->reminder = Reminder::factory()->manual($kevin, '2027-02-10')->create(['name' => 'Check the accounts']);
    }

    #[Test]
    public function it_asks_for_tasks_from_now_on_and_keeps_that_moment_when_asked_again(): void
    {
        $this->assertNull($this->reminder->refresh()->requires_action_from);

        new SetReminderTaskGeneration(user: $this->oscar, reminder: $this->reminder, requiresAction: true)->execute();
        $this->assertSame([], $this->reminder->taskAssignees()->pluck('users.id')->all());

        $this->travel(3)->days();
        new SetReminderTaskGeneration(user: $this->oscar, reminder: $this->reminder, requiresAction: true, assignees: [$this->oscar->id])->execute();
        new SetReminderTaskGeneration(user: $this->oscar, reminder: $this->reminder, requiresAction: true, assignees: [$this->oscar->id])->execute();

        $this->assertSame('2027-02-01 08:00:00', $this->reminder->refresh()->requires_action_from?->toDateTimeString());
        $this->assertSame([$this->oscar->id], $this->reminder->taskAssignees()->pluck('users.id')->all());
        Queue::assertPushed(LogUserAction::class, 2);
        Queue::assertPushedOn('low', LogUserAction::class, fn (LogUserAction $job): bool => $job->action === UserActionEnum::ReminderUpdate
            && $job->parameters['label'] === 'Check the accounts');
    }

    #[Test]
    public function switching_it_off_forgets_the_moment_and_the_people(): void
    {
        new SetReminderTaskGeneration(user: $this->oscar, reminder: $this->reminder, requiresAction: true, assignees: [$this->oscar->id])->execute();
        new SetReminderTaskGeneration(user: $this->oscar, reminder: $this->reminder, requiresAction: false, assignees: [$this->oscar->id])->execute();

        $this->assertNull($this->reminder->refresh()->requires_action_from);
        $this->assertSame(0, $this->reminder->taskAssignees()->count());
    }

    #[Test]
    public function a_reminder_about_a_task_creates_no_task(): void
    {
        $reminder = Reminder::factory()->manual(Task::factory()->create(['vault_id' => $this->vault->id]), '2027-02-10')->create();

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('A reminder about a task cannot create another one.');

        new SetReminderTaskGeneration(user: $this->oscar, reminder: $reminder, requiresAction: true)->execute();
    }

    #[Test]
    public function somebody_without_access_to_the_vault_is_refused_and_nothing_changes(): void
    {
        try {
            new SetReminderTaskGeneration(user: $this->oscar, reminder: $this->reminder, requiresAction: true, assignees: [User::factory()->create()->id])->execute();
            $this->fail('Somebody without access was accepted.');
        } catch (ValidationException $e) {
            $this->assertSame(['assignees' => ['That person does not exist.']], $e->errors());
        }

        $this->assertNull($this->reminder->refresh()->requires_action_from);
    }

    #[Test]
    public function a_reminder_of_another_account_is_not_found(): void
    {
        $this->expectException(ModelNotFoundException::class);

        new SetReminderTaskGeneration(user: User::factory()->create(), reminder: $this->reminder, requiresAction: true)->execute();
    }
}
