<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api\Tasks;

use App\Actions\AnswerReminderOccurrence;
use App\Enums\ReminderAnswerEnum;
use App\Http\Controllers\Controller;
use App\Http\Resources\ReminderOccurrenceResource;
use App\Models\ReminderOccurrence;
use App\Models\Task;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TaskReminderOccurrenceAnswerController extends Controller
{
    use FindsTasks;

    public function update(Request $request, string $vault, string $task, string $occurrence): JsonResponse
    {
        $task = $this->task($request, $vault, $task);
        $occurrence = $this->occurrence($task, $occurrence);

        $validated = $request->validate([
            'answer' => ['required', 'string', Rule::in(ReminderAnswerEnum::values())],
        ]);

        try {
            $occurrence = new AnswerReminderOccurrence(
                user: $request->user(),
                occurrence: $occurrence,
                answer: ReminderAnswerEnum::from($validated['answer']),
            )->execute();
        } catch (AuthorizationException $e) {
            throw ValidationException::withMessages(['answer' => $e->getMessage()]);
        }

        return new ReminderOccurrenceResource($occurrence->load(['vault', 'reminder.remindable']))->response()->setStatusCode(200);
    }

    private function occurrence(Task $task, string $uuid): ReminderOccurrence
    {
        return ReminderOccurrence::query()
            ->where('account_id', $task->account_id)
            ->where('uuid', $uuid)
            ->whereIn('reminder_id', $task->reminders()->select('id'))
            ->firstOrFail();
    }
}
