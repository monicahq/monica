<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Vaults;

use App\Models\KnowledgeFolder;
use App\Models\KnowledgeNote;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class KnowledgeRenameTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_closes_an_unchanged_name_without_saving_it(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $folder = KnowledgeFolder::factory()->create(['vault_id' => $vault->id, 'name' => 'Office']);
        $note = KnowledgeNote::factory()->create(['knowledge_folder_id' => $folder->id, 'title' => 'Dundies']);

        $leave = '@blur="if (renaming && $el.value === $el.defaultValue) { renaming = false } else if (renaming) { $el.form.requestSubmit() }"';

        $this->actingAs($user)->get(route('knowledge.notes.show', [$vault, $note]))
            ->assertOk()
            ->assertSeeInOrder([
                'aria-label="Folder name"', $leave,
                'aria-label="Title"', $leave,
            ], escape: false);
    }
}
