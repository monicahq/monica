<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api\Tasks;

use App\Models\Task;
use App\Models\TaskAssignment;
use App\Models\TaskLink;
use App\Models\TaskRelationship;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TaskControllerTest extends TestCase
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

    /** @var array<string, mixed> */
    private array $jsonStructure = [
        'type',
        'id',
        'attributes' => [
            'title', 'description', 'status', 'due_date', 'is_overdue', 'is_blocked', 'assignees', 'links', 'relationships',
            'created_by', 'completed_by', 'cancelled_by', 'completed_at', 'cancelled_at', 'created_at', 'updated_at',
        ],
        'links' => ['self'],
    ];

    #[Test]
    public function it_lists_the_tasks_of_the_vault_a_page_at_a_time(): void
    {
        $second = Task::factory()->create(['vault_id' => $this->vault->id, 'due_date' => '2027-03-01']);
        Task::factory()->create(['vault_id' => $this->vault->id, 'due_date' => '2027-02-01']);
        Task::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $this->pam->account_id])->id]);
        Task::factory()->create();

        $this->json('GET', "{$this->url}?per_page=1&page=2")
            ->assertOk()
            ->assertJsonStructure(['data' => ['*' => $this->jsonStructure], 'meta' => ['page', 'per_page', 'total']])
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $second->uuid)
            ->assertJsonPath('meta.total', 2);

        $this->json('QUERY', $this->url, ['due_before' => '2027-02-15', 'has_due_date' => true])->assertOk()->assertJsonCount(1, 'data');
    }

    #[Test]
    public function it_refuses_a_filter_it_cannot_read(): void
    {
        $this->json('GET', "{$this->url}?status=someday&overdue=maybe&due_on=tomorrow&assignee=bob&link_id=".fake()->uuid().'&sort=mood')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['status', 'overdue', 'due_on', 'assignee', 'link_type', 'sort']);
    }

    #[Test]
    public function it_creates_reads_changes_and_deletes_a_task(): void
    {
        $link = TaskLink::factory()->create(['task_id' => Task::factory()->create(['vault_id' => $this->vault->id])->id]);

        $id = $this->json('POST', $this->url, [
            'title' => '  Renew the insurance ',
            'description' => "    code\n",
            'due_date' => '2019-02-15',
            'links' => [['type' => 'contact', 'id' => $link->linkable->uuid]],
        ])
            ->assertCreated()
            ->assertJsonStructure(['data' => $this->jsonStructure])
            ->assertJsonPath('data.attributes.title', 'Renew the insurance')
            ->assertJsonPath('data.attributes.description', "    code\n")
            ->assertJsonPath('data.attributes.status', 'pending')
            ->assertJsonPath('data.attributes.due_date', '2019-02-15')
            ->assertJsonPath('data.attributes.is_overdue', true)
            ->assertJsonPath('data.attributes.assignees', [['id' => (string) $this->pam->id, 'name' => $this->pam->name]])
            ->assertJsonPath('data.attributes.links.0.type', 'contact')
            ->assertJsonPath('data.attributes.links.0.record', ['id' => $link->linkable->uuid, 'name' => $link->linkable->name])
            ->assertJsonPath('data.attributes.created_by.id', (string) $this->pam->id)
            ->json('data.id');

        $this->json('PUT', "{$this->url}/{$id}", ['due_date' => null])
            ->assertOk()
            ->assertJsonPath('data.attributes.due_date', null)
            ->assertJsonPath('data.attributes.title', 'Renew the insurance')
            ->assertJsonPath('data.attributes.description', "    code\n");

        $this->json('GET', "{$this->url}/{$id}")->assertOk()->assertJsonStructure(['data' => $this->jsonStructure]);
        $this->json('DELETE', "{$this->url}/{$id}")->assertNoContent();
        $this->json('GET', "{$this->url}/{$id}")->assertNotFound();
    }

    #[Test]
    public function an_empty_list_of_people_is_kept_empty(): void
    {
        $this->json('POST', $this->url, ['title' => 'Water the plants', 'assignees' => []])
            ->assertCreated()
            ->assertJsonPath('data.attributes.assignees', []);
    }

    #[Test]
    public function it_validates_a_task(): void
    {
        $this->json('POST', $this->url, [
            'title' => str_repeat('a', 256),
            'due_date' => 'tomorrow',
            'assignees' => ['me'],
            'links' => [['type' => 'contact']],
        ])->assertUnprocessable()->assertJsonValidationErrors(['title', 'due_date', 'assignees.0', 'links.0.id']);

        $this->json('POST', $this->url, ['title' => 'Spy', 'assignees' => [User::factory()->create()->id]])
            ->assertUnprocessable()
            ->assertJsonPath('errors.assignees.0', 'That person does not exist.');
    }

    #[Test]
    public function a_task_of_another_vault_or_account_is_not_found(): void
    {
        $elsewhere = Task::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $this->pam->account_id])->id]);
        $theirs = Task::factory()->create();

        foreach (['GET', 'PUT', 'DELETE'] as $method) {
            $this->json($method, "{$this->url}/{$elsewhere->uuid}", ['title' => 'Mine'])->assertNotFound();
            $this->json($method, "/api/v1/vaults/{$theirs->vault->slug}/tasks/{$theirs->uuid}", ['title' => 'Mine'])->assertNotFound();
        }
    }

    #[Test]
    public function a_longer_page_asks_the_database_no_more_questions(): void
    {
        $questions = function (): int {
            DB::flushQueryLog();
            DB::enableQueryLog();
            $this->json('GET', "{$this->url}?per_page=50")->assertOk();

            return count(DB::getQueryLog());
        };
        $write = function (): void {
            $task = Task::factory()->create(['vault_id' => $this->vault->id, 'created_by_user_id' => $this->pam->id]);
            TaskLink::factory()->create(['task_id' => $task->id]);
            TaskAssignment::factory()->create(['task_id' => $task->id, 'user_id' => $this->pam->id]);
            TaskRelationship::factory()->create(['task_id' => $task->id, 'related_task_id' => Task::query()->where('vault_id', $this->vault->id)->min('id')]);
        };

        $write();
        $questions();
        $forOne = $questions();

        for ($i = 0; $i < 49; $i++) {
            $write();
        }

        $this->assertSame($forOne, $questions());
    }
}
