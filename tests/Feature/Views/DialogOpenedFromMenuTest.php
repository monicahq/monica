<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views;

use App\Models\KnowledgeFolder;
use App\Models\KnowledgeList;
use App\Models\KnowledgeListColumn;
use App\Models\KnowledgeListItem;
use App\Models\LifeEventCategory;
use App\Models\Possession;
use App\Models\SmartList;
use App\Models\User;
use App\Models\Vault;
use Dom\HTMLDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class DialogOpenedFromMenuTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_focuses_the_menu_button_before_a_dialog_of_the_knowledge_section_opens(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $folder = KnowledgeFolder::factory()->create(['vault_id' => $vault->id]);
        KnowledgeFolder::factory()->create(['vault_id' => $vault->id]);
        $list = KnowledgeList::factory()->create(['knowledge_folder_id' => $folder->id]);
        KnowledgeListColumn::factory()->count(2)->create(['knowledge_list_id' => $list->id]);
        KnowledgeListItem::factory()->create(['knowledge_list_id' => $list->id]);

        $this->actingAs($user);

        $this->assertDialogsReturnToTheirMenu(route('knowledge.lists.show', [$vault, $list]), ['New folder', 'Delete folder', 'Delete']);
        $this->assertDialogsReturnToTheirMenu(route('knowledge.listColumns.index', [$vault, $list]), ['Remove']);
    }

    #[Test]
    public function it_focuses_the_menu_button_before_the_dialog_deleting_a_smart_list_opens(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id]);

        $this->actingAs($user);

        $this->assertDialogsReturnToTheirMenu(route('smartLists.show', [$vault, $smartList]), ['Delete']);
    }

    #[Test]
    public function it_focuses_the_menu_button_before_a_dialog_of_a_life_event_category_opens(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $category = LifeEventCategory::factory()->create(['account_id' => $user->account_id]);

        $this->actingAs($user);

        $this->assertDialogsReturnToTheirMenu(route('settings.lifeEventTypes.category', $category), ['Switch off', 'Delete this category']);
    }

    #[Test]
    public function it_focuses_the_menu_button_before_the_dialog_deleting_a_possession_opens(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $possession = Possession::factory()->create(['vault_id' => $vault->id]);

        $this->actingAs($user);

        $this->assertDialogsReturnToTheirMenu(route('possessions.show', [$vault, $possession]), ['Delete this possession'], 'trigger');
    }

    /** @param array<int, string> $expected */
    private function assertDialogsReturnToTheirMenu(string $url, array $expected, string $menuButton = 'menuTrigger'): void
    {
        $html = $this->get($url)->assertOk()->getContent();
        $openers = [];

        foreach (HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelectorAll('[role="menu"] [role="menuitem"]') as $item) {
            $click = $item->getAttribute('@click') ?? $item->getAttribute('@click.prevent') ?? '';

            if (str_contains($click, 'open = true')) {
                $openers[mb_trim($item->textContent)] = $click;
            }
        }

        foreach ($expected as $label) {
            $this->assertArrayHasKey($label, $openers);
            $this->assertStringContainsString("\$refs.{$menuButton}.focus(); open = true", $openers[$label]);
        }
    }
}
