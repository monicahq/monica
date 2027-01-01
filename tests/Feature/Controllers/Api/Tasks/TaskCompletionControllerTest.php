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

final class TaskCompletionControllerTest extends TestCase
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
    public function it_completes_a_task_and_refuses_a_cancelled_one(): void
    {
        $task = Task::factory()->create(['vault_id' => $this->vault->id]);
        $cancelled = Task::factory()->cancelled()->create(['vault_id' => $this->vault->id]);

        $this->json('PUT', "{$this->url}/{$task->uuid}/completion")
            ->assertOk()
            ->assertJsonPath('data.attributes.status', 'completed')
            ->assertJsonPath('data.attributes.completed_by.id', (string) $this->pam->id);

        $this->json('PUT', "{$this->url}/{$cancelled->uuid}/completion")
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['status']);
    }

    #[Test]
    public function a_task_of_another_vault_is_not_found(): void
    {
        $this->json('PUT', "{$this->url}/".Task::factory()->create()->uuid.'/completion')->assertNotFound();
    }
}
