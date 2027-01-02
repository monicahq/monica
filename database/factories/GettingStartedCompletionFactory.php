<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Database\Factories;

use App\Enums\GettingStartedStepEnum;
use App\Models\GettingStartedCompletion;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Override;

/** @extends Factory<GettingStartedCompletion> */
class GettingStartedCompletionFactory extends Factory
{
    protected $model = GettingStartedCompletion::class;

    /** @return array<string, mixed> */
    #[Override]
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'step' => GettingStartedStepEnum::FirstContact,
            'completed_at' => now(),
        ];
    }
}
