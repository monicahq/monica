<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Migrations;

use App\Enums\FieldTypeEnum;
use App\Enums\ValueListEnum;
use App\Models\Account;
use App\Models\Field;
use App\Models\Section;
use App\Models\SectionVersion;
use App\Models\Structure;
use App\Models\StructureVersion;
use App\Models\StructureVersionSection;
use App\Models\ValueList;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class BackfillLabelListsOfTemplateFieldsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_gives_a_template_field_the_label_list_of_its_own_account(): void
    {
        $dunderMifflin = Account::factory()->create();
        $sabre = Account::factory()->create();
        $ours = ValueList::factory()->supplied(ValueListEnum::EmailLabels)->create(['account_id' => $dunderMifflin->id]);
        ValueList::factory()->supplied(ValueListEnum::EmailLabels)->create(['account_id' => $sabre->id]);
        $field = $this->fieldIn($dunderMifflin, FieldTypeEnum::Email);

        $this->migration()->up();

        $this->assertSame($ours->id, $field->refresh()->value_list_id);
    }

    #[Test]
    public function it_leaves_a_field_of_a_life_event_type_without_labels(): void
    {
        $account = Account::factory()->create();
        ValueList::factory()->supplied(ValueListEnum::PhoneLabels)->create(['account_id' => $account->id]);
        $field = $this->fieldIn($account, FieldTypeEnum::Phone);
        $structure = Structure::factory()->forLifeEvent()->create(['account_id' => $account->id]);
        StructureVersionSection::factory()->create([
            'structure_version_id' => StructureVersion::factory()->create(['structure_id' => $structure->id])->id,
            'section_version_id' => $field->section_version_id,
        ]);

        $this->migration()->up();

        $this->assertNull($field->refresh()->value_list_id);
    }

    #[Test]
    public function it_leaves_a_field_alone_when_the_account_deleted_its_label_list(): void
    {
        $account = Account::factory()->create();
        ValueList::factory()->supplied(ValueListEnum::AddressLabels)->create(['account_id' => $account->id])->delete();
        $field = $this->fieldIn($account, FieldTypeEnum::Address);

        $this->migration()->up();

        $this->assertNull($field->refresh()->value_list_id);
    }

    private function fieldIn(Account $account, FieldTypeEnum $type): Field
    {
        $sectionVersion = SectionVersion::factory()->create([
            'section_id' => Section::factory()->create(['account_id' => $account->id])->id,
        ]);

        return Field::factory()->create([
            'section_version_id' => $sectionVersion->id,
            'type' => $type,
            'value_list_id' => null,
        ]);
    }

    private function migration(): Migration
    {
        return require database_path('migrations/2026_12_12_000001_backfill_label_lists_of_template_fields.php');
    }
}
