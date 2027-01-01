<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\KnowledgeListCells;
use App\Models\KnowledgeList;
use App\Models\KnowledgeListCell;
use App\Models\KnowledgeListColumn;
use App\Models\KnowledgeListItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class KnowledgeListCellsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_writes_every_cell_and_touches_the_list_once(): void
    {
        $this->travelTo('2026-11-01 09:00:00');

        $list = KnowledgeList::factory()->create(['title' => 'Dunder Mifflin clients']);
        $columns = KnowledgeListColumn::factory()->count(5)->create(['knowledge_list_id' => $list->id]);
        $item = KnowledgeListItem::factory()->create(['knowledge_list_id' => $list->id]);
        KnowledgeListCell::factory()->create(['knowledge_list_item_id' => $item->id, 'knowledge_list_column_id' => $columns[0]->id, 'value' => 'Blue Cross']);
        KnowledgeListCell::factory()->create(['knowledge_list_item_id' => $item->id, 'knowledge_list_column_id' => $columns[4]->id, 'value' => 'Scranton']);

        $this->travelTo('2026-11-02 09:00:00');
        DB::enableQueryLog();

        KnowledgeListCells::write($item, [
            $columns[0]->id => 'Lackawanna County',
            $columns[1]->id => 'Michael Scott',
            $columns[2]->id => 'Paper',
            $columns[3]->id => 'Annual',
            $columns[4]->id => null,
        ]);

        $listUpdates = array_filter(
            array_column(DB::getQueryLog(), 'query'),
            fn (string $query): bool => preg_match('/^update [`"]knowledge_lists[`"]/', $query) === 1,
        );

        $this->assertCount(1, $listUpdates);
        $this->assertSame('2026-11-02 09:00:00', $list->refresh()->updated_at->toDateTimeString());
        $this->assertSame(
            ['Lackawanna County', 'Michael Scott', 'Paper', 'Annual'],
            $item->cells()->orderBy('knowledge_list_column_id')->pluck('value')->all(),
        );
    }
}
