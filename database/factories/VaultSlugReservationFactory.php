<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Database\Factories;

use App\Models\Vault;
use App\Models\VaultSlugReservation;
use Illuminate\Database\Eloquent\Factories\Factory;
use Override;

/** @extends Factory<VaultSlugReservation> */
class VaultSlugReservationFactory extends Factory
{
    protected $model = VaultSlugReservation::class;

    /** @return array<string, mixed> */
    #[Override]
    public function definition(): array
    {
        return [
            'vault_id' => Vault::factory(),
            'account_id' => fn (array $attributes): int => Vault::query()->findOrFail($attributes['vault_id'])->account_id,
            'slug' => $this->faker->unique()->slug(2),
        ];
    }
}
