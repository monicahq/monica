<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Migrations;

use App\Enums\AccountImportOutcomeEnum;
use App\Enums\AccountImportSourceEnum;
use App\Enums\DatePrecisionEnum;
use App\Enums\LifeEventSourceEnum;
use App\Models\AccountImport;
use App\Models\AccountImportItem;
use App\Models\Contact;
use App\Models\LifeEvent;
use App\Models\LifeEventParticipant;
use App\Models\LifeEventType;
use App\Models\Vault;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class BackfillDeceasedContactsFromImportsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_marks_the_subject_of_an_imported_death_as_deceased_on_its_date(): void
    {
        $vault = Vault::factory()->create();
        $creed = $this->contactIn($vault, 'Creed');
        $michael = $this->contactIn($vault, 'Michael');
        $this->importedDeath($vault, 'Death', [$creed], '2024-03-04', DatePrecisionEnum::Day);
        $this->importedDeath($vault, 'Death', [$michael, $creed], '2024-04-09', DatePrecisionEnum::Day);

        $this->migration()->up();

        $creed->refresh();
        $this->assertTrue($creed->is_deceased);
        $this->assertSame('2024-03-04', $creed->deceased_on->toDateString());
        $this->assertSame(DatePrecisionEnum::Day, $creed->deceased_date_precision);
        $this->assertFalse($michael->refresh()->is_deceased);
    }

    #[Test]
    public function it_reads_a_death_named_in_another_language_and_keeps_a_day_without_its_year(): void
    {
        $vault = Vault::factory()->create();
        $creed = $this->contactIn($vault, 'Creed');
        $this->importedDeath($vault, 'Décès', [$creed], '1900-11-01', DatePrecisionEnum::Unknown);

        $this->migration()->up();

        $creed->refresh();
        $this->assertTrue($creed->is_deceased);
        $this->assertTrue($creed->deceased_year_is_unknown);
        $this->assertSame('11-01', $creed->deceased_on->format('m-d'));
    }

    #[Test]
    public function it_leaves_alone_a_death_somebody_recorded_by_hand_and_a_first_meeting(): void
    {
        $vault = Vault::factory()->create();
        $jan = $this->contactIn($vault, 'Jan');
        $toby = $this->contactIn($vault, 'Toby');
        $this->importedDeath($vault, 'First meeting', [$toby], '2005-03-24', DatePrecisionEnum::Day);
        $recordedByHand = LifeEvent::factory()->create([
            'vault_id' => $vault->id,
            'account_id' => $vault->account_id,
            'life_event_type_id' => LifeEventType::factory()->create(['account_id' => $vault->account_id, 'key' => null, 'name' => 'Death'])->id,
            'created_from' => LifeEventSourceEnum::Contact,
        ]);
        LifeEventParticipant::factory()->create(['life_event_id' => $recordedByHand->id, 'participant_id' => $jan->id]);

        $this->migration()->up();

        $this->assertFalse($jan->refresh()->is_deceased);
        $this->assertFalse($toby->refresh()->is_deceased);
    }

    private function contactIn(Vault $vault, string $firstName): Contact
    {
        return Contact::factory()->create(['account_id' => $vault->account_id, 'vault_id' => $vault->id, 'first_name' => $firstName]);
    }

    /** @param  list<Contact>  $people */
    private function importedDeath(Vault $vault, string $typeName, array $people, string $happenedOn, DatePrecisionEnum $precision): void
    {
        $lifeEvent = LifeEvent::factory()->create([
            'vault_id' => $vault->id,
            'account_id' => $vault->account_id,
            'life_event_type_id' => LifeEventType::factory()->create(['account_id' => $vault->account_id, 'key' => null, 'name' => $typeName])->id,
            'created_from' => LifeEventSourceEnum::Import,
            'happened_on' => $happenedOn,
            'date_precision' => $precision,
        ]);

        foreach ($people as $position => $person) {
            LifeEventParticipant::factory()->create(['life_event_id' => $lifeEvent->id, 'participant_id' => $person->id, 'position' => $position]);
        }

        AccountImportItem::factory()->create([
            'account_id' => $vault->account_id,
            'account_import_id' => AccountImport::factory()->create(['account_id' => $vault->account_id, 'source_format' => AccountImportSourceEnum::MonicaFour]),
            'kind' => 'life_event',
            'source_uuid' => null,
            'record_type' => $lifeEvent->getMorphClass(),
            'record_id' => $lifeEvent->id,
            'outcome' => AccountImportOutcomeEnum::Imported,
        ]);
    }

    private function migration(): Migration
    {
        return require database_path('migrations/2026_12_11_000001_backfill_deceased_contacts_from_imports.php');
    }
}
