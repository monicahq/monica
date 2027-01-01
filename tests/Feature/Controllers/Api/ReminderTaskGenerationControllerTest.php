<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\Reminder;
use App\Models\Task;
use App\Models\TaskGeneration;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ReminderTaskGenerationControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $oscar;

    private Vault $vault;

    private Contact $kevin;

    private Reminder $reminder;

    protected function setUp(): void
    {
        parent::setUp();

        Queue::fake();
        $this->oscar = User::factory()->create();
        $this->vault = Vault::factory()->create(['account_id' => $this->oscar->account_id]);
        $this->kevin = Contact::factory()->create(['account_id' => $this->oscar->account_id, 'vault_id' => $this->vault->id]);
        $this->reminder = Reminder::factory()->manual($this->kevin, '2030-02-10')->create(['name' => 'Check the accounts']);
    }

    #[Test]
    public function it_says_whether_a_reminder_creates_tasks_and_for_whom(): void
    {
        Sanctum::actingAs($this->oscar);
        $me = [['id' => (string) $this->oscar->id, 'name' => $this->oscar->name]];

        $this->json('PUT', $this->url($this->reminder), ['requires_action' => true, 'assignees' => [$this->oscar->id]])
            ->assertOk()
            ->assertJsonPath('data.id', $this->reminder->uuid)
            ->assertJsonPath('data.attributes.requires_action', true)
            ->assertJsonPath('data.attributes.task_assignees', $me);

        $this->json('GET', "/api/v1/vaults/{$this->vault->uuid}/contacts/{$this->kevin->uuid}/reminders/{$this->reminder->uuid}")
            ->assertOk()
            ->assertJsonPath('data.attributes.requires_action', true)
            ->assertJsonPath('data.attributes.task_assignees', $me);

        $this->json('PUT', $this->url($this->reminder), ['requires_action' => false])
            ->assertOk()
            ->assertJsonPath('data.attributes.requires_action', false)
            ->assertJsonPath('data.attributes.task_assignees', []);
    }

    #[Test]
    public function it_validates_the_setting(): void
    {
        Sanctum::actingAs($this->oscar);
        $aboutATask = Reminder::factory()->manual(Task::factory()->create(['vault_id' => $this->vault->id]), '2030-02-10')->create();

        $this->json('PUT', $this->url($this->reminder), ['assignees' => ['nobody']])->assertUnprocessable()->assertJsonValidationErrors(['requires_action', 'assignees.0']);
        $this->json('PUT', $this->url($aboutATask), ['requires_action' => true])->assertUnprocessable()->assertJsonValidationErrors(['requires_action']);
    }

    #[Test]
    public function a_reminder_of_another_vault_is_not_found(): void
    {
        Sanctum::actingAs($this->oscar);
        $elsewhere = Vault::factory()->create(['account_id' => $this->oscar->account_id]);

        $this->json('PUT', "/api/v1/vaults/{$elsewhere->uuid}/reminders/{$this->reminder->uuid}/task-generation", ['requires_action' => true])->assertNotFound();
        $this->json('PUT', $this->url(Reminder::factory()->create()), ['requires_action' => true])->assertNotFound();
    }

    #[Test]
    public function a_task_says_which_reminder_and_day_it_comes_from(): void
    {
        Sanctum::actingAs($this->oscar);
        $generation = TaskGeneration::factory()->create(['reminder_id' => $this->reminder->id, 'local_date' => '2027-02-10']);
        $other = Task::factory()->create(['vault_id' => $this->vault->id]);
        $tasks = "/api/v1/vaults/{$this->vault->uuid}/tasks";
        $origin = ['reminder' => ['id' => $this->reminder->uuid, 'name' => 'Check the accounts'], 'date' => '2027-02-10'];

        $this->json('GET', "{$tasks}/{$generation->task->uuid}")->assertOk()->assertJsonPath('data.attributes.generated_from', $origin);
        $this->json('GET', "{$tasks}/{$other->uuid}")->assertOk()->assertJsonPath('data.attributes.generated_from', null);

        $this->reminder->delete();

        $this->json('GET', "{$tasks}?reminder={$this->reminder->uuid}")
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.attributes.generated_from', $origin);
        $this->json('GET', "{$tasks}?reminder=".Reminder::factory()->create()->uuid)->assertNotFound();
    }

    #[Test]
    public function a_key_without_the_scope_never_learns_of_a_task_from_a_sensitive_date(): void
    {
        $field = Field::factory()->recurringDate()->create(['account_id' => $this->oscar->account_id]);
        $value = FieldValue::factory()->recurringDate('2010-04-17')->create(['valuable_id' => $this->kevin->id, 'field_id' => $field->id]);
        $sober = Reminder::factory()->create(['field_value_id' => $value->id, 'name' => 'Sober since']);
        $task = TaskGeneration::factory()->create(['reminder_id' => $sober->id])->task;
        $about = Reminder::factory()->manual($task, '2030-02-10')->create();
        $field->update(['is_sensitive' => true]);
        $vault = "/api/v1/vaults/{$this->vault->uuid}";

        $this->withToken($this->oscar->createToken('Oscar’s phone')->plainTextToken);
        $this->json('GET', "{$vault}/tasks")->assertOk()->assertJsonPath('meta.total', 0);
        $this->json('GET', "{$vault}/tasks/{$task->uuid}")->assertNotFound();
        $this->json('GET', "{$vault}/tasks?reminder={$sober->uuid}")->assertNotFound();
        $this->json('GET', $vault)->assertOk()->assertJsonPath('data.attributes.open_task_count', 0);
        $this->json('GET', "{$vault}/reminders")->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.id', $this->reminder->uuid);
        $this->json('PUT', $this->url($sober), ['requires_action' => true])->assertNotFound();
        $this->json('GET', "{$vault}/tasks/{$task->uuid}/reminders/{$about->uuid}")->assertNotFound();

        $this->app['auth']->forgetGuards();
        $this->withToken($this->oscar->createToken('Oscar’s script', ['sensitive-fields'])->plainTextToken);
        $this->json('GET', "{$vault}/tasks?reminder={$sober->uuid}")->assertOk()->assertJsonPath('meta.total', 1);
        $this->json('GET', $vault)->assertOk()->assertJsonPath('data.attributes.open_task_count', 1);
        $this->json('GET', "{$vault}/reminders")->assertOk()->assertJsonPath('meta.total', 3);
    }

    private function url(Reminder $reminder): string
    {
        return "/api/v1/vaults/{$this->vault->uuid}/reminders/{$reminder->uuid}/task-generation";
    }
}
