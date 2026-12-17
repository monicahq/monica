<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Database\Factories;

use App\Enums\VaultColourEnum;
use App\Models\SmartList;
use App\Models\Vault;
use Illuminate\Database\Eloquent\Factories\Factory;
use Override;

/** @extends Factory<SmartList> */
class SmartListFactory extends Factory
{
    protected $model = SmartList::class;

    /** @return array<string, mixed> */
    #[Override]
    public function definition(): array
    {
        return [
            'vault_id' => Vault::factory(),
            'account_id' => fn (array $attributes): int => Vault::query()->findOrFail($attributes['vault_id'])->account_id,
            'name' => fake()->randomElement(['Scranton branch', 'Party planning committee', 'Finer things club']),
            'description' => null,
            'icon' => null,
            'colour' => VaultColourEnum::Blue,
            'position' => fn (array $attributes): int => SmartList::query()->where('vault_id', $attributes['vault_id'])->count() + 1,
            'template_ids' => null,
            'definition' => ['match' => 'all', 'conditions' => [
                ['criterion' => 'favourite', 'operator' => 'is_true'],
            ]],
        ];
    }
}
