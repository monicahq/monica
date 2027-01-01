<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api\Tasks;

use App\Models\Reminder;
use App\Models\ReminderOccurrence;
use App\Models\Task;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TaskReminderOccurrenceAnswerControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_records_an_answer_once_and_leaves_the_task_as_it_is(): void
    {
        Queue::fake();

        $angela = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $angela->account_id]);
        $task = Task::factory()->create(['vault_id' => $vault->id]);
        $occurrence = ReminderOccurrence::factory()->past()->create(['reminder_id' => Reminder::factory()->manual($task, '2027-01-01')->create()->id]);
        $other = Task::factory()->create(['vault_id' => $vault->id]);
        $url = "/api/v1/vaults/{$vault->slug}/tasks/{$task->uuid}/reminder-occurrences/{$occurrence->uuid}/answer";
        Sanctum::actingAs($angela);

        $this->json('PUT', $url, ['answer' => 'maybe'])->assertUnprocessable()->assertJsonValidationErrors(['answer']);
        $this->json('PUT', "/api/v1/vaults/{$vault->slug}/tasks/{$other->uuid}/reminder-occurrences/{$occurrence->uuid}/answer", ['answer' => 'remembered'])->assertNotFound();
        $this->json('PUT', $url, ['answer' => 'remembered'])->assertOk()
            ->assertJsonPath('data.attributes.answer', 'remembered')
            ->assertJsonPath('data.attributes.task.id', $task->uuid);
        $this->json('PUT', $url, ['answer' => 'forgotten'])->assertUnprocessable();

        $this->assertSame('pending', $task->refresh()->status->value);
    }
}
