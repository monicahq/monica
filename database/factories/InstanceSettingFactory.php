<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Database\Factories;

use App\Enums\InstanceSettingEnum;
use App\Models\InstanceSetting;
use Illuminate\Database\Eloquent\Factories\Factory;
use Override;

/** @extends Factory<InstanceSetting> */
class InstanceSettingFactory extends Factory
{
    protected $model = InstanceSetting::class;

    /** @return array<string, mixed> */
    #[Override]
    public function definition(): array
    {
        return [
            'name' => InstanceSettingEnum::FreeContactLimit->value,
            'value' => (string) fake()->numberBetween(1, 500),
        ];
    }
}
