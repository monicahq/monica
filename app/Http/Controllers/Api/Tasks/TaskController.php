<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api\Tasks;

use App\Actions\CreateTask;
use App\Actions\DestroyTask;
use App\Actions\UpdateTask;
use App\Helpers\TaskFilters;
use App\Http\Controllers\Controller;
use App\Http\Resources\TaskResource;
use App\Models\KnowledgeNote;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TaskController extends Controller
{
    use FindsTasks;

    public function index(Request $request, string $vault): JsonResponse
    {
        $vault = $this->vault($request, $vault);

        $filters = new TaskFilters(
            reader: $request->user(),
            vault: $vault,
            filters: $request->validate(TaskFilters::rules($request->user()->account)),
        );

        $tasks = $filters->query()->withDetails($request->user())->paginate($this->perPage($request));

        return response()->json([
            'data' => TaskResource::collection($tasks->items())->resolve($request),
            'meta' => [
                'page' => $tasks->currentPage(),
                'per_page' => $tasks->perPage(),
                'total' => $tasks->total(),
            ],
        ]);
    }

    public function show(Request $request, string $vault, string $task): JsonResponse
    {
        return $this->answer($request, $this->task($request, $vault, $task));
    }

    public function create(Request $request, string $vault): JsonResponse
    {
        $vault = $this->vault($request, $vault);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:'.KnowledgeNote::MAX_BODY_LENGTH],
            'due_date' => ['nullable', 'date_format:Y-m-d'],
            'assignees' => ['nullable', 'array'],
            'assignees.*' => ['required', 'integer'],
            'links' => ['nullable', 'array'],
            'links.*.type' => ['required', 'string'],
            'links.*.id' => ['required', 'string'],
        ]);

        $task = new CreateTask(
            user: $request->user(),
            vault: $vault,
            title: $validated['title'],
            description: $validated['description'] ?? null,
            dueDate: isset($validated['due_date']) ? CarbonImmutable::parse($validated['due_date']) : null,
            assignees: isset($validated['assignees']) ? array_values($validated['assignees']) : null,
            links: array_values($validated['links'] ?? []),
        )->execute();

        return $this->answer($request, $task, 201);
    }

    public function update(Request $request, string $vault, string $task): JsonResponse
    {
        $task = $this->task($request, $vault, $task);

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string', 'max:'.KnowledgeNote::MAX_BODY_LENGTH],
            'due_date' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
        ]);

        $dueDate = array_key_exists('due_date', $validated) ? $validated['due_date'] : $task->due_date?->toDateString();

        new UpdateTask(
            user: $request->user(),
            task: $task,
            title: $validated['title'] ?? $task->title,
            description: array_key_exists('description', $validated) ? $validated['description'] : $task->description,
            dueDate: $dueDate === null ? null : CarbonImmutable::parse($dueDate),
        )->execute();

        return $this->answer($request, $task);
    }

    public function destroy(Request $request, string $vault, string $task): Response
    {
        new DestroyTask(user: $request->user(), task: $this->task($request, $vault, $task))->execute();

        return response()->noContent(204);
    }
}
