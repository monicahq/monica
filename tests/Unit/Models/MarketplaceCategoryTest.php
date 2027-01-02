<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Models;

use App\Models\MarketplaceCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class MarketplaceCategoryTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_lists_the_categories_under_it_in_order(): void
    {
        $health = MarketplaceCategory::factory()->create();
        MarketplaceCategory::factory()->under($health)->create(['position' => 2]);
        MarketplaceCategory::factory()->under($health)->create(['position' => 1]);

        $this->assertEquals([1, 2], $health->children->pluck('position')->all());
    }
}
