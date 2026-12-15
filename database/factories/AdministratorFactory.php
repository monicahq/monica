<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Database\Factories;

use App\Models\Administrator;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Override;

/** @extends Factory<Administrator> */
class AdministratorFactory extends Factory
{
    protected $model = Administrator::class;

    /** @return array<string, mixed> */
    #[Override]
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'granted_by_user_id' => null,
        ];
    }

    public function grantedBy(User $administrator): static
    {
        return $this->state(fn (array $attributes): array => [
            'granted_by_user_id' => $administrator->id,
        ]);
    }
}
