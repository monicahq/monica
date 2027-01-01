<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api\Tasks;

use App\Models\Reminder;
use App\Models\Task;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TaskReminderControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $angela;

    private Vault $vault;

    private Task $task;

    private string $url;

    protected function setUp(): void
    {
        parent::setUp();

        Queue::fake();
        $this->travelTo(CarbonImmutable::parse('2027-02-01 08:00:00'));
        $this->angela = User::factory()->create();
        $this->vault = Vault::factory()->create(['account_id' => $this->angela->account_id]);
        $this->task = Task::factory()->create(['vault_id' => $this->vault->id, 'title' => 'Plan the party']);
        $this->url = "/api/v1/vaults/{$this->vault->slug}/tasks/{$this->task->uuid}/reminders";
        Sanctum::actingAs($this->angela);
    }

    #[Test]
    public function it_keeps_several_reminders_about_a_task(): void
    {
        $week = $this->json('POST', $this->url, ['name' => 'A week left', 'starts_on' => '2027-02-10', 'cadence' => 'once', 'time' => '09:00'])
            ->assertCreated()
            ->assertJsonPath('data.attributes.task', ['id' => $this->task->uuid, 'name' => 'Plan the party'])
            ->assertJsonPath('data.attributes.contact', null)
            ->assertJsonPath('data.attributes.recipients', [['id' => (string) $this->angela->id, 'name' => $this->angela->name]])
            ->assertJsonPath('data.attributes.notifies_assignees', false)
            ->assertJsonPath('data.attributes.next_date', '2027-02-10')
            ->json('data.links.self');
        $this->json('POST', $this->url, ['name' => 'Tomorrow', 'starts_on' => '2027-02-16', 'cadence' => 'once', 'time' => '09:00', 'notifies_assignees' => true])
            ->assertCreated()
            ->assertJsonPath('data.attributes.recipients', [])
            ->assertJsonPath('data.attributes.notifies_assignees', true);

        $this->json('GET', $this->url)->assertOk()->assertJsonPath('meta.total', 2)->assertJsonPath('data.1.attributes.name', 'Tomorrow');
        $this->json('PUT', $week, ['starts_on' => '2027-02-11'])->assertOk()
            ->assertJsonPath('data.attributes.next_date', '2027-02-11')
            ->assertJsonPath('data.attributes.name', 'A week left')
            ->assertJsonCount(1, 'data.attributes.recipients');
        $this->json('GET', $week)->assertOk()->assertJsonPath('data.attributes.starts_on', '2027-02-11');
        $this->json('DELETE', $week)->assertNoContent();
        $this->json('GET', $week)->assertNotFound();
    }

    #[Test]
    public function it_validates_a_reminder_and_says_why_one_is_refused(): void
    {
        $valid = ['name' => 'A week left', 'starts_on' => '2027-02-10', 'cadence' => 'once', 'time' => '09:00'];

        $this->json('POST', $this->url, [])->assertUnprocessable()->assertJsonValidationErrors(['name', 'starts_on', 'cadence', 'time']);
        $this->json('POST', $this->url, [...$valid, 'recipients' => [User::factory()->create()->id]])->assertUnprocessable()->assertJsonValidationErrors(['recipients']);
        $this->json('POST', $this->url, [...$valid, 'recipients' => []])->assertUnprocessable()->assertJsonValidationErrors(['recipients']);

        $this->task->update(['status' => 'completed']);
        $this->json('POST', $this->url, $valid)->assertUnprocessable()->assertJsonValidationErrors(['task']);
        $this->assertSame(0, Reminder::query()->count());
    }

    #[Test]
    public function a_reminder_of_another_task_or_vault_is_not_found(): void
    {
        $other = Task::factory()->create(['vault_id' => $this->vault->id]);
        $reminder = Reminder::factory()->manual($other, '2027-02-10')->create();
        $elsewhere = Vault::factory()->create(['account_id' => $this->angela->account_id]);

        $this->json('GET', "{$this->url}/{$reminder->uuid}")->assertNotFound();
        $this->json('PUT', "{$this->url}/{$reminder->uuid}", ['name' => 'Mine now'])->assertNotFound();
        $this->json('DELETE', "{$this->url}/{$reminder->uuid}")->assertNotFound();
        $this->json('GET', "/api/v1/vaults/{$elsewhere->slug}/tasks/{$this->task->uuid}/reminders")->assertNotFound();
    }
}
