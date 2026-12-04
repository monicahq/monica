<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Database\Factories;

use App\Models\Entity;
use App\Models\EntityType;
use App\Models\StructureVersion;
use App\Models\Vault;
use Illuminate\Database\Eloquent\Factories\Factory;
use Override;

/** @extends Factory<Entity> */
class EntityFactory extends Factory
{
    protected $model = Entity::class;

    /** @return array<string, mixed> */
    #[Override]
    public function definition(): array
    {
        return [
            'vault_id' => Vault::factory(),
            'account_id' => fn (array $attributes): int => Vault::query()->findOrFail($attributes['vault_id'])->account_id,
            'entity_type_id' => EntityType::factory(),
            'structure_version_id' => StructureVersion::factory()->published(),
            'name' => fake()->company(),
            'avatar_file_id' => null,
            'avatar_colour' => Entity::AVATAR_COLOURS[0],
            'is_archived' => false,
            'last_consulted_at' => null,
        ];
    }

    public function archived(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_archived' => true,
        ]);
    }
}
