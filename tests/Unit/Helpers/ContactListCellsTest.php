<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Enums\ContactListColumnSourceEnum;
use App\Enums\FieldTypeEnum;
use App\Helpers\ContactListCells;
use App\Models\Contact;
use App\Models\ContactListColumn;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\FieldValueRow;
use App\Models\Section;
use App\Models\SectionVersion;
use App\Models\StructureVersion;
use App\Models\StructureVersionSection;
use App\Models\Template;
use App\Models\User;
use App\Models\ValueList;
use App\Models\ValueListItem;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactListCellsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_gives_the_values_of_a_repeated_field_in_the_order_they_were_written(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = $this->templateVersion($user, 'Basic contact');
        $emails = $this->field($user, $version, 'Contact details', 'email', FieldTypeEnum::Email);
        $michael = $this->contact($vault, $version, 'Michael');

        $this->value($michael, $emails, 'michael.scott@dundermifflin.com', rowPosition: 2);
        $this->value($michael, $emails, 'worldsbestboss@gmail.com', rowPosition: 1);

        $cells = $this->cells($user, $vault, [ContactListColumnSourceEnum::Email], [$michael]);

        $this->assertSame([['worldsbestboss@gmail.com', 'michael.scott@dundermifflin.com']], $cells->for($michael));
    }

    #[Test]
    public function it_gathers_every_email_field_whatever_section_it_sits_in(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = $this->templateVersion($user, 'Professional');
        $personal = $this->field($user, $version, 'Contact details', 'email', FieldTypeEnum::Email);
        $work = $this->field($user, $version, 'Work', 'work_email', FieldTypeEnum::Email);
        $jim = $this->contact($vault, $version, 'Jim');

        $this->value($jim, $personal, 'bigtuna@gmail.com');
        $this->value($jim, $work, 'jim.halpert@dundermifflin.com');

        $cells = $this->cells($user, $vault, [ContactListColumnSourceEnum::Email], [$jim]);

        $this->assertEqualsCanonicalizing(['bigtuna@gmail.com', 'jim.halpert@dundermifflin.com'], $cells->for($jim)[0]);
    }

    #[Test]
    public function it_shows_nothing_for_somebody_whose_template_does_not_carry_the_field(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $professional = $this->templateVersion($user, 'Professional');
        $basic = $this->templateVersion($user, 'Basic contact');
        $company = $this->field($user, $professional, 'Work', 'company', FieldTypeEnum::Text);
        $jan = $this->contact($vault, $professional, 'Jan');
        $dwight = $this->contact($vault, $basic, 'Dwight');

        $this->value($jan, $company, 'Serenity by Jan');

        $column = new ContactListColumn([
            'source' => ContactListColumnSourceEnum::Field,
            'section_id' => $company->sectionVersion->section_id,
            'field_key' => 'company',
        ]);
        $cells = new ContactListCells(user: $user, vault: $vault, columns: [$column], contacts: [$jan, $dwight]);

        $this->assertSame([['Serenity by Jan']], $cells->for($jan));
        $this->assertSame([[]], $cells->for($dwight));
    }

    #[Test]
    public function it_leaves_out_a_value_held_in_a_sensitive_repeater(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = $this->templateVersion($user, 'Basic contact');
        $emails = $this->field($user, $version, 'Contact details', 'email', FieldTypeEnum::Email);
        $repeater = Field::factory()->repeater()->sensitive()->create(['section_version_id' => $emails->section_version_id]);
        $emails->update(['parent_field_id' => $repeater->id]);
        $angela = $this->contact($vault, $version, 'Angela');
        $this->value($angela, $emails, 'angela@private.com');

        $this->assertSame([[]], $this->cells($user, $vault, [ContactListColumnSourceEnum::Email], [$angela])->for($angela));
    }

    #[Test]
    public function it_leaves_out_a_value_the_template_set_aside(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = $this->templateVersion($user, 'Basic contact');
        $phones = $this->field($user, $version, 'Contact details', 'phone', FieldTypeEnum::Phone);
        $ryan = $this->contact($vault, $version, 'Ryan');

        FieldValue::factory()->detached()->create([
            'valuable_id' => $ryan->id,
            'field_id' => $phones->id,
            'value_string' => '+1 570 555 0144',
        ]);

        $cells = $this->cells($user, $vault, [ContactListColumnSourceEnum::Phone], [$ryan]);

        $this->assertSame([[]], $cells->for($ryan));
    }

    #[Test]
    public function it_reads_what_the_contact_itself_holds(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = $this->templateVersion($user, 'Basic contact');
        $kevin = $this->contact($vault, $version, 'Kevin', [
            'nickname' => 'Kev',
            'created_at' => '2019-03-02 09:00:00',
        ]);

        $cells = $this->cells($user, $vault, [
            ContactListColumnSourceEnum::Nickname,
            ContactListColumnSourceEnum::Template,
            ContactListColumnSourceEnum::LastSpoke,
            ContactListColumnSourceEnum::Added,
        ], [$kevin]);

        $this->assertSame([['Kev'], ['Basic contact'], [], ['Mar 2, 2019']], $cells->for($kevin));
    }

    #[Test]
    public function it_dates_when_a_contact_was_added_in_the_time_zone_of_the_user(): void
    {
        $user = User::factory()->create(['timezone' => 'America/New_York']);
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = $this->templateVersion($user, 'Basic contact');
        $pam = $this->contact($vault, $version, 'Pam', ['created_at' => '2026-03-06 02:30:00']);

        $cells = $this->cells($user, $vault, [ContactListColumnSourceEnum::Added], [$pam]);

        $this->assertSame([['Mar 5, 2026']], $cells->for($pam));
    }

    #[Test]
    public function it_reads_the_choices_of_every_person_on_the_page_in_one_query(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = $this->templateVersion($user, 'Basic contact');
        $hobbies = $this->field($user, $version, 'About', 'hobbies', FieldTypeEnum::Multiselect);
        $list = ValueList::factory()->create(['account_id' => $user->account_id]);
        $beets = ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $list->id, 'label' => 'Beets', 'position' => 1]);
        $karate = ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $list->id, 'label' => 'Karate', 'position' => 2]);
        $dwight = $this->contact($vault, $version, 'Dwight');
        $mose = $this->contact($vault, $version, 'Mose');
        $angela = $this->contact($vault, $version, 'Angela');

        foreach ([[$dwight, [$karate->id, $beets->id]], [$mose, [$beets->id]], [$angela, [$karate->id]]] as [$contact, $itemIds]) {
            FieldValue::factory()->create([
                'valuable_id' => $contact->id,
                'field_id' => $hobbies->id,
                'value_string' => null,
                'value_list_item_ids' => $itemIds,
            ]);
        }

        $column = new ContactListColumn([
            'source' => ContactListColumnSourceEnum::Field,
            'section_id' => $hobbies->sectionVersion->section_id,
            'field_key' => 'hobbies',
        ]);
        $cells = new ContactListCells(user: $user, vault: $vault, columns: [$column], contacts: [$dwight, $mose, $angela]);

        DB::enableQueryLog();

        $this->assertSame([['Beets, Karate']], $cells->for($dwight));
        $this->assertSame([['Beets']], $cells->for($mose));
        $this->assertSame([['Karate']], $cells->for($angela));

        $choiceQueries = array_filter(
            array_column(DB::getQueryLog(), 'query'),
            fn (string $query): bool => preg_match('/from [`"]value_list_items[`"] where [`"]id[`"] in/', $query) === 1,
        );

        $this->assertCount(1, $choiceQueries);
    }

    /**
     * @param  list<ContactListColumnSourceEnum>  $sources
     * @param  list<Contact>  $contacts
     */
    private function cells(User $user, Vault $vault, array $sources, array $contacts): ContactListCells
    {
        return new ContactListCells(
            user: $user,
            vault: $vault,
            columns: array_map(fn (ContactListColumnSourceEnum $source): ContactListColumn => new ContactListColumn(['source' => $source]), $sources),
            contacts: $contacts,
        );
    }

    private function templateVersion(User $user, string $name): StructureVersion
    {
        $template = Template::factory()->create(['account_id' => $user->account_id, 'name' => $name]);

        return StructureVersion::factory()->create(['structure_id' => $template->structure->id]);
    }

    private function field(User $user, StructureVersion $version, string $sectionName, string $key, FieldTypeEnum $type): Field
    {
        $section = Section::factory()->create(['account_id' => $user->account_id, 'name' => $sectionName]);
        $sectionVersion = SectionVersion::factory()->create(['section_id' => $section->id]);
        $field = Field::factory()->create(['section_version_id' => $sectionVersion->id, 'key' => $key, 'type' => $type]);

        StructureVersionSection::factory()->create([
            'structure_version_id' => $version->id,
            'section_version_id' => $sectionVersion->id,
        ]);

        return $field;
    }

    /** @param  array<string, mixed>  $attributes */
    private function contact(Vault $vault, StructureVersion $version, string $firstName, array $attributes = []): Contact
    {
        return Contact::factory()->create([
            'vault_id' => $vault->id,
            'account_id' => $vault->account_id,
            'structure_version_id' => $version->id,
            'first_name' => $firstName,
            ...$attributes,
        ]);
    }

    private function value(Contact $contact, Field $field, string $written, int $rowPosition = 1): void
    {
        $row = FieldValueRow::factory()->create([
            'valuable_id' => $contact->id,
            'field_id' => $field->id,
            'position' => $rowPosition,
        ]);

        FieldValue::factory()->create([
            'valuable_id' => $contact->id,
            'field_id' => $field->id,
            'field_value_row_id' => $row->id,
            'value_string' => $written,
        ]);
    }
}
