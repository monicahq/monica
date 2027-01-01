<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Database\Factories;

use App\Models\Contact;
use App\Models\Task;
use App\Models\TaskLink;
use Illuminate\Database\Eloquent\Factories\Factory;
use Override;

/** @extends Factory<TaskLink> */
class TaskLinkFactory extends Factory
{
    protected $model = TaskLink::class;

    /** @return array<string, mixed> */
    #[Override]
    public function definition(): array
    {
        return [
            'task_id' => Task::factory(),
            'linkable_type' => new Contact()->getMorphClass(),
            'linkable_id' => function (array $attributes): int {
                $task = Task::query()->findOrFail($attributes['task_id']);

                return Contact::factory()->create(['account_id' => $task->account_id, 'vault_id' => $task->vault_id])->id;
            },
            'created_by_user_id' => null,
        ];
    }
}
