<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Database\Seeders;

use App\Enums\MarketplaceCategoryEnum;
use App\Models\MarketplaceCategory;
use Illuminate\Database\Seeder;

class MarketplaceCategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (MarketplaceCategoryEnum::cases() as $position => $case) {
            $category = MarketplaceCategory::query()->firstOrNew(['key' => $case->value]);

            $category->name_translation_key = $case->label();
            $category->description_translation_key = $case->description();
            $category->icon = $case->icon();
            $category->position = $position + 1;
            $category->save();
        }
    }
}
