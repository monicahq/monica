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

final class TaskReopeningControllerTest extends TestCase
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
    public function it_reopens_a_task_and_refuses_a_pending_one(): void
    {
        $task = Task::factory()->completed()->create(['vault_id' => $this->vault->id, 'completed_by_user_id' => $this->pam->id]);

        $this->json('PUT', "{$this->url}/{$task->uuid}/reopening")
            ->assertOk()
            ->assertJsonPath('data.attributes.status', 'pending')
            ->assertJsonPath('data.attributes.completed_by', null)
            ->assertJsonPath('data.attributes.completed_at', null);

        $this->json('PUT', "{$this->url}/{$task->uuid}/reopening")->assertUnprocessable();
    }

    #[Test]
    public function a_task_of_another_vault_is_not_found(): void
    {
        $this->json('PUT', "{$this->url}/".Task::factory()->create()->uuid.'/reopening')->assertNotFound();
    }
}
