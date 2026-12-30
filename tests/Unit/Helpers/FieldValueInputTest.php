<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Enums\CalendarSystemEnum;
use App\Enums\FieldTypeEnum;
use App\Helpers\FieldValueInput;
use App\Models\Contact;
use App\Models\Entity;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class FieldValueInputTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_gives_text_back_as_it_is_stored(): void
    {
        $user = User::factory()->create();

        $this->assertSame('Scranton', FieldValueInput::of($this->value($user, FieldTypeEnum::Text, ['value_string' => 'Scranton']))['value']);
        $this->assertSame('Bears, beets.', FieldValueInput::of($this->value($user, FieldTypeEnum::Textarea, ['value_text' => 'Bears, beets.']))['value']);
    }

    #[Test]
    public function it_gives_a_number_back_as_a_number(): void
    {
        $user = User::factory()->create();

        $this->assertSame(42, FieldValueInput::of($this->value($user, FieldTypeEnum::Number, ['value_number' => '42.000000']))['value']);
        $this->assertSame(1234.56, FieldValueInput::of($this->value($user, FieldTypeEnum::Number, ['value_number' => '1234.560000']))['value']);
        $this->assertSame(90, FieldValueInput::of($this->value($user, FieldTypeEnum::Duration, ['value_number' => '90']))['value']);
    }

    #[Test]
    public function it_gives_a_number_back_when_the_database_returns_a_number(): void
    {
        $user = User::factory()->create();

        $this->assertSame(1234.56, FieldValueInput::of($this->value($user, FieldTypeEnum::Number, ['value_number' => 1234.56]))['value']);
        $this->assertSame(42, FieldValueInput::of($this->value($user, FieldTypeEnum::Number, ['value_number' => 42.0]))['value']);
        $this->assertSame(0, FieldValueInput::of($this->value($user, FieldTypeEnum::Number, ['value_number' => 0]))['value']);
        $this->assertNull(FieldValueInput::of($this->value($user, FieldTypeEnum::Number, ['value_number' => null]))['value']);
    }

    #[Test]
    public function it_gives_a_yes_or_no_back_as_a_boolean(): void
    {
        $user = User::factory()->create();

        $this->assertFalse(FieldValueInput::of($this->value($user, FieldTypeEnum::Boolean, ['value_boolean' => false]))['value']);
    }

    #[Test]
    public function it_gives_a_date_back_with_the_parts_nobody_knows(): void
    {
        $user = User::factory()->create();

        $input = FieldValueInput::of($this->value($user, FieldTypeEnum::RecurringDate, [
            'value_date' => FieldValue::PLACEHOLDER_YEAR.'-03-15',
            'year_is_unknown' => true,
        ]));

        $this->assertSame(FieldValue::PLACEHOLDER_YEAR.'-03-15', $input['value']);
        $this->assertTrue($input['year_is_unknown']);
        $this->assertFalse($input['month_is_unknown']);
    }

    #[Test]
    public function it_gives_a_date_in_another_calendar_back_with_its_parts_and_its_next_day(): void
    {
        CarbonImmutable::setTestNow('2026-12-17');

        $user = User::factory()->create();

        $input = FieldValueInput::of($this->value($user, FieldTypeEnum::RecurringDate, [
            'value_date' => null,
            'year_is_unknown' => true,
            'calendar_system' => CalendarSystemEnum::Chinese,
            'calendar_month' => 1,
            'calendar_day' => 15,
        ]));

        $this->assertNull($input['value']);
        $this->assertSame('chinese', $input['calendar']);
        $this->assertSame(['year' => null, 'month' => 1, 'day' => 15, 'is_leap_month' => false], $input['calendar_date']);
        $this->assertSame('2027-02-20', $input['next_occurrence_on']);
    }

    #[Test]
    public function it_gives_a_gregorian_date_back_without_calendar_parts(): void
    {
        CarbonImmutable::setTestNow('2026-12-17');

        $user = User::factory()->create();

        $input = FieldValueInput::of($this->value($user, FieldTypeEnum::RecurringDate, ['value_date' => '1965-03-15']));

        $this->assertSame('gregorian', $input['calendar']);
        $this->assertNull($input['calendar_date']);
        $this->assertSame('2027-03-15', $input['next_occurrence_on']);
        $this->assertArrayNotHasKey('calendar', FieldValueInput::of($this->value($user, FieldTypeEnum::Date, ['value_date' => '1965-03-15'])));
    }

    #[Test]
    public function it_gives_a_choice_back_as_the_ids_of_the_items_chosen(): void
    {
        $user = User::factory()->create();

        $this->assertSame(7, FieldValueInput::of($this->value($user, FieldTypeEnum::Select, ['value_list_item_id' => 7]))['value']);
        $this->assertSame([3, 5], FieldValueInput::of($this->value($user, FieldTypeEnum::Multiselect, ['value_list_item_ids' => ['3', 5]]))['value']);
    }

    #[Test]
    public function it_gives_the_label_of_a_phone_number_apart_from_its_value(): void
    {
        $user = User::factory()->create();

        $input = FieldValueInput::of($this->value($user, FieldTypeEnum::Phone, [
            'value_string' => '+1 570 555 0100',
            'value_list_item_id' => 4,
            'label_wording' => 'Warehouse',
        ]));

        $this->assertSame('+1 570 555 0100', $input['value']);
        $this->assertSame(4, $input['label_id']);
        $this->assertSame('Warehouse', $input['label_wording']);
    }

    #[Test]
    public function it_leaves_the_label_out_of_a_field_that_carries_none(): void
    {
        $user = User::factory()->create();

        $input = FieldValueInput::of($this->value($user, FieldTypeEnum::Select, ['value_list_item_id' => 7]));

        $this->assertNull($input['label_id']);
        $this->assertNull($input['label_wording']);
    }

    #[Test]
    public function it_gives_an_address_back_with_the_code_of_its_country(): void
    {
        $user = User::factory()->create();

        $input = FieldValueInput::of($this->value($user, FieldTypeEnum::Address, ['value_json' => [
            'street' => '1725 Slough Avenue',
            'city' => 'Scranton',
            'country' => 'United States',
            'country_code' => 'US',
        ]]));

        $this->assertSame([
            'po_box' => '',
            'extended' => '',
            'street' => '1725 Slough Avenue',
            'city' => 'Scranton',
            'region' => '',
            'postal_code' => '',
            'country' => 'US',
        ], $input['value']);
    }

    #[Test]
    public function it_gives_a_country_typed_by_hand_back_as_its_name(): void
    {
        $user = User::factory()->create();

        $input = FieldValueInput::of($this->value($user, FieldTypeEnum::Address, ['value_json' => [
            'city' => 'Schrute Farms',
            'country' => 'Dwightania',
        ]]));

        $this->assertSame('', $input['value']['country']);
        $this->assertSame('Dwightania', $input['value']['country_name']);
    }

    #[Test]
    public function it_gives_a_relation_back_as_the_id_of_the_record_it_names(): void
    {
        $user = User::factory()->create();
        $jan = Contact::factory()->create(['account_id' => $user->account_id]);
        $sprinkles = Entity::factory()->create();

        $this->assertSame($jan->uuid, FieldValueInput::of($this->value($user, FieldTypeEnum::Relation, ['related_contact_id' => $jan->id]))['value']);
        $this->assertSame($sprinkles->uuid, FieldValueInput::of($this->value($user, FieldTypeEnum::Relation, ['related_entity_id' => $sprinkles->id]))['value']);
    }

    #[Test]
    public function it_gives_nothing_for_an_empty_field(): void
    {
        $user = User::factory()->create();

        $this->assertNull(FieldValueInput::of($this->value($user, FieldTypeEnum::Email, ['value_string' => null]))['value']);
        $this->assertNull(FieldValueInput::of($this->value($user, FieldTypeEnum::Date, ['value_date' => null]))['value']);
    }

    #[Test]
    public function it_gives_no_input_for_a_file_since_the_api_cannot_receive_one(): void
    {
        $user = User::factory()->create();

        $this->assertNull(FieldValueInput::of($this->value($user, FieldTypeEnum::Image, [])));
    }

    /** @param  array<string, mixed>  $attributes */
    private function value(User $user, FieldTypeEnum $type, array $attributes): FieldValue
    {
        $field = Field::factory()->create(['account_id' => $user->account_id, 'type' => $type]);

        return FieldValue::factory()->make(array_merge([
            'account_id' => $user->account_id,
            'field_id' => $field->id,
            'value_string' => null,
        ], $attributes));
    }
}
