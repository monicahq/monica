<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api\Tasks;

use App\Actions\AssignTask;
use App\Actions\SetTaskAssignees;
use App\Actions\UnassignTask;
use App\Helpers\VaultPeople;
use App\Http\Controllers\Controller;
use App\Http\Resources\TaskAssigneeResource;
use App\Models\TaskAssignment;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TaskAssigneeController extends Controller
{
    use FindsTasks;

    public function index(Request $request, string $vault, string $task): JsonResponse
    {
        $task = $this->task($request, $vault, $task);

        $assignments = $task->assignments()->with('user')->orderBy('id')->get()
            ->filter(fn (TaskAssignment $assignment): bool => app(VaultPeople::class)->includes($task->vault, $assignment->user))
            ->values();

        return response()->json(['data' => TaskAssigneeResource::collection($assignments)->resolve($request)]);
    }

    public function create(Request $request, string $vault, string $task): JsonResponse
    {
        $task = $this->task($request, $vault, $task);

        $validated = $request->validate([
            'assignees' => ['required', 'array'],
            'assignees.*' => ['required', 'integer'],
        ]);

        new AssignTask(user: $request->user(), task: $task, assignees: array_values($validated['assignees']))->execute();

        return $this->answer($request, $task);
    }

    public function update(Request $request, string $vault, string $task): JsonResponse
    {
        $task = $this->task($request, $vault, $task);

        $validated = $request->validate([
            'assignees' => ['present', 'array'],
            'assignees.*' => ['required', 'integer'],
        ]);

        new SetTaskAssignees(user: $request->user(), task: $task, assignees: array_values($validated['assignees']))->execute();

        return $this->answer($request, $task);
    }

    public function destroy(Request $request, string $vault, string $task, string $user): Response
    {
        $task = $this->task($request, $vault, $task);
        $person = app(VaultPeople::class)->in($task->vault)->firstWhere('id', (int) $user) ?? throw new ModelNotFoundException;

        new UnassignTask(user: $request->user(), task: $task, person: $person)->execute();

        return response()->noContent(204);
    }
}
