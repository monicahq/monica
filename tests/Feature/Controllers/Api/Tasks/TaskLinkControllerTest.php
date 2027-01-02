<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api\Tasks;

use App\Models\Contact;
use App\Models\Task;
use App\Models\TaskLink;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TaskLinkControllerTest extends TestCase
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
    public function it_links_lists_and_unlinks_a_record(): void
    {
        $task = Task::factory()->create(['vault_id' => $this->vault->id]);
        $mose = Contact::factory()->create(['account_id' => $this->pam->account_id, 'vault_id' => $this->vault->id]);
        $url = "{$this->url}/{$task->uuid}/links";

        $id = $this->json('POST', $url, ['type' => 'contact', 'id' => $mose->uuid])
            ->assertCreated()
            ->assertJsonStructure(['data' => ['type', 'id', 'attributes' => ['type', 'record' => ['id', 'name'], 'created_at']]])
            ->assertJsonPath('data.attributes.record.name', $mose->name)
            ->json('data.id');

        $this->json('POST', $url, ['type' => 'contact', 'id' => $mose->uuid])->assertUnprocessable()->assertJsonValidationErrors(['id']);
        $this->json('GET', $url)->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $id);
        $this->json('DELETE', "{$url}/{$id}")->assertNoContent();
        $this->json('GET', $url)->assertOk()->assertJsonCount(0, 'data');
    }

    #[Test]
    public function a_link_to_a_record_in_the_trash_is_hidden(): void
    {
        $task = Task::factory()->create(['vault_id' => $this->vault->id]);
        $link = TaskLink::factory()->create(['task_id' => $task->id]);
        $link->linkable->delete();

        $this->json('GET', "{$this->url}/{$task->uuid}")->assertOk()->assertJsonPath('data.attributes.links', []);
        $this->json('GET', "{$this->url}/{$task->uuid}/links")->assertOk()->assertJsonCount(0, 'data');
        $this->json('DELETE', "{$this->url}/{$task->uuid}/links/{$link->uuid}")->assertNotFound();
    }

    #[Test]
    public function it_validates_a_link_and_hides_another_vault(): void
    {
        $task = Task::factory()->create(['vault_id' => $this->vault->id]);

        $this->json('POST', "{$this->url}/{$task->uuid}/links", [])->assertUnprocessable()->assertJsonValidationErrors(['type', 'id']);
        $this->json('POST', "{$this->url}/{$task->uuid}/links", ['type' => 'contact', 'id' => Contact::factory()->create()->uuid])
            ->assertUnprocessable()
            ->assertJsonPath('errors.id.0', 'That record does not exist.');
        $this->json('GET', "{$this->url}/".Task::factory()->create()->uuid.'/links')->assertNotFound();
    }
}
