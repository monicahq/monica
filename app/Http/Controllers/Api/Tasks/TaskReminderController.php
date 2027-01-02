<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api\Tasks;

use App\Actions\CreateManualReminder;
use App\Actions\DestroyReminder;
use App\Actions\UpdateReminder;
use App\Enums\ReminderCadenceEnum;
use App\Exceptions\ReminderIsNotValid;
use App\Http\Controllers\Controller;
use App\Http\Resources\ReminderResource;
use App\Models\Reminder;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TaskReminderController extends Controller
{
    use FindsTasks;

    public function index(Request $request, string $vault, string $task): JsonResponse
    {
        $task = $this->task($request, $vault, $task);

        $reminders = $task->reminders()
            ->with(['vault', 'field', 'fieldValue', 'remindable', 'recipients', 'taskAssignees'])
            ->orderBy('id')
            ->paginate($this->perPage($request));

        return response()->json([
            'data' => ReminderResource::collection($reminders->items())->resolve(),
            'meta' => [
                'page' => $reminders->currentPage(),
                'per_page' => $reminders->perPage(),
                'total' => $reminders->total(),
            ],
        ]);
    }

    public function create(Request $request, string $vault, string $task): JsonResponse
    {
        $task = $this->task($request, $vault, $task);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'starts_on' => ['required', 'date_format:Y-m-d'],
            'cadence' => ['required', Rule::in(ReminderCadenceEnum::values())],
            'interval' => ['nullable', 'integer', 'min:1', 'max:'.Reminder::MAXIMUM_INTERVAL],
            'time' => ['required', 'date_format:H:i'],
            'timezone' => ['nullable', 'string', 'timezone'],
            'recipients' => ['sometimes', 'array'],
            'recipients.*' => ['required', 'integer'],
            'notifies_assignees' => ['sometimes', 'required', 'boolean'],
        ]);

        try {
            $reminder = new CreateManualReminder(
                user: $request->user(),
                record: $task,
                name: $validated['name'],
                startsOn: $validated['starts_on'],
                cadence: ReminderCadenceEnum::from($validated['cadence']),
                timeOfDay: $validated['time'],
                frequencyInterval: (int) ($validated['interval'] ?? 1),
                timezone: $validated['timezone'] ?? null,
                recipients: isset($validated['recipients']) ? array_values($validated['recipients']) : null,
                notifiesAssignees: $request->boolean('notifies_assignees'),
            )->execute();
        } catch (ReminderIsNotValid $e) {
            throw ValidationException::withMessages([$e->field ?? 'starts_on' => $e->getMessage()]);
        }

        return new ReminderResource($reminder->load(['vault', 'remindable', 'recipients']))->response()->setStatusCode(201);
    }

    public function show(Request $request, string $vault, string $task, string $reminder): JsonResponse
    {
        $task = $this->task($request, $vault, $task);

        return new ReminderResource($this->reminder($task, $reminder))->response()->setStatusCode(200);
    }

    public function update(Request $request, string $vault, string $task, string $reminder): JsonResponse
    {
        $task = $this->task($request, $vault, $task);
        $reminder = $this->reminder($task, $reminder);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'starts_on' => ['nullable', 'date_format:Y-m-d'],
            'cadence' => ['sometimes', 'required', Rule::in(ReminderCadenceEnum::values())],
            'interval' => ['nullable', 'integer', 'min:1', 'max:'.Reminder::MAXIMUM_INTERVAL],
            'time' => ['sometimes', 'required', 'date_format:H:i'],
            'timezone' => ['nullable', 'string', 'timezone'],
            'recipients' => ['sometimes', 'array'],
            'recipients.*' => ['required', 'integer'],
            'notifies_assignees' => ['sometimes', 'required', 'boolean'],
        ]);

        try {
            new UpdateReminder(
                user: $request->user(),
                reminder: $reminder,
                cadence: isset($validated['cadence']) ? ReminderCadenceEnum::from($validated['cadence']) : $reminder->cadence,
                timeOfDay: $validated['time'] ?? $reminder->time_of_day,
                name: $validated['name'] ?? $reminder->name,
                frequencyInterval: (int) ($validated['interval'] ?? $reminder->frequency_interval),
                timezone: $validated['timezone'] ?? null,
                startsOn: $validated['starts_on'] ?? null,
                recipients: isset($validated['recipients']) ? array_values($validated['recipients']) : null,
                notifiesAssignees: $request->has('notifies_assignees') ? $request->boolean('notifies_assignees') : null,
            )->execute();
        } catch (ReminderIsNotValid $e) {
            throw ValidationException::withMessages([$e->field ?? 'starts_on' => $e->getMessage()]);
        }

        return new ReminderResource($this->reminder($task, $reminder->uuid))->response()->setStatusCode(200);
    }

    public function destroy(Request $request, string $vault, string $task, string $reminder): Response
    {
        $task = $this->task($request, $vault, $task);

        new DestroyReminder(user: $request->user(), reminder: $this->reminder($task, $reminder))->execute();

        return response()->noContent(204);
    }

    private function reminder(Task $task, string $uuid): Reminder
    {
        return $task->reminders()
            ->where('uuid', $uuid)
            ->with(['vault', 'field', 'fieldValue', 'remindable', 'recipients', 'taskAssignees'])
            ->firstOrFail();
    }
}
