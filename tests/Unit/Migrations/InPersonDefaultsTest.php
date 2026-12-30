<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Migrations;

use App\Enums\LifeEventTypeEnum;
use App\Models\Account;
use App\Models\LifeEventCategory;
use App\Models\LifeEventType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class InPersonDefaultsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_gives_each_supplied_type_the_default_of_its_key_and_leaves_custom_types_alone(): void
    {
        $account = Account::factory()->create();
        $category = LifeEventCategory::factory()->create(['account_id' => $account->id]);

        $supplied = collect(LifeEventTypeEnum::cases())->mapWithKeys(fn (LifeEventTypeEnum $case): array => [
            $case->value => LifeEventType::factory()->create([
                'account_id' => $account->id,
                'life_event_category_id' => $category->id,
                'key' => $case->value,
                'is_system' => true,
            ]),
        ]);
        $namesake = LifeEventType::factory()->create([
            'account_id' => $account->id,
            'life_event_category_id' => $category->id,
            'name' => 'Visit',
        ]);

        Schema::table('life_event_types', fn ($table) => $table->dropColumn('is_in_person'));
        Schema::table('life_events', fn ($table) => $table->dropColumn('is_in_person'));

        $this->migration()->up();

        foreach (LifeEventTypeEnum::cases() as $case) {
            $this->assertSame($case->inPersonDefault(), $supplied[$case->value]->fresh()->is_in_person, $case->value);
        }

        $this->assertNull($namesake->fresh()->is_in_person);
        $this->assertTrue(Schema::hasColumn('life_events', 'is_in_person'));
    }

    private function migration(): Migration
    {
        return require database_path('migrations/2026_12_14_000002_add_is_in_person_to_life_event_types_and_life_events.php');
    }
}
