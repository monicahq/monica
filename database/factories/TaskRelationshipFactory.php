<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Database\Factories;

use App\Enums\TaskRelationshipTypeEnum;
use App\Models\Task;
use App\Models\TaskRelationship;
use Illuminate\Database\Eloquent\Factories\Factory;
use Override;

/** @extends Factory<TaskRelationship> */
class TaskRelationshipFactory extends Factory
{
    protected $model = TaskRelationship::class;

    /** @return array<string, mixed> */
    #[Override]
    public function definition(): array
    {
        return [
            'task_id' => Task::factory(),
            'related_task_id' => fn (array $attributes): int => Task::factory()->create([
                'vault_id' => Task::query()->findOrFail($attributes['task_id'])->vault_id,
            ])->id,
            'type' => TaskRelationshipTypeEnum::Blocks,
            'created_by_user_id' => null,
        ];
    }
}
