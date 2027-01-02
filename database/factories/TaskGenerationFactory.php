<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Database\Factories;

use App\Models\Reminder;
use App\Models\Task;
use App\Models\TaskGeneration;
use Illuminate\Database\Eloquent\Factories\Factory;
use Override;

/** @extends Factory<TaskGeneration> */
class TaskGenerationFactory extends Factory
{
    protected $model = TaskGeneration::class;

    /** @return array<string, mixed> */
    #[Override]
    public function definition(): array
    {
        return [
            'reminder_id' => Reminder::factory(),
            'task_id' => fn (array $attributes): Task => Task::factory()->create([
                'vault_id' => Reminder::withTrashed()->findOrFail($attributes['reminder_id'])->vault_id,
            ]),
            'local_date' => now()->toDateString(),
        ];
    }
}
