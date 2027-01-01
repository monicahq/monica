<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api\Tasks;

use App\Models\Task;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TaskRelationshipControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $pam;

    private Vault $vault;

    private string $url;

    protected function setUp(): void
    {
        parent::setUp();

        Queue::fake();
        $this->pam = User::factory()->create();
        $this->vault = Vault::factory()->create(['account_id' => $this->pam->account_id]);
        $this->url = "/api/v1/vaults/{$this->vault->slug}/tasks";
        Sanctum::actingAs($this->pam);
    }

    #[Test]
    public function it_relates_two_tasks_and_reads_it_from_both_sides(): void
    {
        $quotes = Task::factory()->create(['vault_id' => $this->vault->id, 'title' => 'Get three quotes']);
        $roofer = Task::factory()->create(['vault_id' => $this->vault->id, 'title' => 'Choose a roofer']);

        $id = $this->json('POST', "{$this->url}/{$roofer->uuid}/relationships", ['type' => 'blocked_by', 'related_task' => $quotes->uuid])
            ->assertCreated()
            ->assertJsonStructure(['data' => ['type', 'id', 'attributes' => ['type', 'task' => ['id', 'title', 'status'], 'created_at']]])
            ->assertJsonPath('data.attributes.type', 'blocked_by')
            ->assertJsonPath('data.attributes.task.title', 'Get three quotes')
            ->json('data.id');

        $this->json('GET', "{$this->url}/{$quotes->uuid}/relationships")
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.attributes.type', 'blocks')
            ->assertJsonPath('data.0.attributes.task.id', $roofer->uuid);

        $this->json('GET', "{$this->url}/{$roofer->uuid}")
            ->assertOk()
            ->assertJsonPath('data.attributes.is_blocked', true)
            ->assertJsonPath('data.attributes.relationships.0', ['id' => $id, 'type' => 'blocked_by', 'task' => ['id' => $quotes->uuid, 'title' => 'Get three quotes', 'status' => 'pending']]);

        $this->json('POST', "{$this->url}/{$roofer->uuid}/relationships", ['type' => 'blocks', 'related_task' => $quotes->uuid])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['related_task']);

        $this->json('DELETE', "{$this->url}/{$quotes->uuid}/relationships/{$id}")->assertNoContent();
        $this->json('GET', "{$this->url}/{$roofer->uuid}")->assertJsonPath('data.attributes.is_blocked', false);
    }

    #[Test]
    public function it_validates_a_relationship_and_hides_another_vault(): void
    {
        $task = Task::factory()->create(['vault_id' => $this->vault->id]);
        $elsewhere = Task::factory()->create();

        $this->json('POST', "{$this->url}/{$task->uuid}/relationships", ['type' => 'parent'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['type', 'related_task']);
        $this->json('POST', "{$this->url}/{$task->uuid}/relationships", ['type' => 'blocks', 'related_task' => $elsewhere->uuid])
            ->assertUnprocessable()
            ->assertJsonPath('errors.related_task.0', 'That task does not exist.');
        $this->json('GET', "{$this->url}/{$elsewhere->uuid}/relationships")->assertNotFound();
    }
}
