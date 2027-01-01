<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Database\Factories;

use App\Enums\TaskStatusEnum;
use App\Models\Task;
use App\Models\Vault;
use Illuminate\Database\Eloquent\Factories\Factory;
use Override;

/** @extends Factory<Task> */
class TaskFactory extends Factory
{
    protected $model = Task::class;

    /** @return array<string, mixed> */
    #[Override]
    public function definition(): array
    {
        return [
            'vault_id' => Vault::factory(),
            'account_id' => fn (array $attributes): int => Vault::query()->findOrFail($attributes['vault_id'])->account_id,
            'title' => fake()->sentence(3),
            'description' => null,
            'status' => TaskStatusEnum::Pending,
            'due_date' => null,
            'created_by_user_id' => null,
        ];
    }

    public function completed(): static
    {
        return $this->state(['status' => TaskStatusEnum::Completed, 'completed_at' => now()]);
    }

    public function cancelled(): static
    {
        return $this->state(['status' => TaskStatusEnum::Cancelled, 'cancelled_at' => now()]);
    }
}
