<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Enums\FieldTypeEnum;
use App\Enums\RelationTargetEnum;
use App\Enums\ReminderCadenceEnum;
use App\Models\Contact;
use App\Models\Entity;
use App\Models\EntityType;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\FieldValueRow;
use App\Models\File;
use App\Models\Reminder;
use App\Models\Section;
use App\Models\SectionVersion;
use App\Models\StructureVersion;
use App\Models\StructureVersionPage;
use App\Models\StructureVersionSection;
use App\Models\User;
use App\Models\ValueList;
use App\Models\ValueListItem;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Dav\Structure;
use Tests\TestCase;

final class ContactPagesControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<int|string, mixed> */
    private array $jsonStructure = [
        'data' => [
            'type',
            'id',
            'attributes' => [
                'structure_version_id',
                'pages' => [
                    '*' => [
                        'id',
                        'key',
                        'label',
                        'position',
                        'sections' => [
                            '*' => [
                                'id',
                                'title',
                                'position',
                                'fields' => [
                                    '*' => ['id', 'key', 'label', 'type', 'is_required', 'is_sensitive', 'is_hidden', 'stores_value', 'help_text', 'value', 'input', 'value_label', 'unlabelled_value', 'choices', 'address_lines', 'reminder', 'record', 'file', 'rows', 'offer', 'reminder_input'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'links' => ['self', 'web'],
        ],
    ];

    #[Test]
    public function it_shows_every_page_of_a_contact_with_its_sections_and_values(): void
    {
        [$user, $vault, $dwight, $fields] = $this->dwight();

        FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['nickname']->id, 'value_string' => 'Assistant to the regional manager']);
        FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['desk']->id, 'value_string' => 'Next to Jim']);

        Sanctum::actingAs($user);

        $response = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/pages");

        $response->assertOk();
        $response->assertJsonStructure($this->jsonStructure);
        $response->assertJsonPath('data.type', 'contact_pages');
        $response->assertJsonPath('data.id', $dwight->uuid);
        $response->assertJsonPath('data.attributes.pages.0.label', 'Contact');
        $response->assertJsonPath('data.attributes.pages.1.label', 'Work');
        $response->assertJsonPath('data.attributes.pages.1.sections.0.title', 'At the desk');
        $response->assertJsonPath('data.attributes.pages.0.sections.0.fields.0.label', 'Nickname');
        $response->assertJsonPath('data.attributes.pages.0.sections.0.fields.0.value', 'Assistant to the regional manager');
        $response->assertJsonPath('data.attributes.pages.0.sections.0.fields.0.input.value', 'Assistant to the regional manager');
        $response->assertJsonPath('data.attributes.pages.1.sections.0.fields.0.value', 'Next to Jim');
    }

    #[Test]
    public function it_lists_an_empty_field_and_the_fields_that_hold_no_value_in_their_place(): void
    {
        [$user, $vault, $dwight] = $this->dwight();

        Sanctum::actingAs($user);

        $response = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/pages");

        $response->assertOk();
        $response->assertJsonCount(4, 'data.attributes.pages.0.sections.0.fields');
        $response->assertJsonPath('data.attributes.pages.0.sections.0.fields.0.value', null);
        $response->assertJsonPath('data.attributes.pages.0.sections.0.fields.0.input', null);
        $response->assertJsonPath('data.attributes.pages.0.sections.0.fields.0.stores_value', true);
        $response->assertJsonPath('data.attributes.pages.0.sections.0.fields.1.type', 'divider');
        $response->assertJsonPath('data.attributes.pages.0.sections.0.fields.1.stores_value', false);
        $response->assertJsonPath('data.attributes.pages.0.sections.0.fields.1.value', null);
        $response->assertJsonPath('data.attributes.pages.0.sections.0.fields.1.rows', null);
        $response->assertJsonPath('data.attributes.pages.0.sections.0.fields.2.type', 'repeater');
        $response->assertJsonPath('data.attributes.pages.0.sections.0.fields.2.rows', []);
    }

    #[Test]
    public function it_lists_the_rows_of_a_repeating_field_in_their_order(): void
    {
        [$user, $vault, $dwight, $fields] = $this->dwight();

        foreach (['+1 570 555 0102' => 2, '+1 570 555 0100' => 1, '+1 570 555 0101' => 3] as $number => $position) {
            $row = FieldValueRow::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['phones']->id, 'position' => $position]);
            FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['phone']->id, 'field_value_row_id' => $row->id, 'value_string' => $number]);
        }

        Sanctum::actingAs($user);

        $response = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/pages");

        $rows = $response->assertOk()->json('data.attributes.pages.0.sections.0.fields.2.rows');

        $this->assertSame([1, 2, 3], array_column($rows, 'position'));
        $this->assertSame(
            ['+1 570 555 0100', '+1 570 555 0102', '+1 570 555 0101'],
            array_map(fn (array $row): string => $row['fields'][0]['input']['value'], $rows),
        );
    }

    #[Test]
    public function it_withholds_a_sensitive_value_from_a_key_without_the_scope(): void
    {
        [$user, $vault, $dwight, $fields] = $this->dwight();

        FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['hidingSpot']->id, 'value_string' => 'Under the desk']);

        $response = $this->withToken($user->createToken('Plain')->plainTextToken)
            ->json('GET', "/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/pages");

        $response->assertOk();
        $response->assertJsonPath('data.attributes.pages.0.sections.0.fields.3.is_hidden', true);
        $response->assertJsonPath('data.attributes.pages.0.sections.0.fields.3.value', null);
        $response->assertJsonPath('data.attributes.pages.0.sections.0.fields.3.input', null);
        $this->assertStringNotContainsString('Under the desk', $response->getContent());
    }

    #[Test]
    public function it_hands_a_sensitive_value_to_a_key_holding_the_scope(): void
    {
        [$user, $vault, $dwight, $fields] = $this->dwight();

        FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['hidingSpot']->id, 'value_string' => 'Under the desk']);

        $response = $this->withToken($user->createToken('Scoped', ['sensitive-fields'])->plainTextToken)
            ->json('GET', "/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/pages");

        $response->assertOk();
        $response->assertJsonPath('data.attributes.pages.0.sections.0.fields.3.is_hidden', false);
        $response->assertJsonPath('data.attributes.pages.0.sections.0.fields.3.value', 'Under the desk');
    }

    #[Test]
    public function it_gives_the_chosen_labels_of_a_multiple_choice_in_the_order_of_the_list(): void
    {
        [$user, $vault, $dwight, $fields] = $this->everyKind();

        $list = ValueList::factory()->create(['account_id' => $user->account_id]);
        $karate = ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $list->id, 'label' => 'Karate', 'position' => 2]);
        $beets = ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $list->id, 'label' => 'Beets, bears', 'position' => 1]);
        $fields['hobbies']->update(['value_list_id' => $list->id]);
        FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['hobbies']->id, 'value_list_item_ids' => [$karate->id, $beets->id]]);

        Sanctum::actingAs($user);

        $field = $this->fieldOf($this->pagesOf($vault, $dwight), $fields['hobbies']);

        $this->assertSame(['Beets, bears', 'Karate'], $field['choices']);
        $this->assertNull($field['address_lines']);
    }

    #[Test]
    public function it_gives_the_lines_of_an_address(): void
    {
        [$user, $vault, $dwight, $fields] = $this->everyKind();

        FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['farm']->id, 'value_json' => ['street' => 'Schrute Farms', 'city' => 'Honesdale']]);

        Sanctum::actingAs($user);

        $field = $this->fieldOf($this->pagesOf($vault, $dwight), $fields['farm']);

        $this->assertSame(['Schrute Farms', 'Honesdale'], $field['address_lines']);
        $this->assertNull($field['choices']);
    }

    #[Test]
    public function it_gives_the_label_of_an_address_apart_from_the_address(): void
    {
        [$user, $vault, $dwight, $fields] = $this->everyKind();

        $list = ValueList::factory()->create(['account_id' => $user->account_id]);
        $home = ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $list->id, 'label' => 'Home']);
        FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['farm']->id, 'value_json' => ['street' => 'Schrute Farms', 'city' => 'Honesdale'], 'value_list_item_id' => $home->id]);

        Sanctum::actingAs($user);

        $pages = $this->pagesOf($vault, $dwight);
        $farm = $this->fieldOf($pages, $fields['farm']);
        $hobbies = $this->fieldOf($pages, $fields['hobbies']);

        $this->assertSame('Home', $farm['value_label']);
        $this->assertSame($farm['value'], __(':value (:label)', ['value' => $farm['unlabelled_value'], 'label' => 'Home']));
        $this->assertNull($hobbies['value_label']);
        $this->assertNull($hobbies['unlabelled_value']);
    }

    #[Test]
    public function it_gives_the_wording_of_a_phone_in_a_row_apart_from_the_number(): void
    {
        [$user, $vault, $dwight, $fields] = $this->dwight();

        $labelled = FieldValueRow::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['phones']->id, 'position' => 1]);
        FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['phone']->id, 'field_value_row_id' => $labelled->id, 'value_string' => '+1 570 555 0100', 'label_wording' => 'Beet farm']);
        $unlabelled = FieldValueRow::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['phones']->id, 'position' => 2]);
        FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['phone']->id, 'field_value_row_id' => $unlabelled->id, 'value_string' => '+1 570 555 0101']);

        Sanctum::actingAs($user);

        $rows = $this->fieldOf($this->pagesOf($vault, $dwight), $fields['phones'])['rows'];
        $first = $rows[0]['fields'][0];
        $second = $rows[1]['fields'][0];

        $this->assertSame('Beet farm', $first['value_label']);
        $this->assertSame($first['value'], __(':value (:label)', ['value' => $first['unlabelled_value'], 'label' => 'Beet farm']));
        $this->assertNull($second['value_label']);
        $this->assertSame($second['value'], $second['unlabelled_value']);
    }

    #[Test]
    public function it_says_what_the_reminder_on_a_date_does_only_while_it_is_active(): void
    {
        [$user, $vault, $dwight, $fields] = $this->everyKind();

        $birthday = FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['birthday']->id, 'value_date' => '1970-01-20']);
        $reminder = Reminder::factory()->create(['field_value_id' => $birthday->id]);

        Sanctum::actingAs($user);

        $reminded = $this->fieldOf($this->pagesOf($vault, $dwight), $fields['birthday']);
        $this->assertStringStartsWith('You will be reminded on the day', (string) $reminded['reminder']);

        $reminder->update(['is_active' => false, 'deactivated_at' => now()]);

        $this->assertNull($this->fieldOf($this->pagesOf($vault, $dwight), $fields['birthday'])['reminder']);
    }

    #[Test]
    public function it_gives_no_reminder_for_a_date_nobody_is_reminded_of(): void
    {
        [$user, $vault, $dwight, $fields] = $this->everyKind();

        FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['birthday']->id, 'value_date' => '1970-01-20']);

        Sanctum::actingAs($user);

        $this->assertNull($this->fieldOf($this->pagesOf($vault, $dwight), $fields['birthday'])['reminder']);
    }

    #[Test]
    public function it_names_the_contact_a_relation_points_to(): void
    {
        [$user, $vault, $dwight, $fields] = $this->everyKind();

        $mose = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id, 'first_name' => 'Mose', 'last_name' => 'Schrute']);
        FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['cousin']->id, 'related_contact_id' => $mose->id]);

        Sanctum::actingAs($user);

        $record = $this->fieldOf($this->pagesOf($vault, $dwight), $fields['cousin'])['record'];

        $this->assertSame('contact', $record['type']);
        $this->assertSame($mose->uuid, $record['id']);
        $this->assertSame($mose->name, $record['name']);
        $this->assertSame($mose->initials, $record['initials']);
        $this->assertSame($mose->avatar_colour, $record['avatar_colour']);
        $this->assertFalse($record['is_partial']);
        $this->assertNull($record['entity_type']);
    }

    #[Test]
    public function it_says_when_the_contact_a_relation_points_to_is_partial(): void
    {
        [$user, $vault, $dwight, $fields] = $this->everyKind();

        $mose = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id, 'is_partial' => true]);
        FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['cousin']->id, 'related_contact_id' => $mose->id]);

        Sanctum::actingAs($user);

        $this->assertTrue($this->fieldOf($this->pagesOf($vault, $dwight), $fields['cousin'])['record']['is_partial']);
    }

    #[Test]
    public function it_names_the_record_a_relation_points_to_and_its_kind(): void
    {
        [$user, $vault, $dwight, $fields] = $this->everyKind();

        $kind = EntityType::factory()->create(['account_id' => $user->account_id, 'name_singular' => 'Organization', 'name_plural' => 'Organizations']);
        $paper = Entity::factory()->create(['vault_id' => $vault->id, 'entity_type_id' => $kind->id, 'name' => 'Dunder Mifflin']);
        FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['employer']->id, 'related_entity_id' => $paper->id]);

        Sanctum::actingAs($user);

        $record = $this->fieldOf($this->pagesOf($vault, $dwight), $fields['employer'])['record'];

        $this->assertSame(['type' => 'entity', 'id' => $paper->uuid, 'name' => 'Dunder Mifflin', 'initials' => null, 'avatar_colour' => null, 'is_partial' => null, 'entity_type' => 'Organization'], $record);
    }

    #[Test]
    public function it_gives_the_type_the_size_and_the_api_address_of_a_file(): void
    {
        [$user, $vault, $dwight, $fields] = $this->everyKind();

        $ledger = File::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'original_name' => 'beet-ledger.pdf', 'mime_type' => 'application/pdf', 'size_in_bytes' => 245760]);
        FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['ledger']->id, 'value_file_id' => $ledger->id]);

        Sanctum::actingAs($user);

        $file = $this->fieldOf($this->pagesOf($vault, $dwight), $fields['ledger'])['file'];

        $this->assertSame('beet-ledger.pdf', $file['name']);
        $this->assertSame('application/pdf', $file['mime_type']);
        $this->assertSame(245760, $file['size']);
        $this->assertSame(route('api.v1.contacts.files.content.show', [$vault, $dwight, $ledger->uuid]), $file['content']);
    }

    #[Test]
    public function it_lists_a_heading_and_a_help_text_with_their_words_and_no_value(): void
    {
        [$user, $vault, $dwight, $fields] = $this->everyKind();

        $fields['help']->update(['help_text' => 'Tap a number to call.']);

        Sanctum::actingAs($user);

        $pages = $this->pagesOf($vault, $dwight);
        $heading = $this->fieldOf($pages, $fields['heading']);
        $help = $this->fieldOf($pages, $fields['help']);

        $this->assertSame(['heading', 'Identity', false], [$heading['type'], $heading['label'], $heading['stores_value']]);
        $this->assertSame(['help', 'Tap a number to call.', false], [$help['type'], $help['help_text'], $help['stores_value']]);

        foreach (['value', 'value_label', 'unlabelled_value', 'input', 'choices', 'address_lines', 'reminder', 'record', 'file', 'rows'] as $key) {
            $this->assertNull($heading[$key], $key);
            $this->assertNull($help[$key], $key);
        }

        $types = array_column($pages['pages'][0]['sections'][0]['fields'], 'type');
        $this->assertSame(0, array_search('heading', $types, true));
    }

    #[Test]
    public function it_lists_the_fields_holding_no_value_inside_a_row(): void
    {
        [$user, $vault, $dwight, $fields] = $this->everyKind();

        $row = FieldValueRow::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['vaccines']->id, 'position' => 1]);
        FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['dose']->id, 'field_value_row_id' => $row->id, 'value_string' => 'Flu']);

        Sanctum::actingAs($user);

        $rows = $this->fieldOf($this->pagesOf($vault, $dwight), $fields['vaccines'])['rows'];

        $this->assertSame(['text', 'divider'], array_column($rows[0]['fields'], 'type'));
        $this->assertSame([true, false], array_column($rows[0]['fields'], 'stores_value'));
    }

    #[Test]
    public function it_gives_nothing_new_about_a_sensitive_field_to_a_key_without_the_scope(): void
    {
        [$user, $vault, $dwight, $fields] = $this->everyKind();

        $fields['cousin']->update(['is_sensitive' => true]);
        $mose = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id, 'first_name' => 'Mose']);
        FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['cousin']->id, 'related_contact_id' => $mose->id]);

        $response = $this->withToken($user->createToken('Plain')->plainTextToken)
            ->json('GET', "/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/pages")
            ->assertOk();

        $field = $this->fieldOf($response->json('data.attributes'), $fields['cousin']);

        $this->assertTrue($field['is_hidden']);
        $this->assertNull($field['record']);
        $this->assertStringNotContainsString($mose->uuid, $response->getContent());
    }

    #[Test]
    public function it_offers_the_active_items_of_a_choice_in_the_order_of_its_list_and_a_switched_off_one_only_when_held(): void
    {
        [$user, $vault, $dwight, $fields] = $this->offerKinds();

        $list = ValueList::factory()->create(['account_id' => $user->account_id]);
        $beets = ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $list->id, 'label' => 'Beets', 'position' => 2]);
        $karate = ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $list->id, 'label' => 'Karate', 'position' => 1]);
        $paintball = ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $list->id, 'label' => 'Paintball', 'position' => 3, 'is_active' => false]);
        ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $list->id, 'label' => 'Bears', 'position' => 4, 'is_active' => false]);
        $fields['hobbies']->update(['value_list_id' => $list->id]);
        $fields['rank']->update(['value_list_id' => $list->id]);
        $fields['belt']->update(['value_list_id' => $list->id]);
        FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['hobbies']->id, 'value_list_item_ids' => [$paintball->id]]);

        Sanctum::actingAs($user);

        $pages = $this->pagesOf($vault, $dwight);
        $hobbies = $this->fieldOf($pages, $fields['hobbies'])['offer'];
        $rank = $this->fieldOf($pages, $fields['rank'])['offer'];
        $belt = $this->fieldOf($pages, $fields['belt'])['offer'];

        $this->assertSame([
            ['id' => $karate->id, 'label' => 'Karate', 'is_active' => true, 'takes_wording' => false],
            ['id' => $beets->id, 'label' => 'Beets', 'is_active' => true, 'takes_wording' => false],
            ['id' => $paintball->id, 'label' => 'Paintball', 'is_active' => false, 'takes_wording' => false],
        ], $hobbies['items']);
        $this->assertTrue($hobbies['takes_new_choices']);
        $this->assertSame(['Karate', 'Beets'], array_column($rank['items'], 'label'));
        $this->assertFalse($rank['takes_new_choices']);
        $this->assertSame(['Karate', 'Beets'], array_column($belt['items'], 'label'));
    }

    #[Test]
    public function it_offers_the_labels_of_a_phone_and_says_which_one_takes_a_wording(): void
    {
        [$user, $vault, $dwight, $fields] = $this->offerKinds();

        $labels = ValueList::factory()->create(['account_id' => $user->account_id]);
        $mobile = ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $labels->id, 'label' => 'Mobile', 'position' => 1]);
        $other = ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $labels->id, 'label' => 'Other', 'position' => 2, 'key' => ValueListItem::OPEN_KEY]);
        $fields['phone']->update(['value_list_id' => $labels->id]);

        Sanctum::actingAs($user);

        $pages = $this->pagesOf($vault, $dwight);

        $this->assertSame([
            ['id' => $mobile->id, 'label' => 'Mobile', 'is_active' => true, 'takes_wording' => false],
            ['id' => $other->id, 'label' => 'Other', 'is_active' => true, 'takes_wording' => true],
        ], $this->fieldOf($pages, $fields['phone'])['offer']['items']);
        $this->assertSame([], $this->fieldOf($pages, $fields['email'])['offer']['items']);
        $this->assertFalse($this->fieldOf($pages, $fields['phone'])['offer']['takes_new_choices']);
    }

    #[Test]
    public function it_gives_the_bounds_of_a_number_unless_they_are_inverted(): void
    {
        [$user, $vault, $dwight, $fields] = $this->offerKinds();

        $fields['beets']->update(['options' => ['min' => 0, 'max' => '1200.5']]);

        Sanctum::actingAs($user);

        $offer = $this->fieldOf($this->pagesOf($vault, $dwight), $fields['beets'])['offer'];
        $this->assertSame([0, 1200.5], [$offer['min'], $offer['max']]);

        $fields['beets']->update(['options' => ['min' => 10, 'max' => 5]]);

        $offer = $this->fieldOf($this->pagesOf($vault, $dwight), $fields['beets'])['offer'];
        $this->assertSame([null, null], [$offer['min'], $offer['max']]);
        $this->assertSame([null, null], [$this->fieldOf($this->pagesOf($vault, $dwight), $fields['nickname'])['offer']['min'], $this->fieldOf($this->pagesOf($vault, $dwight), $fields['nickname'])['offer']['max']]);
    }

    #[Test]
    public function it_gives_the_files_a_field_accepts_and_whether_uploads_are_available(): void
    {
        [$user, $vault, $dwight, $fields] = $this->offerKinds();

        config(['monica.max_file_size_in_kilobytes' => 2048]);
        $fields['ledger']->update(['options' => ['accepted_mime_types' => ['application/pdf']]]);

        Sanctum::actingAs($user);

        $pages = $this->pagesOf($vault, $dwight);
        $ledger = $this->fieldOf($pages, $fields['ledger'])['offer'];
        $mugshot = $this->fieldOf($pages, $fields['mugshot'])['offer'];

        $this->assertSame(['application/pdf'], $ledger['accepted_mime_types']);
        $this->assertSame(2048 * 1024, $ledger['max_file_size']);
        $this->assertTrue($ledger['uploads_available']);
        $this->assertSame(['image/*'], $mugshot['accepted_mime_types']);
        $this->assertSame([[], null, null], [$this->fieldOf($pages, $fields['nickname'])['offer']['accepted_mime_types'], $this->fieldOf($pages, $fields['nickname'])['offer']['max_file_size'], $this->fieldOf($pages, $fields['nickname'])['offer']['uploads_available']]);

        $user->account->features()->deactivate('file-upload');

        $this->assertFalse($this->fieldOf($this->pagesOf($vault, $dwight), $fields['ledger'])['offer']['uploads_available']);
    }

    #[Test]
    public function it_says_what_a_relation_points_at(): void
    {
        [$user, $vault, $dwight, $fields] = $this->offerKinds();

        $kind = EntityType::factory()->create(['account_id' => $user->account_id, 'name_singular' => 'Organization']);
        $fields['cousin']->update(['relation_target' => RelationTargetEnum::Contact]);
        $fields['employer']->update(['relation_target' => RelationTargetEnum::Entity, 'relation_entity_type_id' => $kind->id]);
        $fields['anything']->update(['relation_target' => RelationTargetEnum::Entity, 'relation_entity_type_id' => null]);

        Sanctum::actingAs($user);

        $pages = $this->pagesOf($vault, $dwight);

        $this->assertSame(['target' => 'contact'], $this->fieldOf($pages, $fields['cousin'])['offer']['relation']);
        $this->assertSame(['target' => 'entity', 'entity_type' => ['id' => $kind->uuid, 'name' => 'Organization']], $this->fieldOf($pages, $fields['employer'])['offer']['relation']);
        $this->assertSame(['target' => 'entity', 'entity_type' => null], $this->fieldOf($pages, $fields['anything'])['offer']['relation']);
        $this->assertNull($this->fieldOf($pages, $fields['nickname'])['offer']['relation']);
    }

    #[Test]
    public function it_gives_the_bounds_of_a_repeating_field_and_its_fields_even_without_rows(): void
    {
        [$user, $vault, $dwight, $fields] = $this->offerKinds();

        $fields['visits']->update(['repeat_min' => 1, 'repeat_max' => 3]);

        Sanctum::actingAs($user);

        $visits = $this->fieldOf($this->pagesOf($vault, $dwight), $fields['visits']);
        $children = $visits['offer']['fields'];

        $this->assertSame([], $visits['rows']);
        $this->assertSame([1, 3], [$visits['offer']['rows_min'], $visits['offer']['rows_max']]);
        $this->assertSame([(string) $fields['visitedOn']->id, (string) $fields['visitTopics']->id], array_column($children, 'id'));
        $this->assertSame(['recurring_date', 'multiselect'], array_column($children, 'type'));
        $this->assertTrue($children[0]['offer']['year_may_be_unknown']);
        $this->assertFalse($children[0]['offer']['takes_reminder']);
        $this->assertFalse($children[1]['offer']['takes_new_choices']);
        $this->assertNull($this->fieldOf($this->pagesOf($vault, $dwight), $fields['nickname'])['offer']['fields']);

        foreach (['value', 'value_label', 'unlabelled_value', 'input', 'choices', 'address_lines', 'reminder', 'record', 'file', 'rows', 'reminder_input'] as $key) {
            $this->assertNull($children[0][$key], $key);
        }
    }

    #[Test]
    public function it_gives_the_offer_of_each_field_inside_a_row(): void
    {
        [$user, $vault, $dwight, $fields] = $this->offerKinds();

        $row = FieldValueRow::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['visits']->id, 'position' => 1]);
        FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['visitedOn']->id, 'field_value_row_id' => $row->id, 'value_date' => '2005-03-24']);

        Sanctum::actingAs($user);

        $inTheRow = $this->fieldOf($this->pagesOf($vault, $dwight), $fields['visits'])['rows'][0]['fields'][0];

        $this->assertTrue($inTheRow['offer']['year_may_be_unknown']);
        $this->assertFalse($inTheRow['offer']['takes_reminder']);
        $this->assertNull($inTheRow['reminder_input']);
    }

    #[Test]
    public function it_says_which_dates_take_a_reminder_and_which_may_lose_their_year(): void
    {
        [$user, $vault, $dwight, $fields] = $this->offerKinds();

        Sanctum::actingAs($user);

        $pages = $this->pagesOf($vault, $dwight);
        $birthday = $this->fieldOf($pages, $fields['birthday'])['offer'];
        $hired = $this->fieldOf($pages, $fields['hired'])['offer'];
        $nickname = $this->fieldOf($pages, $fields['nickname'])['offer'];

        $this->assertSame([true, true], [$birthday['takes_reminder'], $birthday['year_may_be_unknown']]);
        $this->assertSame([true, false], [$hired['takes_reminder'], $hired['year_may_be_unknown']]);
        $this->assertSame([false, false], [$nickname['takes_reminder'], $nickname['year_may_be_unknown']]);
    }

    #[Test]
    public function it_gives_the_settings_of_the_active_reminder_on_a_date_as_the_save_takes_them(): void
    {
        [$user, $vault, $dwight, $fields] = $this->offerKinds();

        $birthday = FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['birthday']->id, 'value_date' => '1970-01-20']);
        $hired = FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['hired']->id, 'value_date' => '2001-04-01']);
        Reminder::factory()->create(['field_value_id' => $birthday->id, 'name' => "Birthday — {$dwight->name}", 'cadence' => ReminderCadenceEnum::Yearly, 'frequency_interval' => 2, 'time_of_day' => '08:30:00', 'timezone' => 'America/New_York']);
        Reminder::factory()->create(['field_value_id' => $hired->id, 'name' => 'Buy a cake for the office', 'cadence' => ReminderCadenceEnum::Once]);

        Sanctum::actingAs($user);

        $pages = $this->pagesOf($vault, $dwight);

        $this->assertSame(['cadence' => 'yearly', 'interval' => 2, 'time' => '08:30', 'timezone' => 'America/New_York', 'name' => null], $this->fieldOf($pages, $fields['birthday'])['reminder_input']);
        $this->assertSame('once', $this->fieldOf($pages, $fields['hired'])['reminder_input']['cadence']);
        $this->assertSame('Buy a cake for the office', $this->fieldOf($pages, $fields['hired'])['reminder_input']['name']);
        $this->assertNull($this->fieldOf($pages, $fields['nickname'])['reminder_input']);
    }

    #[Test]
    public function it_gives_no_reminder_input_for_a_date_without_an_active_reminder(): void
    {
        [$user, $vault, $dwight, $fields] = $this->offerKinds();

        $birthday = FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['birthday']->id, 'value_date' => '1970-01-20']);
        Reminder::factory()->create(['field_value_id' => $birthday->id, 'is_active' => false, 'deactivated_at' => now()]);
        FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['hired']->id, 'value_date' => '2001-04-01']);

        Sanctum::actingAs($user);

        $pages = $this->pagesOf($vault, $dwight);

        $this->assertNull($this->fieldOf($pages, $fields['birthday'])['reminder_input']);
        $this->assertNull($this->fieldOf($pages, $fields['hired'])['reminder_input']);
    }

    #[Test]
    public function it_gives_neither_offer_nor_reminder_input_for_a_sensitive_field_to_a_key_without_the_scope(): void
    {
        [$user, $vault, $dwight, $fields] = $this->offerKinds();

        $fields['birthday']->update(['is_sensitive' => true]);
        $birthday = FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['birthday']->id, 'value_date' => '1970-01-20']);
        Reminder::factory()->create(['field_value_id' => $birthday->id]);

        $response = $this->withToken($user->createToken('Plain')->plainTextToken)
            ->json('GET', "/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/pages")
            ->assertOk();

        $field = $this->fieldOf($response->json('data.attributes'), $fields['birthday']);

        $this->assertTrue($field['is_hidden']);
        $this->assertNull($field['offer']);
        $this->assertNull($field['reminder_input']);
    }

    #[Test]
    public function it_gives_no_offer_for_a_field_without_an_input(): void
    {
        [$user, $vault, $dwight, $fields] = $this->offerKinds();

        Sanctum::actingAs($user);

        $pages = $this->pagesOf($vault, $dwight);

        foreach (['heading', 'divider', 'help', 'avatar'] as $key) {
            $this->assertNull($this->fieldOf($pages, $fields[$key])['offer'], $key);
            $this->assertNull($this->fieldOf($pages, $fields[$key])['reminder_input'], $key);
        }
    }

    #[Test]
    public function it_returns_not_found_for_a_contact_reached_through_another_vault(): void
    {
        [$user, , $dwight] = $this->dwight();
        $otherVault = Vault::factory()->create(['account_id' => $user->account_id]);

        Sanctum::actingAs($user);

        $this->json('GET', "/api/v1/vaults/{$otherVault->uuid}/contacts/{$dwight->uuid}/pages")->assertNotFound();
    }

    #[Test]
    public function it_returns_not_found_for_a_contact_of_another_account(): void
    {
        [, $vault, $dwight] = $this->dwight();

        Sanctum::actingAs(User::factory()->create());

        $this->json('GET', "/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/pages")->assertNotFound();
    }

    #[Test]
    public function it_reads_a_contact_in_the_same_number_of_queries_whatever_its_number_of_rows(): void
    {
        [$user, $vault, $dwight, $fields] = $this->dwight();

        Sanctum::actingAs($user);

        $queriesFor = function (int $rows) use ($vault, $dwight, $fields): int {
            for ($index = 0; $index < $rows; $index++) {
                $row = FieldValueRow::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['phones']->id, 'position' => $index + 1]);
                FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['phone']->id, 'field_value_row_id' => $row->id, 'value_string' => "+1 570 555 01{$index}"]);
            }

            DB::flushQueryLog();
            DB::enableQueryLog();
            $this->json('GET', "/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/pages")->assertOk();
            $count = count(DB::getQueryLog());
            DB::disableQueryLog();

            return $count;
        };

        $queriesFor(1);

        $this->assertSame($queriesFor(1), $queriesFor(10));
    }

    #[Test]
    public function it_takes_back_every_value_it_gives_unchanged(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = Structure::withFields($user, [
            ['type' => FieldTypeEnum::Text, 'label' => 'Nickname'],
            ['type' => FieldTypeEnum::Multiselect, 'label' => 'Hobbies'],
            ['type' => FieldTypeEnum::Phone, 'label' => 'Desk phone'],
            ['type' => FieldTypeEnum::RecurringDate, 'label' => 'Birthday'],
            ['type' => FieldTypeEnum::Address, 'label' => 'Farm'],
            ['type' => FieldTypeEnum::Repeater, 'label' => 'Email addresses'],
        ]);
        $section = StructureVersionSection::query()->where('structure_version_id', $version->id)->sole();
        [$nickname, $hobbies, $deskPhone, $birthday, $farm, $emails] = $section->sectionVersion->fields->sortBy('position')->values()->all();
        $email = Field::factory()->create(['account_id' => $user->account_id, 'section_version_id' => $section->section_version_id, 'parent_field_id' => $emails->id, 'type' => FieldTypeEnum::Email, 'label' => 'Email']);

        $hobbyList = ValueList::factory()->create(['account_id' => $user->account_id]);
        $karate = ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $hobbyList->id, 'label' => 'Karate']);
        $beets = ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $hobbyList->id, 'label' => 'Beets']);
        $hobbies->update(['value_list_id' => $hobbyList->id]);
        $emails->update(['is_repeatable' => true]);

        $phoneLabels = ValueList::factory()->create(['account_id' => $user->account_id]);
        $work = ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $phoneLabels->id, 'label' => 'Work']);
        $deskPhone->update(['value_list_id' => $phoneLabels->id]);

        $dwight = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id, 'structure_version_id' => $version->id]);
        $url = "/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/sections/{$section->id}";

        Sanctum::actingAs($user);

        $this->json('PUT', $url, [
            'fields' => [
                $nickname->id => 'Mose\'s cousin',
                $hobbies->id => [$karate->id, $beets->id],
                $deskPhone->id => '+1 570 555 0100',
                $birthday->id => '1970-01-20',
                $farm->id => ['street' => 'Schrute Farms', 'city' => 'Honesdale', 'country' => 'US'],
                $emails->id => [['values' => [$email->id => 'dwight@dundermifflin.example']], ['values' => [$email->id => 'dwight@schrutefarms.example']]],
            ],
            'labels' => [$deskPhone->id => $work->id],
            'year_is_unknown' => [$birthday->id => true],
        ])->assertOk();

        $before = $this->storedValues($dwight);

        $read = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/pages")->assertOk();
        $request = ['fields' => [], 'labels' => [], 'label_wordings' => [], 'year_is_unknown' => [], 'month_is_unknown' => []];

        foreach ($read->json('data.attributes.pages.0.sections.0.fields') as $field) {
            if ($field['rows'] !== null) {
                $request['fields'][$field['id']] = array_map(fn (array $row): array => [
                    'id' => $row['id'],
                    'values' => array_column(array_map(fn (array $child): array => ['id' => $child['id'], 'value' => $child['input']['value']], $row['fields']), 'value', 'id'),
                ], $field['rows']);

                continue;
            }

            $request['fields'][$field['id']] = $field['input']['value'];
            $request['labels'][$field['id']] = $field['input']['label_id'];
            $request['label_wordings'][$field['id']] = $field['input']['label_wording'];
            $request['year_is_unknown'][$field['id']] = $field['input']['year_is_unknown'];
            $request['month_is_unknown'][$field['id']] = $field['input']['month_is_unknown'];
        }

        $this->json('PUT', $url, $request)->assertOk();

        $this->assertSame($before, $this->storedValues($dwight));
    }

    #[Test]
    public function it_takes_back_the_reminder_input_it_gives_unchanged(): void
    {
        Queue::fake();

        [$user, $vault, $dwight, $fields] = $this->offerKinds();
        $section = StructureVersionSection::query()->where('structure_version_id', $dwight->structure_version_id)->sole();
        $url = "/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/sections/{$section->id}";

        Sanctum::actingAs($user);

        $this->json('PUT', $url, [
            'fields' => [$fields['birthday']->id => '1970-01-20', $fields['hired']->id => now()->addYear()->toDateString()],
            'reminders' => [
                $fields['birthday']->id => ['cadence' => 'yearly', 'interval' => 2, 'time' => '08:30', 'timezone' => 'America/New_York'],
                $fields['hired']->id => ['cadence' => 'once', 'time' => '10:00', 'timezone' => 'Europe/Paris', 'name' => 'Buy a cake for the office'],
            ],
        ])->assertOk();

        $before = Reminder::query()->orderBy('id')->get(['id', 'name', 'cadence', 'frequency_interval', 'time_of_day', 'timezone', 'is_active'])->toArray();
        $pages = $this->pagesOf($vault, $dwight);

        $this->assertNull($this->fieldOf($pages, $fields['birthday'])['reminder_input']['name']);

        $this->json('PUT', $url, [
            'reminders' => [
                $fields['birthday']->id => $this->fieldOf($pages, $fields['birthday'])['reminder_input'],
                $fields['hired']->id => $this->fieldOf($pages, $fields['hired'])['reminder_input'],
            ],
        ])->assertOk();

        $this->assertSame($before, Reminder::query()->orderBy('id')->get(['id', 'name', 'cadence', 'frequency_interval', 'time_of_day', 'timezone', 'is_active'])->toArray());
    }

    /** @return list<array<string, mixed>> */
    private function storedValues(Contact $contact): array
    {
        return FieldValue::query()
            ->where('valuable_id', $contact->id)
            ->orderBy('id')
            ->get(['id', 'field_id', 'field_value_row_id', 'value_string', 'value_date', 'value_json', 'value_list_item_id', 'value_list_item_ids', 'label_wording', 'year_is_unknown', 'month_is_unknown'])
            ->toArray();
    }

    /** @return array<string, mixed> */
    private function pagesOf(Vault $vault, Contact $contact): array
    {
        return $this->json('GET', "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/pages")
            ->assertOk()
            ->assertJsonStructure($this->jsonStructure)
            ->json('data.attributes');
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    private function fieldOf(array $attributes, Field $field): array
    {
        $found = collect($attributes['pages'][0]['sections'][0]['fields'])->firstWhere('id', (string) $field->id);

        $this->assertIsArray($found, "{$field->label} is not listed.");

        return $found;
    }

    /** @return array{0: User, 1: Vault, 2: Contact, 3: array<string, Field>} */
    private function offerKinds(): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $keys = [
            'heading' => FieldTypeEnum::Heading, 'divider' => FieldTypeEnum::Divider, 'help' => FieldTypeEnum::Help,
            'nickname' => FieldTypeEnum::Text, 'beets' => FieldTypeEnum::Number, 'hobbies' => FieldTypeEnum::Multiselect,
            'rank' => FieldTypeEnum::Select, 'belt' => FieldTypeEnum::Radio, 'phone' => FieldTypeEnum::Phone,
            'email' => FieldTypeEnum::Email, 'ledger' => FieldTypeEnum::File, 'mugshot' => FieldTypeEnum::Image,
            'avatar' => FieldTypeEnum::Avatar, 'cousin' => FieldTypeEnum::Relation, 'employer' => FieldTypeEnum::Relation,
            'anything' => FieldTypeEnum::Relation, 'birthday' => FieldTypeEnum::RecurringDate, 'hired' => FieldTypeEnum::Date,
            'visits' => FieldTypeEnum::Repeater,
        ];
        $version = Structure::withFields($user, array_map(fn (FieldTypeEnum $type): array => ['type' => $type, 'label' => ucfirst($type->value)], array_values($keys)));
        $section = StructureVersionSection::query()->where('structure_version_id', $version->id)->sole();
        $fields = array_combine(array_keys($keys), $section->sectionVersion->fields->sortBy('position')->values()->all());
        $fields['birthday']->update(['label' => 'Birthday']);
        $fields['visitedOn'] = Field::factory()->create(['account_id' => $user->account_id, 'section_version_id' => $section->section_version_id, 'parent_field_id' => $fields['visits']->id, 'type' => FieldTypeEnum::RecurringDate, 'label' => 'Visited on', 'position' => 1]);
        $fields['visitTopics'] = Field::factory()->create(['account_id' => $user->account_id, 'section_version_id' => $section->section_version_id, 'parent_field_id' => $fields['visits']->id, 'type' => FieldTypeEnum::Multiselect, 'label' => 'Topics', 'position' => 2, 'value_list_id' => ValueList::factory()->create(['account_id' => $user->account_id])->id]);
        $fields['visits']->update(['is_repeatable' => true]);

        $dwight = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id, 'structure_version_id' => $version->id, 'first_name' => 'Dwight', 'last_name' => 'Schrute']);

        return [$user, $vault, $dwight, $fields];
    }

    /** @return array{0: User, 1: Vault, 2: Contact, 3: array<string, Field>} */
    private function everyKind(): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = Structure::withFields($user, [
            ['type' => FieldTypeEnum::Heading, 'label' => 'Identity'],
            ['type' => FieldTypeEnum::Help, 'label' => 'Help'],
            ['type' => FieldTypeEnum::Multiselect, 'label' => 'Hobbies'],
            ['type' => FieldTypeEnum::Address, 'label' => 'Farm'],
            ['type' => FieldTypeEnum::RecurringDate, 'label' => 'Birthday'],
            ['type' => FieldTypeEnum::Relation, 'label' => 'Cousin'],
            ['type' => FieldTypeEnum::Relation, 'label' => 'Employer'],
            ['type' => FieldTypeEnum::File, 'label' => 'Beet ledger'],
            ['type' => FieldTypeEnum::Repeater, 'label' => 'Vaccines'],
        ]);
        $section = StructureVersionSection::query()->where('structure_version_id', $version->id)->sole();
        [$heading, $help, $hobbies, $farm, $birthday, $cousin, $employer, $ledger, $vaccines] = $section->sectionVersion->fields->sortBy('position')->values()->all();
        $dose = Field::factory()->create(['account_id' => $user->account_id, 'section_version_id' => $section->section_version_id, 'parent_field_id' => $vaccines->id, 'type' => FieldTypeEnum::Text, 'label' => 'Vaccine', 'position' => 1]);
        Field::factory()->create(['account_id' => $user->account_id, 'section_version_id' => $section->section_version_id, 'parent_field_id' => $vaccines->id, 'type' => FieldTypeEnum::Divider, 'label' => 'Divider', 'position' => 2]);
        $vaccines->update(['is_repeatable' => true]);

        $dwight = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id, 'structure_version_id' => $version->id]);

        return [$user, $vault, $dwight, [
            'heading' => $heading, 'help' => $help, 'hobbies' => $hobbies, 'farm' => $farm, 'birthday' => $birthday,
            'cousin' => $cousin, 'employer' => $employer, 'ledger' => $ledger, 'vaccines' => $vaccines, 'dose' => $dose,
        ]];
    }

    /** @return array{0: User, 1: Vault, 2: Contact, 3: array<string, Field>} */
    private function dwight(): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = Structure::withFields($user, [
            ['type' => FieldTypeEnum::Text, 'label' => 'Nickname'],
            ['type' => FieldTypeEnum::Divider, 'label' => 'Divider'],
            ['type' => FieldTypeEnum::Repeater, 'label' => 'Phone numbers'],
            ['type' => FieldTypeEnum::Text, 'label' => 'Hiding spot', 'is_sensitive' => true],
        ]);
        $section = StructureVersionSection::query()->where('structure_version_id', $version->id)->sole();
        [$nickname, , $phones, $hidingSpot] = $section->sectionVersion->fields->sortBy('position')->values()->all();
        $phone = Field::factory()->create(['account_id' => $user->account_id, 'section_version_id' => $section->section_version_id, 'parent_field_id' => $phones->id, 'type' => FieldTypeEnum::Phone, 'label' => 'Number']);

        $desk = $this->workPage($user, $version);

        $dwight = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id, 'structure_version_id' => $version->id]);

        return [$user, $vault, $dwight, ['nickname' => $nickname, 'phones' => $phones, 'phone' => $phone, 'hidingSpot' => $hidingSpot, 'desk' => $desk]];
    }

    private function workPage(User $user, StructureVersion $version): Field
    {
        return StructureVersionPage::withoutEvents(function () use ($user, $version): Field {
            $page = StructureVersionPage::factory()->create(['structure_version_id' => $version->id, 'account_id' => $version->account_id, 'key' => 'work', 'label' => 'Work']);
            $sectionVersion = SectionVersion::factory()->create(['section_id' => Section::factory()->create(['account_id' => $user->account_id])->id]);
            $desk = Field::factory()->create(['account_id' => $user->account_id, 'section_version_id' => $sectionVersion->id, 'type' => FieldTypeEnum::Text, 'label' => 'Desk']);

            StructureVersionSection::factory()->create([
                'structure_version_id' => $version->id,
                'structure_version_page_id' => $page->id,
                'section_version_id' => $sectionVersion->id,
                'title_override' => 'At the desk',
            ]);

            return $desk;
        });
    }
}
