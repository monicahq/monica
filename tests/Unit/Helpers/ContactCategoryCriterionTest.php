<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Enums\FieldTypeEnum;
use App\Enums\ValueListEnum;
use App\Helpers\FilterDefinition;
use App\Helpers\FilterQuery;
use App\Helpers\FilterScope;
use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\User;
use App\Models\ValueList;
use App\Models\ValueListItem;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Helpers\BuildsVersionedTemplates;
use Tests\TestCase;

final class ContactCategoryCriterionTest extends TestCase
{
    use BuildsVersionedTemplates;
    use RefreshDatabase;

    #[Test]
    public function it_reads_the_categories_a_contact_holds(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $categories = ValueList::factory()->supplied(ValueListEnum::ContactCategories)->create(['account_id' => $user->account_id]);
        $sales = ValueListItem::factory()->create(['value_list_id' => $categories->id, 'label' => 'Sales']);
        $accounting = ValueListItem::factory()->create(['value_list_id' => $categories->id, 'label' => 'Accounting']);
        $section = $this->sectionVersionOf($this->sectionFor($user, 'Work'), [['key' => 'category', 'type' => FieldTypeEnum::Multiselect, 'value_list_id' => $categories->id]]);
        $version = $this->versionOf($this->templateFor($user, 'Colleague'), [$section]);
        $field = $section->fields->first();
        $this->held($this->contactOn($vault, $version, 'Jim'), $field, [$sales->id]);
        $this->held($this->contactOn($vault, $version, 'Oscar'), $field, [$accounting->id, $sales->id]);
        $this->contactOn($vault, $version, 'Toby');

        $this->assertSame(['Jim', 'Oscar'], $this->matching($user, $vault, 'has_any_of', [$sales->id]));
        $this->assertSame(['Oscar'], $this->matching($user, $vault, 'has_all_of', [$sales->id, $accounting->id]));
        $this->assertSame(['Jim', 'Toby'], $this->matching($user, $vault, 'has_none_of', [$accounting->id]));
        $this->assertSame(['Toby'], $this->matching($user, $vault, 'has_none', null));
    }

    #[Test]
    public function it_ignores_a_category_held_in_a_sensitive_repeater_for_a_caller_who_may_not_reach_it(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $categories = ValueList::factory()->supplied(ValueListEnum::ContactCategories)->create(['account_id' => $user->account_id]);
        $therapy = ValueListItem::factory()->create(['value_list_id' => $categories->id, 'label' => 'In therapy']);
        $section = $this->sectionVersionOf($this->sectionFor($user, 'Medical'), [
            ['key' => 'sessions', 'type' => FieldTypeEnum::Repeater, 'is_repeatable' => true, 'is_sensitive' => true],
            ['key' => 'category', 'type' => FieldTypeEnum::Multiselect, 'value_list_id' => $categories->id, 'parent' => 'sessions'],
        ]);
        $version = $this->versionOf($this->templateFor($user, 'Friend'), [$section]);
        $this->held($this->contactOn($vault, $version, 'Michael'), $section->fields->firstWhere('key', 'category'), [$therapy->id]);
        $tree = ['match' => 'all', 'conditions' => [['criterion' => 'category', 'operator' => 'has_any_of', 'value' => [$therapy->id]]]];
        $withheld = new FilterDefinition(tree: $tree, scope: new FilterScope(user: $user, vault: $vault, reachesSensitiveFields: false));

        $this->assertSame(['Michael'], $this->namesMatching($user, $vault, $tree));
        $this->assertSame(0, new FilterQuery(definition: $withheld)->contacts()->count());
    }

    /** @param  list<int>  $items */
    private function held(Contact $contact, Field $field, array $items): FieldValue
    {
        return $this->valueOf($contact, $field, ['value_list_item_ids' => $items]);
    }

    /**
     * @param  list<int>|null  $value
     * @return list<string>
     */
    private function matching(User $user, Vault $vault, string $operator, ?array $value): array
    {
        return $this->namesMatching($user, $vault, ['match' => 'all', 'conditions' => [['criterion' => 'category', 'operator' => $operator, 'value' => $value]]]);
    }
}
