<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Database\Factories;

use App\Enums\SsoProviderEnum;
use App\Models\ProviderConnection;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Override;

/** @extends Factory<ProviderConnection> */
class ProviderConnectionFactory extends Factory
{
    protected $model = ProviderConnection::class;

    /** @return array<string, mixed> */
    #[Override]
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'provider' => SsoProviderEnum::Google,
            'sso_id' => (string) fake()->unique()->randomNumber(8),
        ];
    }
}
