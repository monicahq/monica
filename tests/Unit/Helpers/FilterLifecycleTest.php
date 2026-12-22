<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Enums\FieldTypeEnum;
use App\Enums\VersionStatusEnum;
use App\Helpers\FilterDefinition;
use App\Helpers\FilterScope;
use App\Models\Field;
use App\Models\Section;
use App\Models\StructureVersionSection;
use App\Models\Template;
use App\Models\User;
use App\Models\ValueList;
use App\Models\ValueListItem;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Override;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Helpers\BuildsVersionedTemplates;
use Tests\TestCase;

final class FilterLifecycleTest extends TestCase
{
    use BuildsVersionedTemplates;
    use RefreshDatabase;

    private User $user;

    private Vault $vault;

    private Template $friend;

    private Section $section;

    #[Override]
    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->vault = Vault::factory()->create(['account_id' => $this->user->account_id]);
        $this->friend = $this->templateFor($this->user, 'Friend');
        $this->section = $this->sectionFor($this->user, 'Personal information');
    }

    #[Test]
    public function it_keeps_a_condition_on_a_renamed_field(): void
    {
        $first = $this->sectionVersionOf($this->section, [['key' => 'city', 'label' => 'City', 'type' => FieldTypeEnum::Text]]);
        $old = $this->versionOf($this->friend, [$first], VersionStatusEnum::Retired);
        $this->valueOf($this->contactOn($this->vault, $old, 'Jim'), $first->fields->first(), ['value_string' => 'Scranton']);
        $condition = $this->fieldCondition($first->fields->first(), 'is', 'Scranton');

        $renamed = $this->sectionVersionOf($this->section, [['key' => 'city', 'label' => 'Home town', 'type' => FieldTypeEnum::Text]], 2);
        $this->valueOf($this->contactOn($this->vault, $this->versionOf($this->friend, [$renamed], number: 2), 'Pam'), $renamed->fields->first(), ['value_string' => 'Scranton']);

        $this->assertSame(['Jim', 'Pam'], $this->namesMatching($this->user, $this->vault, $this->tree($condition)));
    }

    #[Test]
    public function it_keeps_a_condition_on_a_field_of_a_renamed_section(): void
    {
        $sectionVersion = $this->sectionVersionOf($this->section, [['key' => 'city', 'type' => FieldTypeEnum::Text]]);
        $version = $this->versionOf($this->friend, [$sectionVersion]);
        $field = $sectionVersion->fields->first();
        $this->valueOf($this->contactOn($this->vault, $version, 'Jim'), $field, ['value_string' => 'Scranton']);
        $condition = $this->fieldCondition($field, 'is', 'Scranton');

        $this->section->update(['name' => 'Where they live']);

        $this->assertSame(['Jim'], $this->namesMatching($this->user, $this->vault, $this->tree($condition)));
    }

    #[Test]
    public function it_keeps_a_condition_on_a_renamed_template(): void
    {
        $version = $this->versionOf($this->friend, []);
        $this->contactOn($this->vault, $version, 'Jim');
        $condition = ['criterion' => 'template', 'operator' => 'is', 'value' => $this->friend->uuid];

        $this->friend->update(['name' => 'Close friend']);

        $this->assertSame(['Jim'], $this->namesMatching($this->user, $this->vault, $this->tree($condition)));
    }

    #[Test]
    public function it_resolves_the_field_in_a_new_version_of_its_section(): void
    {
        $first = $this->sectionVersionOf($this->section, [['key' => 'city', 'type' => FieldTypeEnum::Text]]);
        $old = $this->versionOf($this->friend, [$first], VersionStatusEnum::Retired);
        $second = $this->sectionVersionOf($this->section, [['key' => 'city', 'type' => FieldTypeEnum::Text]], 2);
        $new = $this->versionOf($this->friend, [$second], number: 2);
        $this->valueOf($this->contactOn($this->vault, $old, 'Jim'), $first->fields->first(), ['value_string' => 'Scranton']);
        $this->valueOf($this->contactOn($this->vault, $new, 'Pam'), $second->fields->first(), ['value_string' => 'Scranton']);

        $this->assertSame(['Jim', 'Pam'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($first->fields->first(), 'is', 'Scranton'))));
    }

    #[Test]
    public function it_includes_a_shared_section_added_to_another_template(): void
    {
        $sectionVersion = $this->sectionVersionOf($this->section, [['key' => 'city', 'type' => FieldTypeEnum::Text]]);
        $friendVersion = $this->versionOf($this->friend, [$sectionVersion]);
        $field = $sectionVersion->fields->first();
        $this->valueOf($this->contactOn($this->vault, $friendVersion, 'Jim'), $field, ['value_string' => 'Scranton']);
        $condition = $this->fieldCondition($field, 'is', 'Scranton');

        $clientVersion = $this->versionOf($this->templateFor($this->user, 'Client'), [$sectionVersion]);
        $this->valueOf($this->contactOn($this->vault, $clientVersion, 'Pam'), $field, ['value_string' => 'Scranton']);

        $this->assertSame(['Jim', 'Pam'], $this->namesMatching($this->user, $this->vault, $this->tree($condition)));
    }

    #[Test]
    public function it_leaves_out_an_independent_field_of_the_same_label(): void
    {
        $sectionVersion = $this->sectionVersionOf($this->section, [['key' => 'city', 'label' => 'City', 'type' => FieldTypeEnum::Text]]);
        $this->valueOf($this->contactOn($this->vault, $this->versionOf($this->friend, [$sectionVersion]), 'Jim'), $sectionVersion->fields->first(), ['value_string' => 'Scranton']);
        $other = $this->sectionVersionOf($this->sectionFor($this->user, 'Work'), [['key' => 'city', 'label' => 'City', 'type' => FieldTypeEnum::Text]]);
        $this->valueOf($this->contactOn($this->vault, $this->versionOf($this->templateFor($this->user, 'Client'), [$other]), 'Pam'), $other->fields->first(), ['value_string' => 'Scranton']);

        $this->assertSame(['Jim'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($sectionVersion->fields->first(), 'is', 'Scranton'))));
    }

    #[Test]
    public function it_reevaluates_a_contact_who_changes_template(): void
    {
        $friendVersion = $this->versionOf($this->friend, []);
        $clientVersion = $this->versionOf($this->templateFor($this->user, 'Client'), []);
        $jim = $this->contactOn($this->vault, $friendVersion, 'Jim');
        $condition = ['criterion' => 'template', 'operator' => 'is', 'value' => $this->friend->uuid];

        $jim->update(['structure_version_id' => $clientVersion->id]);

        $this->assertSame([], $this->namesMatching($this->user, $this->vault, $this->tree($condition)));
    }

    #[Test]
    public function it_still_reads_a_field_removed_from_the_latest_version(): void
    {
        $first = $this->sectionVersionOf($this->section, [['key' => 'city', 'type' => FieldTypeEnum::Text]]);
        $old = $this->versionOf($this->friend, [$first], VersionStatusEnum::Retired);
        $this->versionOf($this->friend, [$this->sectionVersionOf($this->section, [['key' => 'phone', 'type' => FieldTypeEnum::Text]], 2)], number: 2);
        $this->valueOf($this->contactOn($this->vault, $old, 'Jim'), $first->fields->first(), ['value_string' => 'Scranton']);

        $this->assertSame(['Jim'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($first->fields->first(), 'is', 'Scranton'))));
    }

    #[Test]
    public function it_holds_a_retired_field_only_after_the_last_contact_in_this_vault_moves_off_it(): void
    {
        $section = $this->sectionVersionOf($this->section, [['key' => 'city', 'type' => FieldTypeEnum::Text]]);
        $old = $this->versionOf($this->friend, [$section], VersionStatusEnum::Retired);
        $new = $this->versionOf($this->friend, [], number: 2);
        $condition = $this->fieldCondition($section->fields->first(), 'is', 'Scranton');
        $other = Vault::factory()->create(['account_id' => $this->user->account_id]);
        $this->contactOn($other, $old, 'Oscar');
        $jim = $this->contactOn($this->vault, $old, 'Jim');
        $pam = $this->contactOn($this->vault, $old, 'Pam');

        $jim->update(['structure_version_id' => $new->id]);
        $this->assertTrue($this->definition($condition)->isSavable());
        $pam->update(['structure_version_id' => $new->id]);
        $this->assertTrue($this->definition($condition)->isOnHold());
        $pam->update(['structure_version_id' => $old->id]);
        $this->assertTrue($this->definition($condition)->isSavable());
    }

    #[Test]
    public function it_puts_a_condition_on_hold_when_no_version_holds_its_field_any_more(): void
    {
        $sectionVersion = $this->sectionVersionOf($this->section, [['key' => 'city', 'type' => FieldTypeEnum::Text]]);
        $version = $this->versionOf($this->friend, [$sectionVersion]);
        $condition = $this->fieldCondition($sectionVersion->fields->first(), 'is', 'Scranton');

        StructureVersionSection::query()->where('structure_version_id', $version->id)->delete();

        $this->assertTrue($this->definition($condition)->isOnHold());
    }

    #[Test]
    public function it_does_not_redirect_a_condition_to_a_new_field_of_the_same_label(): void
    {
        $first = $this->sectionVersionOf($this->section, [['key' => 'city', 'label' => 'City', 'type' => FieldTypeEnum::Text]]);
        $condition = $this->fieldCondition($first->fields->first(), 'is', 'Scranton');
        $second = $this->sectionVersionOf($this->section, [['key' => 'city_2', 'label' => 'City', 'type' => FieldTypeEnum::Text]], 2);
        $this->valueOf($this->contactOn($this->vault, $this->versionOf($this->friend, [$second], number: 2), 'Pam'), $second->fields->first(), ['value_string' => 'Scranton']);

        $this->assertTrue($this->definition($condition)->isOnHold());
    }

    #[Test]
    public function it_puts_a_condition_on_hold_when_the_field_changes_its_value_list(): void
    {
        $diets = ValueList::factory()->create(['account_id' => $this->user->account_id]);
        $meals = ValueList::factory()->create(['account_id' => $this->user->account_id]);
        $vegan = ValueListItem::factory()->create(['value_list_id' => $diets->id, 'label' => 'Vegan']);
        $first = $this->sectionVersionOf($this->section, [['key' => 'diet', 'type' => FieldTypeEnum::Select, 'value_list_id' => $diets->id]]);
        $this->versionOf($this->friend, [$first], VersionStatusEnum::Retired);
        $this->versionOf($this->friend, [$this->sectionVersionOf($this->section, [['key' => 'diet', 'type' => FieldTypeEnum::Select, 'value_list_id' => $meals->id]], 2)], number: 2);

        $this->assertTrue($this->definition($this->fieldCondition($first->fields->first(), 'is', $vegan->id))->isOnHold());
    }

    #[Test]
    public function it_keeps_a_condition_on_a_renamed_item(): void
    {
        [$field, $vegan] = $this->dietField();
        $this->valueOf($this->contactOn($this->vault, $field->sectionVersion->structureVersions()->first(), 'Oscar'), $field, ['value_list_item_id' => $vegan->id]);
        $condition = $this->fieldCondition($field, 'is', $vegan->id);

        $vegan->update(['label' => 'Plant based']);

        $this->assertSame(['Oscar'], $this->namesMatching($this->user, $this->vault, $this->tree($condition)));
    }

    #[Test]
    public function it_puts_a_condition_on_hold_when_its_item_is_deleted(): void
    {
        [$field, $vegan] = $this->dietField();
        $condition = $this->fieldCondition($field, 'is', $vegan->id);

        $vegan->delete();

        $this->assertTrue($this->definition($condition)->isOnHold());
    }

    #[Test]
    public function it_puts_a_condition_on_hold_when_its_template_is_deleted(): void
    {
        $this->versionOf($this->friend, []);
        $condition = ['criterion' => 'template', 'operator' => 'is', 'value' => $this->friend->uuid];

        $this->friend->delete();

        $this->assertTrue($this->definition($condition)->isOnHold());
    }

    /** @return array{0: Field, 1: ValueListItem} */
    private function dietField(): array
    {
        $diets = ValueList::factory()->create(['account_id' => $this->user->account_id]);
        $vegan = ValueListItem::factory()->create(['value_list_id' => $diets->id, 'label' => 'Vegan']);
        $sectionVersion = $this->sectionVersionOf($this->section, [['key' => 'diet', 'type' => FieldTypeEnum::Select, 'value_list_id' => $diets->id]]);
        $this->versionOf($this->friend, [$sectionVersion]);

        return [$sectionVersion->fields->first(), $vegan];
    }

    /**
     * @param  array<string, mixed>  $condition
     * @return array<string, mixed>
     */
    private function tree(array $condition): array
    {
        return ['match' => 'all', 'conditions' => [$condition]];
    }

    /** @param  array<string, mixed>  $condition */
    private function definition(array $condition): FilterDefinition
    {
        return new FilterDefinition(tree: $this->tree($condition), scope: new FilterScope(user: $this->user, vault: $this->vault));
    }
}
