<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Models;

use App\Enums\CalendarSystemEnum;
use App\Enums\FieldTypeEnum;
use App\Helpers\CalendarDate;
use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\ValueList;
use App\Models\ValueListItem;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class FieldValueTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_loads_the_items_every_multiple_choice_value_holds_in_one_query(): void
    {
        $list = ValueList::factory()->create();
        $beets = ValueListItem::factory()->create(['account_id' => $list->account_id, 'value_list_id' => $list->id, 'position' => 1]);
        $karate = ValueListItem::factory()->create(['account_id' => $list->account_id, 'value_list_id' => $list->id, 'position' => 2]);
        $field = Field::factory()->create(['account_id' => $list->account_id, 'type' => FieldTypeEnum::Multiselect, 'value_list_id' => $list->id]);
        $dwight = FieldValue::factory()->create(['field_id' => $field->id, 'value_string' => null, 'value_list_item_ids' => [$karate->id, $beets->id]]);
        $mose = FieldValue::factory()->create(['field_id' => $field->id, 'value_string' => null, 'value_list_item_ids' => [$beets->id]]);
        $toby = FieldValue::factory()->create(['field_id' => $field->id, 'value_string' => null, 'value_list_item_ids' => null]);

        DB::enableQueryLog();

        FieldValue::loadChosenItems(new Collection([$dwight, $mose, $toby]));

        $this->assertCount(1, DB::getQueryLog());
        $this->assertSame([$beets->id, $karate->id], $dwight->getRelation('chosenItems')->pluck('id')->all());
        $this->assertSame([$beets->id], $mose->getRelation('chosenItems')->pluck('id')->all());
        $this->assertSame([], $toby->getRelation('chosenItems')->all());
    }

    #[Test]
    public function it_reads_the_value_out_of_the_column_the_type_of_the_field_points_at(): void
    {
        $value = FieldValue::factory()->create(['value_string' => 'Scranton']);

        $this->assertEquals('Scranton', $value->value);
    }

    #[Test]
    public function it_reads_the_value_of_a_relation_out_of_whichever_target_it_points_at(): void
    {
        $contact = Contact::factory()->create(['last_name' => 'Schrute']);
        $value = FieldValue::factory()->create([
            'account_id' => $contact->account_id,
            'vault_id' => $contact->vault_id,
            'field_id' => Field::factory()->relation(),
            'value_string' => null,
            'related_contact_id' => $contact->id,
        ]);

        $this->assertEquals($contact->id, $value->value);
    }

    #[Test]
    public function it_reads_no_value_at_all_for_a_field_that_stores_none(): void
    {
        $value = FieldValue::factory()->create([
            'field_id' => Field::factory()->layout(),
            'value_string' => null,
        ]);

        $this->assertSame(FieldTypeEnum::Divider, $value->field->type);
        $this->assertNull($value->value);
    }

    #[Test]
    public function it_shows_only_the_values_that_did_not_leave_the_structure(): void
    {
        $attached = FieldValue::factory()->create(['value_string' => 'Scranton']);
        FieldValue::factory()->detached()->create(['value_string' => 'Utica']);

        $values = FieldValue::query()->attached()->get();

        $this->assertCount(1, $values);
        $this->assertTrue($attached->is($values->first()));
    }

    #[Test]
    public function it_moves_the_record_it_belongs_to_when_it_is_written(): void
    {
        $contact = Contact::factory()->create();
        $contact->forceFill(['updated_at' => CarbonImmutable::now()->subYear()])->saveQuietly();

        FieldValue::factory()->create([
            'valuable_type' => $contact->getMorphClass(),
            'valuable_id' => $contact->id,
            'account_id' => $contact->account_id,
            'vault_id' => $contact->vault_id,
        ]);

        $this->assertTrue($contact->refresh()->updated_at->isToday());
    }

    #[Test]
    public function it_moves_the_record_it_belongs_to_when_it_changes(): void
    {
        $contact = Contact::factory()->create();
        $value = FieldValue::factory()->create([
            'valuable_type' => $contact->getMorphClass(),
            'valuable_id' => $contact->id,
            'account_id' => $contact->account_id,
            'vault_id' => $contact->vault_id,
        ]);
        $contact->forceFill(['updated_at' => CarbonImmutable::now()->subYear()])->saveQuietly();

        $value->update(['value_string' => 'Utica']);

        $this->assertTrue($contact->refresh()->updated_at->isToday());
    }

    #[Test]
    public function it_moves_the_record_it_belongs_to_when_it_is_removed(): void
    {
        $contact = Contact::factory()->create();
        $value = FieldValue::factory()->create([
            'valuable_type' => $contact->getMorphClass(),
            'valuable_id' => $contact->id,
            'account_id' => $contact->account_id,
            'vault_id' => $contact->vault_id,
        ]);
        $contact->forceFill(['updated_at' => CarbonImmutable::now()->subYear()])->saveQuietly();

        $value->delete();

        $this->assertTrue($contact->refresh()->updated_at->isToday());
    }

    #[Test]
    public function it_keeps_a_lower_case_copy_of_the_text_whatever_the_alphabet(): void
    {
        $value = FieldValue::factory()->create(['value_string' => 'Élodie ÇA Δέλτα', 'value_text' => null]);

        $this->assertSame('élodie ça δέλτα', $value->value_folded);

        $value->update(['value_string' => null, 'value_text' => 'Beets, BEARS']);

        $this->assertSame('beets, bears', $value->refresh()->value_folded);
    }

    #[Test]
    public function it_keeps_a_lower_case_copy_of_each_part_of_an_address(): void
    {
        $value = FieldValue::factory()->create([
            'value_string' => null,
            'value_json' => ['street' => '1725 Slough Avenue', 'city' => 'SCRANTON', 'region' => 'Pennsylvania', 'country' => 'US'],
        ]);

        $this->assertEquals(
            ['street' => '1725 slough avenue', 'city' => 'scranton', 'region' => 'pennsylvania', 'country' => 'us'],
            $value->refresh()->value_parts_folded,
        );
        $this->assertNull($value->value_folded);
    }

    #[Test]
    public function it_backfills_folded_values_in_multiple_batches(): void
    {
        $value = FieldValue::factory()->create([
            'value_string' => 'ÉLODIE',
            'value_json' => ['city' => 'MONTRÉAL', 'country' => 'CA'],
        ]);
        $row = (array) DB::table('field_values')->where('id', $value->id)->first();
        unset($row['id']);
        $row['value_folded'] = $row['value_parts_folded'] = null;
        DB::table('field_values')->insert(array_fill(0, 151, $row));

        $migration = require database_path('migrations/2026_12_10_000007_backfill_folded_field_values.php');
        $migration->up();

        $values = FieldValue::query()->where('field_id', $value->field_id);
        $this->assertSame(152, (clone $values)->where('value_folded', 'élodie')->count());
        $this->assertSame(152, $values->where('value_parts_folded->city', 'montréal')->count());
    }

    #[Test]
    public function it_holds_a_date_in_another_calendar_without_a_gregorian_equivalent(): void
    {
        $lunar = FieldValue::factory()->recurringDate()->create([
            'value_date' => null,
            'year_is_unknown' => true,
            'calendar_system' => CalendarSystemEnum::Chinese,
            'calendar_month' => 1,
            'calendar_day' => 15,
        ]);
        $empty = FieldValue::factory()->recurringDate()->create(['value_date' => null]);

        $this->assertTrue($lunar->holdsADate());
        $this->assertEquals(new CalendarDate(calendar: CalendarSystemEnum::Chinese, year: null, month: 1, day: 15), $lunar->calendarDate());
        $this->assertFalse($empty->holdsADate());
        $this->assertNull($empty->calendarDate());
    }

    #[Test]
    public function it_reads_a_gregorian_date_leaving_out_what_is_unknown(): void
    {
        $complete = FieldValue::factory()->recurringDate('1965-03-15')->create();
        $withoutAYear = FieldValue::factory()->recurringDateWithoutAYear()->create();
        $yearOnly = FieldValue::factory()->recurringDate('1965-01-01')->create(['month_is_unknown' => true]);

        $this->assertSame(CalendarSystemEnum::Gregorian, $complete->refresh()->calendar_system);
        $this->assertEquals(new CalendarDate(calendar: CalendarSystemEnum::Gregorian, year: 1965, month: 3, day: 15), $complete->calendarDate());
        $this->assertEquals(new CalendarDate(calendar: CalendarSystemEnum::Gregorian, year: null, month: 3, day: 15), $withoutAYear->calendarDate());
        $this->assertEquals(new CalendarDate(calendar: CalendarSystemEnum::Gregorian, year: 1965, month: null, day: null), $yearOnly->calendarDate());
        $this->assertSame(CalendarSystemEnum::Gregorian, new FieldValue()->calendar_system);
    }
}
