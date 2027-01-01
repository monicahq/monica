<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api\Tasks;

use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TaskLinkKindControllerTest extends TestCase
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
    public function it_lists_the_kinds_a_task_can_be_linked_to(): void
    {
        $this->json('GET', "/api/v1/vaults/{$this->vault->slug}/task-link-kinds")
            ->assertOk()
            ->assertJsonCount(7, 'data')
            ->assertJsonPath('data.0', ['type' => 'contact', 'label' => 'Person']);

        $this->json('GET', '/api/v1/vaults/'.Vault::factory()->create()->slug.'/task-link-kinds')->assertNotFound();
    }
}
