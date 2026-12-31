<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Vaults;

use App\Models\KnowledgeFolder;
use App\Models\KnowledgeList;
use App\Models\KnowledgeListColumn;
use App\Models\User;
use App\Models\Vault;
use App\ViewModels\Vaults\KnowledgeListColumnsViewModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class KnowledgeListColumnsViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_names_the_neighbours_of_each_column_and_lets_one_go_while_another_stays(): void
    {
        $user = User::factory()->create();
        $list = KnowledgeList::factory()->create([
            'knowledge_folder_id' => KnowledgeFolder::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id])->id,
        ]);
        KnowledgeListColumn::factory()->create(['knowledge_list_id' => $list->id, 'name' => 'Name', 'position' => 1]);
        KnowledgeListColumn::factory()->create(['knowledge_list_id' => $list->id, 'name' => 'City', 'position' => 2]);

        $columns = new KnowledgeListColumnsViewModel(user: $user, list: $list)->columns();

        $this->assertEquals(['Name', 'City'], array_column($columns, 'name'));
        $this->assertTrue($columns[0]['isFirst']);
        $this->assertEquals('City', $columns[0]['next']);
        $this->assertTrue($columns[1]['canDelete']);
        $this->assertEquals('Remove the column “City”?', $columns[1]['deleteTitle']);
    }

    #[Test]
    public function it_reads_the_columns_with_as_many_queries_whatever_their_number(): void
    {
        $user = User::factory()->create();
        $list = KnowledgeList::factory()->create([
            'knowledge_folder_id' => KnowledgeFolder::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id])->id,
        ]);

        $queriesFor = function (int $columnCount) use ($user, $list): int {
            KnowledgeListColumn::factory()->count($columnCount)->create(['knowledge_list_id' => $list->id]);

            DB::flushQueryLog();
            DB::enableQueryLog();
            new KnowledgeListColumnsViewModel(user: $user, list: KnowledgeList::query()->findOrFail($list->id))->columns();
            $count = count(DB::getQueryLog());
            DB::disableQueryLog();

            return $count;
        };

        $queriesFor(1);

        $this->assertSame($queriesFor(1), $queriesFor(5));
    }

    #[Test]
    public function it_keeps_the_only_column_of_a_list(): void
    {
        $user = User::factory()->create();
        $list = KnowledgeList::factory()->create([
            'knowledge_folder_id' => KnowledgeFolder::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id])->id,
        ]);
        KnowledgeListColumn::factory()->create(['knowledge_list_id' => $list->id, 'name' => 'Name']);

        $this->assertFalse(new KnowledgeListColumnsViewModel(user: $user, list: $list)->columns()[0]['canDelete']);
    }
}
