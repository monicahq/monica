<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Migrations;

use App\Enums\PossessionFieldKindEnum;
use App\Models\PossessionField;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class BackfillYearPossessionFieldsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_turns_the_number_fields_named_for_a_year_into_year_fields_in_any_language(): void
    {
        $english = $this->field('Year built', PossessionFieldKindEnum::Number);
        $french = $this->field('Année de construction', PossessionFieldKindEnum::Number);
        $mileage = $this->field('Mileage', PossessionFieldKindEnum::Number);
        $textYear = $this->field('Year', PossessionFieldKindEnum::Text);

        $this->migration()->up();

        $this->assertSame(PossessionFieldKindEnum::Year, $english->refresh()->kind);
        $this->assertSame(PossessionFieldKindEnum::Year, $french->refresh()->kind);
        $this->assertSame(PossessionFieldKindEnum::Number, $mileage->refresh()->kind);
        $this->assertSame(PossessionFieldKindEnum::Text, $textYear->refresh()->kind);
    }

    private function field(string $name, PossessionFieldKindEnum $kind): PossessionField
    {
        return PossessionField::factory()->create(['name' => $name, 'kind' => $kind]);
    }

    private function migration(): Migration
    {
        return require database_path('migrations/2026_12_14_000001_backfill_year_possession_fields.php');
    }
}
