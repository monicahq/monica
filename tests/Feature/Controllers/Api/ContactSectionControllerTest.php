<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Enums\FieldTypeEnum;
use App\Enums\ReminderCadenceEnum;
use App\Enums\ValueListEnum;
use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\Reminder;
use App\Models\StructureVersionSection;
use App\Models\User;
use App\Models\ValueList;
use App\Models\ValueListItem;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Laravel\Pennant\Feature;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Dav\Structure;
use Tests\TestCase;

final class ContactSectionControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_clears_a_date_when_the_calendar_control_is_emptied(): void
    {
        [$user, $url, $birthday] = $this->dwightWithABirthday();
        Sanctum::actingAs($user);

        $this->json('PUT', $url, [
            'calendars' => [$birthday->id => 'chinese'],
            'fields' => [$birthday->id => ['month' => 1, 'day' => 15]],
        ])->assertOk();
        $this->assertDatabaseHas('field_values', ['field_id' => $birthday->id]);

        $this->json('PUT', $url, [
            'calendars' => [$birthday->id => 'chinese'],
            'fields' => [$birthday->id => ['year' => '', 'month' => '', 'day' => '', 'is_leap_month' => '0']],
        ])->assertOk();
        $this->assertDatabaseMissing('field_values', ['field_id' => $birthday->id]);
    }

    #[Test]
    public function it_saves_a_section_and_adds_a_new_category_to_the_list(): void
    {
        Queue::fake();

        [$user, $vault, $dwight, $section, $list] = $this->dwightWithCategories();
        $sales = ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $list->id, 'label' => 'Sales', 'position' => 1]);
        $field = $section->sectionVersion->fields->sole();

        Sanctum::actingAs($user);

        $response = $this->json('PUT', "/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/sections/{$section->id}", [
            'fields' => [$field->id => [$sales->id]],
            'new_choices' => [$field->id => ['Beet farmer']],
        ]);

        $beetFarmer = ValueListItem::query()->where('value_list_id', $list->id)->where('label', 'Beet farmer')->sole();

        $response->assertOk();
        $response->assertJsonPath('data.attributes.categories', [
            ['id' => $sales->id, 'label' => 'Sales'],
            ['id' => $beetFarmer->id, 'label' => 'Beet farmer'],
        ]);
    }

    #[Test]
    public function it_keeps_what_is_left_out_of_an_update(): void
    {
        Queue::fake();

        [$user, $url, $nickname, $motto] = $this->dwightWithTwoTextFields();

        Sanctum::actingAs($user);

        $this->json('PUT', $url, ['fields' => [$nickname->id => 'Big Tuna', $motto->id => 'Bears, beets, Battlestar Galactica']])->assertOk();
        $this->json('PUT', $url, ['fields' => [$nickname->id => 'Assistant to the regional manager']])->assertOk();

        $this->assertDatabaseHas('field_values', ['field_id' => $nickname->id, 'value_string' => 'Assistant to the regional manager']);
        $this->assertDatabaseHas('field_values', ['field_id' => $motto->id, 'value_string' => 'Bears, beets, Battlestar Galactica']);
    }

    #[Test]
    public function it_clears_a_field_sent_as_null(): void
    {
        Queue::fake();

        [$user, $url, $nickname, $motto] = $this->dwightWithTwoTextFields();

        Sanctum::actingAs($user);

        $this->json('PUT', $url, ['fields' => [$nickname->id => 'Big Tuna', $motto->id => 'Bears, beets, Battlestar Galactica']])->assertOk();
        $this->json('PUT', $url, ['fields' => [$motto->id => null]])->assertOk();

        $this->assertDatabaseHas('field_values', ['field_id' => $nickname->id, 'value_string' => 'Big Tuna']);
        $this->assertDatabaseMissing('field_values', ['field_id' => $motto->id]);
    }

    #[Test]
    public function it_saves_a_photo_sent_as_multipart_through_a_post_that_declares_a_put(): void
    {
        Queue::fake();
        Storage::fake('local');

        [$user, $url, $photo] = $this->dwightWithAPhoto();

        Sanctum::actingAs($user);

        $this->post($url, [
            '_method' => 'PUT',
            'fields' => [$photo->id => UploadedFile::fake()->image('beets.jpg')],
        ], ['Accept' => 'application/json'])->assertOk();

        $this->assertSame('beets.jpg', FieldValue::query()->where('field_id', $photo->id)->sole()->file->original_name);
    }

    #[Test]
    public function it_keeps_a_photo_left_out_and_removes_one_sent_empty(): void
    {
        Queue::fake();
        Storage::fake('local');

        [$user, $url, $photo, $nickname] = $this->dwightWithAPhoto();

        Sanctum::actingAs($user);

        $this->post($url, ['_method' => 'PUT', 'fields' => [$photo->id => UploadedFile::fake()->image('beets.jpg')]], ['Accept' => 'application/json'])->assertOk();
        $this->post($url, ['_method' => 'PUT', 'fields' => [$nickname->id => 'Big Tuna']], ['Accept' => 'application/json'])->assertOk();

        $this->assertDatabaseHas('field_values', ['field_id' => $photo->id]);

        $this->post($url, ['_method' => 'PUT', 'fields' => [$photo->id => '']], ['Accept' => 'application/json'])->assertOk();

        $this->assertDatabaseMissing('field_values', ['field_id' => $photo->id]);
        $this->assertDatabaseHas('field_values', ['field_id' => $nickname->id, 'value_string' => 'Big Tuna']);
    }

    #[Test]
    public function it_refuses_a_value_for_a_photo_that_is_not_a_file(): void
    {
        [$user, $url, $photo] = $this->dwightWithAPhoto();

        Sanctum::actingAs($user);

        $this->json('PUT', $url, ['fields' => [$photo->id => 'beets.jpg']])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(["fields.{$photo->id}"]);
    }

    #[Test]
    public function it_refuses_a_photo_while_file_upload_is_off_for_the_account(): void
    {
        [$user, $url, $photo] = $this->dwightWithAPhoto();
        $user->account->features()->deactivate('file-upload');
        Feature::flushCache();

        Sanctum::actingAs($user);

        $this->post($url, ['_method' => 'PUT', 'fields' => [$photo->id => UploadedFile::fake()->image('beets.jpg')]], ['Accept' => 'application/json'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(["fields.{$photo->id}"]);

        $this->assertDatabaseMissing('field_values', ['field_id' => $photo->id]);
    }

    #[Test]
    public function it_saves_numbers_inside_their_configured_range_and_without_one(): void
    {
        Queue::fake();

        [$user, $url, $rating, $score] = $this->dwightWithNumbers();

        Sanctum::actingAs($user);

        $this->json('PUT', $url, ['fields' => [$rating->id => 5, $score->id => 9]])->assertOk();

        $this->assertEquals('5.000000', FieldValue::query()->where('field_id', $rating->id)->sole()->value_number);
        $this->assertEquals('9.000000', FieldValue::query()->where('field_id', $score->id)->sole()->value_number);
    }

    #[Test]
    public function it_refuses_a_number_outside_the_range_the_field_configures(): void
    {
        Queue::fake();

        [$user, $url, $rating] = $this->dwightWithNumbers();

        Sanctum::actingAs($user);

        $this->json('PUT', $url, ['fields' => [$rating->id => 9]])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('fields.'.$rating->id);

        $this->assertSame(0, FieldValue::query()->count());
    }

    #[Test]
    public function it_refuses_a_field_that_is_not_in_the_section_and_writes_nothing(): void
    {
        Queue::fake();

        [$user, $url, $nickname] = $this->dwightWithTwoTextFields();
        $elsewhere = Field::factory()->create(['type' => FieldTypeEnum::Text]);

        Sanctum::actingAs($user);

        $this->json('PUT', $url, ['fields' => [$nickname->id => 'Big Tuna', $elsewhere->id => 'Stamford']])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('fields');

        $this->assertDatabaseMissing('field_values', ['field_id' => $nickname->id]);
    }

    #[Test]
    public function it_saves_an_address_naming_its_country_by_its_code(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = Structure::withFields($user, [['type' => FieldTypeEnum::Address, 'label' => 'Office']]);
        $section = StructureVersionSection::query()->where('structure_version_id', $version->id)->sole();
        $dwight = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id, 'structure_version_id' => $version->id]);
        $address = $section->sectionVersion->fields->sole();
        $url = "/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/sections/{$section->id}";

        Sanctum::actingAs($user);

        $this->json('PUT', $url, ['fields' => [$address->id => ['city' => 'Tokyo', 'country' => 'JP']]])->assertOk();
        $this->json('PUT', $url, ['fields' => [$address->id => ['city' => 'Tokyo', 'country' => 'QQ']]])
            ->assertUnprocessable()
            ->assertJsonValidationErrors("fields.{$address->id}.country");
    }

    #[Test]
    public function it_refuses_a_new_category_naming_one_no_longer_offered(): void
    {
        Queue::fake();

        [$user, $vault, $dwight, $section, $list] = $this->dwightWithCategories();
        ValueListItem::factory()->disabled()->create(['account_id' => $user->account_id, 'value_list_id' => $list->id, 'label' => 'Party Planning Committee']);
        $field = $section->sectionVersion->fields->sole();

        Sanctum::actingAs($user);

        $this->json('PUT', "/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/sections/{$section->id}", [
            'new_choices' => [$field->id => ['party planning committee']],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('fields');

        $this->assertSame(0, FieldValue::query()->where('valuable_id', $dwight->id)->count());
    }

    #[Test]
    public function it_refuses_a_new_category_longer_than_a_label(): void
    {
        [$user, $vault, $dwight, $section] = $this->dwightWithCategories();
        $field = $section->sectionVersion->fields->sole();

        Sanctum::actingAs($user);

        $this->json('PUT', "/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/sections/{$section->id}", [
            'new_choices' => [$field->id => [str_repeat('a', 256)]],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors("new_choices.{$field->id}.0");
    }

    #[Test]
    public function it_does_not_find_a_section_of_another_structure(): void
    {
        [$user, $vault, $dwight] = $this->dwightWithCategories();
        $elsewhere = StructureVersionSection::factory()->create();

        Sanctum::actingAs($user);

        $this->json('PUT', "/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/sections/{$elsewhere->id}", [])
            ->assertNotFound();
    }

    #[Test]
    public function it_does_not_find_a_contact_through_the_wrong_vault_of_the_same_account(): void
    {
        [$user, , $dwight, $section] = $this->dwightWithCategories();
        $otherVault = Vault::factory()->create(['account_id' => $user->account_id]);

        Sanctum::actingAs($user);

        $this->json('PUT', "/api/v1/vaults/{$otherVault->uuid}/contacts/{$dwight->uuid}/sections/{$section->id}", [])
            ->assertNotFound();
    }

    #[Test]
    public function it_turns_on_the_reminder_of_a_date_already_saved(): void
    {
        Queue::fake();

        [$user, $url, $birthday] = $this->dwightWithABirthday();

        Sanctum::actingAs($user);

        $this->json('PUT', $url, ['fields' => [$birthday->id => '1970-01-20']])->assertOk();
        $this->json('PUT', $url, ['reminders' => [$birthday->id => ['time' => '08:30']]])->assertOk();

        $this->assertDatabaseHas('reminders', [
            'field_id' => $birthday->id,
            'cadence' => ReminderCadenceEnum::Yearly->value,
            'time_of_day' => '08:30',
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('field_values', ['field_id' => $birthday->id, 'value_date' => '1970-01-20 00:00:00']);
    }

    #[Test]
    public function it_writes_a_date_in_another_calendar_and_keeps_it_for_a_client_that_does_not_know_calendars(): void
    {
        [$user, $url, $birthday] = $this->dwightWithABirthday();

        Sanctum::actingAs($user);

        $this->json('PUT', $url, [
            'calendars' => [$birthday->id => 'hebrew'],
            'fields' => [$birthday->id => ['year' => 5744, 'month' => 4, 'day' => 10, 'is_leap_month' => false]],
        ])->assertOk();
        $this->json('PUT', $url, ['fields' => [$birthday->id => '1983-12-16']])->assertOk();

        $this->assertDatabaseHas('field_values', ['field_id' => $birthday->id, 'calendar_system' => 'hebrew', 'calendar_day' => 10, 'value_date' => '1983-12-16 00:00:00']);

        $this->json('PUT', $url, ['fields' => [$birthday->id => '1983-12-17']])->assertOk();

        $this->assertDatabaseHas('field_values', ['field_id' => $birthday->id, 'calendar_system' => 'hebrew', 'calendar_day' => 11]);
    }

    #[Test]
    public function it_refuses_a_leap_month_the_year_does_not_have(): void
    {
        [$user, $url, $birthday] = $this->dwightWithABirthday();

        Sanctum::actingAs($user);

        $this->json('PUT', $url, [
            'calendars' => [$birthday->id => 'chinese'],
            'fields' => [$birthday->id => ['year' => 2027, 'month' => 6, 'day' => 1, 'is_leap_month' => true]],
        ])->assertUnprocessable()->assertJsonValidationErrors(["fields.{$birthday->id}"]);
    }

    #[Test]
    public function it_keeps_the_reminder_of_a_date_left_out_of_the_reminders(): void
    {
        Queue::fake();

        [$user, $url, $birthday] = $this->dwightWithABirthday();

        Sanctum::actingAs($user);

        $this->json('PUT', $url, ['fields' => [$birthday->id => '1970-01-20'], 'reminders' => [$birthday->id => []]])->assertOk();
        $this->json('PUT', $url, ['fields' => [$birthday->id => '1970-01-21']])->assertOk();

        $this->assertDatabaseHas('reminders', ['field_id' => $birthday->id, 'is_active' => true]);
    }

    #[Test]
    public function it_takes_away_the_reminder_of_a_date_sent_as_null(): void
    {
        Queue::fake();

        [$user, $url, $birthday] = $this->dwightWithABirthday();

        Sanctum::actingAs($user);

        $this->json('PUT', $url, ['fields' => [$birthday->id => '1970-01-20'], 'reminders' => [$birthday->id => []]])->assertOk();
        $this->json('PUT', $url, ['reminders' => [$birthday->id => null]])->assertOk();

        $this->assertEquals(0, Reminder::query()->count());
        $this->assertDatabaseHas('field_values', ['field_id' => $birthday->id, 'value_date' => '1970-01-20 00:00:00']);
    }

    #[Test]
    public function it_refuses_a_reminder_on_a_field_that_holds_no_date(): void
    {
        [$user, $url, , $nickname] = $this->dwightWithABirthday();

        Sanctum::actingAs($user);

        $this->json('PUT', $url, ['reminders' => [$nickname->id => []]])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('reminders');
    }

    #[Test]
    public function it_refuses_a_reminder_on_a_date_nobody_gave(): void
    {
        [$user, $url, $birthday] = $this->dwightWithABirthday();

        Sanctum::actingAs($user);

        $this->json('PUT', $url, ['reminders' => [$birthday->id => []]])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('fields');
    }

    #[Test]
    public function it_refuses_to_write_a_sensitive_field_without_the_scope_and_never_says_whether_the_value_exists(): void
    {
        [$user, $url, $nickname, $motto] = $this->dwightWithTwoTextFields();
        $motto->update(['is_sensitive' => true, 'is_unique' => true]);
        $dwight = Contact::query()->sole();
        $angela = Contact::factory()->create(['vault_id' => $dwight->vault_id, 'account_id' => $user->account_id, 'structure_version_id' => $dwight->structure_version_id]);
        FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $motto->id, 'value_string' => 'Beets']);
        FieldValue::factory()->create(['valuable_id' => $angela->id, 'field_id' => $motto->id, 'value_string' => 'Cats']);

        $this->withToken($user->createToken('Dwight’s script')->plainTextToken);
        $held = $this->json('PUT', $url, ['fields' => [$motto->id => 'Cats']])->assertUnprocessable();
        $free = $this->json('PUT', $url, ['fields' => [$motto->id => 'Bears']])->assertUnprocessable();
        $this->json('PUT', $url, ['fields' => [$motto->id => null]])->assertUnprocessable();
        $this->json('PUT', $url, ['fields' => [$nickname->id => 'D-Money']])->assertOk();

        $this->assertSame($held->json(), $free->json());
        $this->assertDatabaseHas('field_values', ['valuable_id' => $dwight->id, 'field_id' => $motto->id, 'value_string' => 'Beets']);

        $this->app['auth']->forgetGuards();
        $this->withToken($user->createToken('Dwight’s trusted script', ['sensitive-fields'])->plainTextToken);
        $this->json('PUT', $url, ['fields' => [$motto->id => 'Bears']])->assertOk();
    }

    #[Test]
    public function it_refuses_to_take_the_reminder_off_a_sensitive_date_without_the_scope(): void
    {
        [$user, $url, $birthday] = $this->dwightWithABirthday();
        $birthday->update(['is_sensitive' => true]);

        $this->withToken($user->createToken('Dwight’s script')->plainTextToken)
            ->json('PUT', $url, ['reminders' => [$birthday->id => null]])
            ->assertUnprocessable()
            ->assertJsonValidationErrors("reminders.{$birthday->id}");
    }

    #[Test]
    public function it_refuses_to_replace_a_list_holding_a_sensitive_field_without_the_scope(): void
    {
        [$user, $url, $nickname] = $this->dwightWithTwoTextFields();
        $list = Field::factory()->repeater()->create(['account_id' => $user->account_id, 'section_version_id' => $nickname->section_version_id, 'position' => 3]);
        Field::factory()->sensitive()->create(['account_id' => $user->account_id, 'section_version_id' => $nickname->section_version_id, 'parent_field_id' => $list->id, 'position' => 1]);

        $this->withToken($user->createToken('Dwight’s script')->plainTextToken)
            ->json('PUT', $url, ['fields' => [$list->id => []]])
            ->assertUnprocessable()
            ->assertJsonValidationErrors("fields.{$list->id}");
    }

    /** @return array{0: User, 1: string, 2: Field, 3: Field} */
    private function dwightWithNumbers(): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = Structure::withFields($user, [['type' => FieldTypeEnum::Number, 'label' => 'Rating'], ['type' => FieldTypeEnum::Number, 'label' => 'Score']]);
        $section = StructureVersionSection::query()->where('structure_version_id', $version->id)->sole();
        $dwight = Contact::factory()->create([
            'vault_id' => $vault->id,
            'account_id' => $user->account_id,
            'structure_version_id' => $version->id,
        ]);
        [$rating, $score] = $section->sectionVersion->fields->sortBy('position')->values()->all();
        $rating->update(['options' => ['min' => 0, 'max' => 5]]);

        return [$user, "/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/sections/{$section->id}", $rating->refresh(), $score];
    }

    /** @return array{0: User, 1: string, 2: Field, 3: Field} */
    private function dwightWithABirthday(): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = Structure::withFields($user, [['type' => FieldTypeEnum::RecurringDate, 'label' => 'Birthday'], ['type' => FieldTypeEnum::Text, 'label' => 'Nickname']]);
        $section = StructureVersionSection::query()->where('structure_version_id', $version->id)->sole();
        $dwight = Contact::factory()->create([
            'vault_id' => $vault->id,
            'account_id' => $user->account_id,
            'structure_version_id' => $version->id,
        ]);
        [$birthday, $nickname] = $section->sectionVersion->fields->sortBy('position')->values()->all();

        return [$user, "/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/sections/{$section->id}", $birthday, $nickname];
    }

    /** @return array{0: User, 1: string, 2: Field, 3: Field} */
    private function dwightWithAPhoto(): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = Structure::withFields($user, [['type' => FieldTypeEnum::Image, 'label' => 'Photo'], ['type' => FieldTypeEnum::Text, 'label' => 'Nickname']]);
        $section = StructureVersionSection::query()->where('structure_version_id', $version->id)->sole();
        $dwight = Contact::factory()->create([
            'vault_id' => $vault->id,
            'account_id' => $user->account_id,
            'structure_version_id' => $version->id,
        ]);
        [$photo, $nickname] = $section->sectionVersion->fields->sortBy('position')->values()->all();

        return [$user, "/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/sections/{$section->id}", $photo, $nickname];
    }

    /** @return array{0: User, 1: string, 2: Field, 3: Field} */
    private function dwightWithTwoTextFields(): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = Structure::withFields($user, [['type' => FieldTypeEnum::Text, 'label' => 'Nickname'], ['type' => FieldTypeEnum::Text, 'label' => 'Motto']]);
        $section = StructureVersionSection::query()->where('structure_version_id', $version->id)->sole();
        $dwight = Contact::factory()->create([
            'vault_id' => $vault->id,
            'account_id' => $user->account_id,
            'structure_version_id' => $version->id,
        ]);
        [$nickname, $motto] = $section->sectionVersion->fields->sortBy('position')->values()->all();

        return [$user, "/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/sections/{$section->id}", $nickname, $motto];
    }

    /** @return array{0: User, 1: Vault, 2: Contact, 3: StructureVersionSection, 4: ValueList} */
    private function dwightWithCategories(): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = Structure::withFields($user, [['type' => FieldTypeEnum::Multiselect, 'label' => 'Category']]);
        $list = ValueList::factory()->supplied(ValueListEnum::ContactCategories)->create(['account_id' => $user->account_id]);
        $section = StructureVersionSection::query()->where('structure_version_id', $version->id)->sole();
        Field::query()->where('section_version_id', $section->section_version_id)->update(['value_list_id' => $list->id]);
        $dwight = Contact::factory()->create([
            'vault_id' => $vault->id,
            'account_id' => $user->account_id,
            'structure_version_id' => $version->id,
        ]);

        return [$user, $vault, $dwight, $section, $list];
    }
}
