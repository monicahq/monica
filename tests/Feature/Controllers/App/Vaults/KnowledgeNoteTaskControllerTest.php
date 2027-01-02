<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Vaults;

use App\Actions\ToggleKnowledgeNoteTask;
use App\Models\KnowledgeFolder;
use App\Models\KnowledgeNote;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class KnowledgeNoteTaskControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_ticks_a_task_of_a_note(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $note = KnowledgeNote::factory()->create([
            'knowledge_folder_id' => KnowledgeFolder::factory()->create(['vault_id' => $vault->id])->id,
            'body' => '- [ ] Buy trophies',
        ]);

        $this->actingAs($user)->put(route('knowledge.noteTasks.update', [$vault, $note]), ['task' => 1, 'body_hash' => ToggleKnowledgeNoteTask::hash('- [ ] Buy trophies')])
            ->assertRedirect(route('knowledge.notes.show', [$vault, $note]).'#task-1');

        $this->assertEquals('- [x] Buy trophies', $note->refresh()->body);
    }

    #[Test]
    public function it_returns_to_the_task_that_was_ticked(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $body = "- [ ] Buy trophies\n- [ ] Book Chili's";
        $note = KnowledgeNote::factory()->create([
            'knowledge_folder_id' => KnowledgeFolder::factory()->create(['vault_id' => $vault->id])->id,
            'body' => $body,
        ]);

        $this->actingAs($user)->put(route('knowledge.noteTasks.update', [$vault, $note]), ['task' => 2, 'body_hash' => ToggleKnowledgeNoteTask::hash($body)])
            ->assertRedirect(route('knowledge.notes.show', [$vault, $note]).'#task-2');

        $this->get(route('knowledge.notes.show', [$vault, $note]))
            ->assertSee('id="task-2"', escape: false);
    }

    #[Test]
    public function it_refuses_a_task_number_that_is_not_one(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $note = KnowledgeNote::factory()->create(['knowledge_folder_id' => KnowledgeFolder::factory()->create(['vault_id' => $vault->id])->id]);

        $this->actingAs($user)->put(route('knowledge.noteTasks.update', [$vault, $note]), ['task' => 'first'])
            ->assertSessionHasErrors(['task', 'body_hash']);
    }
}
