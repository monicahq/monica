<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api\Tasks;

use App\Actions\CreateTaskRelationship;
use App\Actions\DestroyTaskRelationship;
use App\Enums\TaskRelationshipTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Resources\TaskRelationshipResource;
use App\Models\Task;
use App\Models\TaskRelationship;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TaskRelationshipController extends Controller
{
    use FindsTasks;

    public function index(Request $request, string $vault, string $task): JsonResponse
    {
        $task = $this->task($request, $vault, $task);

        $relationships = $this->relationships($request->user(), $task)
            ->with(['task', 'relatedTask'])
            ->orderBy('id')
            ->paginate($this->perPage($request));

        return response()->json([
            'data' => array_map(
                fn (TaskRelationship $relationship): array => new TaskRelationshipResource($relationship, $task)->resolve($request),
                $relationships->items(),
            ),
            'meta' => [
                'page' => $relationships->currentPage(),
                'per_page' => $relationships->perPage(),
                'total' => $relationships->total(),
            ],
        ]);
    }

    public function create(Request $request, string $vault, string $task): JsonResponse
    {
        $task = $this->task($request, $vault, $task);

        $validated = $request->validate([
            'type' => ['required', Rule::enum(TaskRelationshipTypeEnum::class)],
            'related_task' => ['required', 'uuid'],
        ]);

        $relatedTask = Task::query()
            ->where('vault_id', $task->vault_id)
            ->readableBy($request->user())
            ->where('uuid', $validated['related_task'])
            ->first() ?? throw ValidationException::withMessages(['related_task' => __('That task does not exist.')]);

        $relationship = new CreateTaskRelationship(
            user: $request->user(),
            task: $task,
            relatedTask: $relatedTask,
            type: TaskRelationshipTypeEnum::from($validated['type']),
        )->execute();

        return new TaskRelationshipResource($relationship, $task)->response($request)->setStatusCode(201);
    }

    public function destroy(Request $request, string $vault, string $task, string $relationship): Response
    {
        $task = $this->task($request, $vault, $task);

        new DestroyTaskRelationship(
            user: $request->user(),
            task: $task,
            relationship: $this->relationships($request->user(), $task)->where('uuid', $relationship)->firstOrFail(),
        )->execute();

        return response()->noContent(204);
    }

    /** @return Builder<TaskRelationship> */
    private function relationships(User $reader, Task $task): Builder
    {
        return TaskRelationship::query()
            ->where(fn (Builder $query): Builder => $query->where('task_id', $task->id)->orWhere('related_task_id', $task->id))
            ->whereHas('task', fn (Builder $query): Builder => $query->readableBy($reader))
            ->whereHas('relatedTask', fn (Builder $query): Builder => $query->readableBy($reader));
    }
}
