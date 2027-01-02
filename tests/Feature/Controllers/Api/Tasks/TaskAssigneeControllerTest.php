<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api\Tasks;

use App\Helpers\VaultPeople;
use App\Models\Task;
use App\Models\TaskAssignment;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Helpers\SharedVaultPeople;
use Tests\TestCase;

final class TaskAssigneeControllerTest extends TestCase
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
    public function it_adds_replaces_lists_and_removes_people(): void
    {
        $bob = User::factory()->create();
        $this->app->instance(VaultPeople::class, new SharedVaultPeople($this->pam, $bob));
        $task = Task::factory()->create(['vault_id' => $this->vault->id]);
        $url = "{$this->url}/{$task->uuid}/assignees";

        $this->json('POST', $url, ['assignees' => [(string) $this->pam->id]])->assertOk()->assertJsonCount(1, 'data.attributes.assignees');
        $this->json('PUT', $url, ['assignees' => [$bob->id, $this->pam->id]])->assertOk()->assertJsonCount(2, 'data.attributes.assignees');

        $this->json('GET', $url)
            ->assertOk()
            ->assertJsonStructure(['data' => ['*' => ['type', 'id', 'attributes' => ['name', 'assigned_at']]]])
            ->assertJsonCount(2, 'data');

        $this->json('DELETE', "{$url}/{$bob->id}")->assertNoContent();
        $this->json('PUT', $url, ['assignees' => []])->assertOk()->assertJsonPath('data.attributes.assignees', []);
    }

    #[Test]
    public function somebody_who_lost_access_is_no_longer_named(): void
    {
        $bob = User::factory()->create();
        $task = Task::factory()->completed()->create(['vault_id' => $this->vault->id, 'completed_by_user_id' => $bob->id]);
        TaskAssignment::factory()->create(['task_id' => $task->id, 'user_id' => $bob->id]);

        $this->json('GET', "{$this->url}/{$task->uuid}")
            ->assertOk()
            ->assertJsonPath('data.attributes.completed_by', null)
            ->assertJsonPath('data.attributes.assignees', []);
        $this->json('GET', "{$this->url}/{$task->uuid}/assignees")->assertOk()->assertJsonCount(0, 'data');
    }

    #[Test]
    public function it_refuses_a_missing_list_and_a_person_out_of_reach(): void
    {
        $task = Task::factory()->create(['vault_id' => $this->vault->id]);
        $jan = User::factory()->create();

        $this->json('PUT', "{$this->url}/{$task->uuid}/assignees")->assertUnprocessable()->assertJsonValidationErrors(['assignees']);
        $this->json('POST', "{$this->url}/{$task->uuid}/assignees", ['assignees' => [$jan->id]])->assertUnprocessable()->assertJsonValidationErrors(['assignees']);
        $this->json('DELETE', "{$this->url}/{$task->uuid}/assignees/{$jan->id}")->assertNotFound();
        $this->json('GET', "{$this->url}/".Task::factory()->create()->uuid.'/assignees')->assertNotFound();
    }
}
