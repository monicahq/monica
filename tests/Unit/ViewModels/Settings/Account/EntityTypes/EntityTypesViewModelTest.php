<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Settings\Account\EntityTypes;

use App\Models\EntityType;
use App\Models\User;
use App\ViewModels\Settings\Account\EntityTypes\EntityTypesViewModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class EntityTypesViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_gives_the_types_of_the_account_in_navigation_order(): void
    {
        $user = User::factory()->create();
        EntityType::factory()->create([
            'account_id' => $user->account_id,
            'name_singular' => 'Company',
            'position' => 2,
        ]);
        EntityType::factory()->create([
            'account_id' => $user->account_id,
            'name_singular' => 'Animal',
            'position' => 1,
        ]);

        $types = new EntityTypesViewModel(user: $user)->types();

        $this->assertCount(2, $types);
        $this->assertSame('Animal', $types[0]['nameSingular']);
        $this->assertSame('Company', $types[1]['nameSingular']);
    }

    #[Test]
    public function it_leaves_out_the_types_of_another_account(): void
    {
        $michael = User::factory()->create();
        $dwight = User::factory()->create();
        EntityType::factory()->create(['account_id' => $dwight->account_id]);

        $this->assertCount(0, new EntityTypesViewModel(user: $michael)->types());
    }

    #[Test]
    public function it_gives_a_row_everything_it_is_drawn_from(): void
    {
        $user = User::factory()->create();
        $entityType = EntityType::factory()->used(4)->create([
            'account_id' => $user->account_id,
            'slug' => 'animals',
            'icon' => 'device',
            'colour' => '#4f8a49',
        ]);

        $row = new EntityTypesViewModel(user: $user)->types()[0];

        $this->assertSame($entityType->id, $row['id']);
        $this->assertSame('animals', $row['slug']);
        $this->assertSame('device', $row['icon']);
        $this->assertSame('#4f8a49', $row['colour']);
        $this->assertSame('color-mix(in srgb, #4f8a49 12%, transparent)', $row['tint']);
        $this->assertTrue($row['isActive']);
    }

    #[Test]
    public function it_says_whether_the_account_has_a_type_of_its_own(): void
    {
        $user = User::factory()->create();

        $this->assertFalse(new EntityTypesViewModel(user: $user)->hasTypes());

        EntityType::factory()->create(['account_id' => $user->account_id]);

        $this->assertTrue(new EntityTypesViewModel(user: $user)->hasTypes());
    }
}
