<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Database\Factories;

use App\Enums\ValueListEnum;
use App\Models\Account;
use App\Models\ValueList;
use Illuminate\Database\Eloquent\Factories\Factory;
use Override;

/** @extends Factory<ValueList> */
class ValueListFactory extends Factory
{
    protected $model = ValueList::class;

    /** @return array<string, mixed> */
    #[Override]
    public function definition(): array
    {
        return [
            'account_id' => Account::factory(),
            'key' => null,
            'name' => fake()->words(2, true),
            'name_translation_key' => null,
            'description' => fake()->sentence(),
            'is_system' => false,
            'allows_user_values' => true,
            'is_shared' => true,
            'position' => 1,
        ];
    }

    public function ownedByAField(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_shared' => false,
        ]);
    }

    public function supplied(ValueListEnum $list = ValueListEnum::PhoneLabels): static
    {
        return $this->state(fn (array $attributes): array => [
            'key' => $list->value,
            'name' => null,
            'name_translation_key' => $list->label(),
            'description' => $list->description(),
            'is_system' => true,
        ]);
    }
}
