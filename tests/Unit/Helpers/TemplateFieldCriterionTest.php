<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Enums\FieldTypeEnum;
use App\Enums\RelationTargetEnum;
use App\Models\Field;
use App\Models\File;
use App\Models\StructureVersion;
use App\Models\User;
use App\Models\ValueList;
use App\Models\ValueListItem;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Helpers\BuildsVersionedTemplates;
use Tests\TestCase;

final class TemplateFieldCriterionTest extends TestCase
{
    use BuildsVersionedTemplates;
    use RefreshDatabase;

    private User $user;

    private Vault $vault;

    private StructureVersion $version;

    /** @var Collection<string, Field> */
    private Collection $fields;

    private ValueList $diets;

    #[Test]
    public function it_compares_text_without_regard_to_case_in_any_alphabet(): void
    {
        $this->build();
        $michael = $this->contactOn($this->vault, $this->version, 'Michael');
        $dwight = $this->contactOn($this->vault, $this->version, 'Dwight');
        $this->contactOn($this->vault, $this->version, 'Toby');
        $this->valueOf($michael, $this->fields['company'], ['value_string' => 'Dunder Mifflin Scranton']);
        $this->valueOf($dwight, $this->fields['company'], ['value_string' => 'ÉCOLE de Schrute']);

        $this->assertSame(['Michael'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['company'], 'contains', 'MIFFLIN'))));
        $this->assertSame(['Dwight'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['company'], 'starts_with', 'école'))));
        $this->assertSame(['Dwight'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['company'], 'is_not', 'dunder mifflin scranton'))));
        $this->assertSame([], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['company'], 'contains', '%'))));
    }

    #[Test]
    public function it_finds_a_domain_in_an_email_address_and_a_web_address(): void
    {
        $this->build();
        $jim = $this->contactOn($this->vault, $this->version, 'Jim');
        $ryan = $this->contactOn($this->vault, $this->version, 'Ryan');
        $this->valueOf($jim, $this->fields['email'], ['value_string' => 'jim@dundermifflin.com']);
        $this->valueOf($ryan, $this->fields['email'], ['value_string' => 'ryan@wuphf.com']);
        $this->valueOf($ryan, $this->fields['website'], ['value_string' => 'https://www.dundermifflin.com/paper']);

        $this->assertSame(['Jim'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['email'], 'domain_is', 'DunderMifflin.com'))));
        $this->assertSame(['Ryan'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['website'], 'domain_is', 'dundermifflin.com'))));
    }

    #[Test]
    public function it_compares_numbers_as_numbers_and_counts_zero_as_a_value(): void
    {
        $this->build();
        $this->valueOf($this->contactOn($this->vault, $this->version, 'Creed'), $this->fields['age'], ['value_number' => 82]);
        $this->valueOf($this->contactOn($this->vault, $this->version, 'Kevin'), $this->fields['age'], ['value_number' => 9]);
        $this->valueOf($this->contactOn($this->vault, $this->version, 'Baby'), $this->fields['age'], ['value_number' => 0]);
        $this->contactOn($this->vault, $this->version, 'Toby');

        $this->assertSame(['Creed'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['age'], 'greater_than', 10))));
        $this->assertSame(['Baby', 'Kevin'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['age'], 'between', [9, 0]))));
        $this->assertSame(['Toby'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['age'], 'is_empty'))));
    }

    #[Test]
    public function it_counts_false_as_a_value_of_a_yes_or_no_field(): void
    {
        $this->build();
        $this->valueOf($this->contactOn($this->vault, $this->version, 'Angela'), $this->fields['vegetarian'], ['value_boolean' => true]);
        $this->valueOf($this->contactOn($this->vault, $this->version, 'Kevin'), $this->fields['vegetarian'], ['value_boolean' => false]);
        $this->contactOn($this->vault, $this->version, 'Toby');

        $this->assertSame(['Kevin'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['vegetarian'], 'is_false'))));
        $this->assertSame(['Angela', 'Kevin'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['vegetarian'], 'is_not_empty'))));
    }

    #[Test]
    public function it_compares_choices_by_the_item_and_not_its_label(): void
    {
        $this->build();
        [$vegan, $meat] = [$this->item('Vegan'), $this->item('Meat')];
        $this->valueOf($this->contactOn($this->vault, $this->version, 'Oscar'), $this->fields['diet'], ['value_list_item_id' => $vegan->id]);
        $this->valueOf($this->contactOn($this->vault, $this->version, 'Stanley'), $this->fields['diet'], ['value_list_item_id' => $meat->id]);
        $vegan->update(['label' => 'Plants only']);

        $this->assertSame(['Oscar'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['diet'], 'is', $vegan->id))));
        $this->assertSame(['Stanley'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['diet'], 'is_none_of', [$vegan->id]))));
    }

    #[Test]
    public function it_reads_any_all_and_none_of_a_multiple_choice(): void
    {
        $this->build();
        [$vegan, $meat] = [$this->item('Vegan'), $this->item('Meat')];
        $this->valueOf($this->contactOn($this->vault, $this->version, 'Oscar'), $this->fields['hobbies'], ['value_list_item_ids' => [$vegan->id, $meat->id]]);
        $this->valueOf($this->contactOn($this->vault, $this->version, 'Angela'), $this->fields['hobbies'], ['value_list_item_ids' => [$vegan->id]]);
        $this->valueOf($this->contactOn($this->vault, $this->version, 'Kevin'), $this->fields['hobbies'], ['value_list_item_ids' => []]);

        $this->assertSame(['Angela', 'Oscar'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['hobbies'], 'contains_any', [$vegan->id]))));
        $this->assertSame(['Oscar'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['hobbies'], 'contains_all', [$vegan->id, $meat->id]))));
        $this->assertSame(['Angela'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['hobbies'], 'contains_none', [$meat->id]))));
        $this->assertSame(['Kevin'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['hobbies'], 'is_empty'))));
    }

    #[Test]
    public function it_follows_a_relation_to_the_record_it_names(): void
    {
        $this->build();
        $david = $this->contactOn($this->vault, $this->version, 'David');
        $this->valueOf($this->contactOn($this->vault, $this->version, 'Michael'), $this->fields['mentor'], ['related_contact_id' => $david->id]);
        $this->contactOn($this->vault, $this->version, 'Toby');

        $this->assertSame(['Michael'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['mentor'], 'is_linked_to', $david->uuid))));
    }

    #[Test]
    public function it_tells_a_file_from_none(): void
    {
        $this->build();
        $file = File::factory()->create(['account_id' => $this->user->account_id, 'vault_id' => $this->vault->id]);
        $this->valueOf($this->contactOn($this->vault, $this->version, 'Pam'), $this->fields['portrait'], ['value_file_id' => $file->id]);
        $this->contactOn($this->vault, $this->version, 'Toby');

        $this->assertSame(['Pam'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['portrait'], 'has_file'))));
        $this->assertSame(['Toby'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['portrait'], 'has_no_file'))));
    }

    #[Test]
    public function it_compares_one_part_of_an_address_and_needs_every_address_to_differ_for_a_negative(): void
    {
        $this->build();
        $holly = $this->contactOn($this->vault, $this->version, 'Holly');
        $this->valueOf($holly, $this->fields['address'], ['value_json' => ['city' => 'Montréal', 'street' => 'Scranton road']]);
        $this->valueOf($holly, $this->fields['address'], ['value_json' => ['city' => 'Paris']]);
        $this->valueOf($this->contactOn($this->vault, $this->version, 'Karen'), $this->fields['address'], ['value_json' => ['city' => 'Utica']]);
        $this->valueOf($this->contactOn($this->vault, $this->version, 'Toby'), $this->fields['address'], ['value_json' => ['street' => 'Costa Rica']]);

        $city = ['part' => 'city'];

        $this->assertSame(['Holly'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['address'], 'is', 'MONTRÉAL', $city))));
        $this->assertSame(['Karen'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['address'], 'is_not', 'montréal', $city))));
        $this->assertSame([], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['address'], 'contains', 'scranton', $city))));
    }

    #[Test]
    public function it_tells_an_empty_field_from_one_the_template_does_not_have(): void
    {
        $this->build();
        $other = $this->versionOf($this->templateFor($this->user, 'Client'), [$this->sectionVersionOf($this->sectionFor($this->user, 'Sales'), [['key' => 'quota', 'type' => FieldTypeEnum::Number]])]);
        $this->valueOf($this->contactOn($this->vault, $this->version, 'Michael'), $this->fields['company'], ['value_string' => 'Dunder Mifflin']);
        $this->valueOf($this->contactOn($this->vault, $this->version, 'Toby'), $this->fields['company'], ['value_string' => '']);
        $this->contactOn($this->vault, $other, 'Jan');

        $this->assertSame(['Toby'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['company'], 'is_empty'))));
        $this->assertSame(['Jan'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['company'], 'does_not_exist_in_template'))));
        $this->assertSame(['Michael', 'Toby'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['company'], 'exists_in_template'))));
        $this->assertSame(['Jan', 'Toby'], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['company'], 'has_no_known_value'))));
        $this->assertSame([], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['company'], 'is_not', 'dunder mifflin'))));
    }

    #[Test]
    public function it_leaves_out_a_detached_value(): void
    {
        $this->build();
        $this->valueOf($this->contactOn($this->vault, $this->version, 'Roy'), $this->fields['company'], ['value_string' => 'Warehouse', 'is_detached' => true]);

        $this->assertSame([], $this->namesMatching($this->user, $this->vault, $this->tree($this->fieldCondition($this->fields['company'], 'is', 'warehouse'))));
    }

    #[Test]
    public function it_holds_when_any_of_several_fields_holds(): void
    {
        $this->build();
        $this->valueOf($this->contactOn($this->vault, $this->version, 'Jim'), $this->fields['company'], ['value_string' => 'Athlead']);
        $this->valueOf($this->contactOn($this->vault, $this->version, 'Darryl'), $this->fields['nickname'], ['value_string' => 'Athlead']);
        $condition = $this->fieldCondition($this->fields['company'], 'is', 'athlead');
        $condition['fields'][] = $this->fieldCondition($this->fields['nickname'], 'is')['fields'][0];

        $this->assertSame(['Darryl', 'Jim'], $this->namesMatching($this->user, $this->vault, $this->tree($condition)));
    }

    /**
     * @param  array<string, mixed>  $condition
     * @return array<string, mixed>
     */
    private function tree(array $condition): array
    {
        return ['match' => 'all', 'conditions' => [$condition]];
    }

    private function item(string $label): ValueListItem
    {
        return ValueListItem::factory()->create(['value_list_id' => $this->diets->id, 'label' => $label]);
    }

    private function build(): void
    {
        $this->user = User::factory()->create();
        $this->vault = Vault::factory()->create(['account_id' => $this->user->account_id]);
        $this->diets = ValueList::factory()->create(['account_id' => $this->user->account_id]);

        $sectionVersion = $this->sectionVersionOf($this->sectionFor($this->user, 'Personal information'), [
            ['key' => 'company', 'type' => FieldTypeEnum::Text],
            ['key' => 'nickname', 'type' => FieldTypeEnum::Text],
            ['key' => 'email', 'type' => FieldTypeEnum::Email],
            ['key' => 'website', 'type' => FieldTypeEnum::Url],
            ['key' => 'age', 'type' => FieldTypeEnum::Number],
            ['key' => 'vegetarian', 'type' => FieldTypeEnum::Boolean],
            ['key' => 'diet', 'type' => FieldTypeEnum::Select, 'value_list_id' => $this->diets->id],
            ['key' => 'hobbies', 'type' => FieldTypeEnum::Multiselect, 'value_list_id' => $this->diets->id],
            ['key' => 'mentor', 'type' => FieldTypeEnum::Relation, 'relation_target' => RelationTargetEnum::Contact],
            ['key' => 'portrait', 'type' => FieldTypeEnum::Image],
            ['key' => 'address', 'type' => FieldTypeEnum::Address],
        ]);

        $this->fields = $sectionVersion->fields->keyBy('key');
        $this->version = $this->versionOf($this->templateFor($this->user, 'Friend'), [$sectionVersion]);
    }
}
