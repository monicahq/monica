<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Database\Factories;

use App\Models\SupportIssueLink;
use App\Models\SupportRequest;
use Illuminate\Database\Eloquent\Factories\Factory;
use Override;

/** @extends Factory<SupportIssueLink> */
class SupportIssueLinkFactory extends Factory
{
    protected $model = SupportIssueLink::class;

    /** @return array<string, mixed> */
    #[Override]
    public function definition(): array
    {
        return [
            'support_request_id' => SupportRequest::factory(),
            'owner' => 'monicahq',
            'repository' => fake()->randomElement(['monica', 'erica']),
            'number' => fake()->numberBetween(1, 9000),
            'user_id' => null,
            'user_name' => fake()->name(),
        ];
    }

    public function unlinked(): static
    {
        return $this->state(fn (): array => [
            'unlinked_at' => now(),
            'unlinked_by_name' => fake()->name(),
        ]);
    }
}
