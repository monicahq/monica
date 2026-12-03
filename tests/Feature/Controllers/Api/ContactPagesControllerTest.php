<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api;

use App\Enums\FieldTypeEnum;
use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\FieldValueRow;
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

class ContactPagesControllerTest extends TestCase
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
                                    '*' => ['id', 'key', 'label', 'type', 'is_required', 'is_sensitive', 'is_hidden', 'value', 'input', 'file', 'rows'],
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
    public function it_lists_an_empty_field_and_leaves_out_what_holds_no_value(): void
    {
        [$user, $vault, $dwight] = $this->dwight();

        Sanctum::actingAs($user);

        $response = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/pages");

        $response->assertOk();
        $response->assertJsonCount(3, 'data.attributes.pages.0.sections.0.fields');
        $response->assertJsonPath('data.attributes.pages.0.sections.0.fields.0.value', null);
        $response->assertJsonPath('data.attributes.pages.0.sections.0.fields.0.input', null);
        $response->assertJsonPath('data.attributes.pages.0.sections.0.fields.1.type', 'repeater');
        $response->assertJsonPath('data.attributes.pages.0.sections.0.fields.1.rows', []);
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

        $rows = $response->assertOk()->json('data.attributes.pages.0.sections.0.fields.1.rows');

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
        $response->assertJsonPath('data.attributes.pages.0.sections.0.fields.2.is_hidden', true);
        $response->assertJsonPath('data.attributes.pages.0.sections.0.fields.2.value', null);
        $response->assertJsonPath('data.attributes.pages.0.sections.0.fields.2.input', null);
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
        $response->assertJsonPath('data.attributes.pages.0.sections.0.fields.2.is_hidden', false);
        $response->assertJsonPath('data.attributes.pages.0.sections.0.fields.2.value', 'Under the desk');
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

    /** @return list<array<string, mixed>> */
    private function storedValues(Contact $contact): array
    {
        return FieldValue::query()
            ->where('valuable_id', $contact->id)
            ->orderBy('id')
            ->get(['id', 'field_id', 'field_value_row_id', 'value_string', 'value_date', 'value_json', 'value_list_item_id', 'value_list_item_ids', 'label_wording', 'year_is_unknown', 'month_is_unknown'])
            ->toArray();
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
