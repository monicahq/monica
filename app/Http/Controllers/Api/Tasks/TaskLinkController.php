<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api\Tasks;

use App\Actions\LinkTaskToRecord;
use App\Actions\UnlinkTaskFromRecord;
use App\Http\Controllers\Controller;
use App\Http\Resources\TaskLinkResource;
use App\Models\TaskLink;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TaskLinkController extends Controller
{
    use FindsTasks;

    public function index(Request $request, string $vault, string $task): JsonResponse
    {
        $links = $this->task($request, $vault, $task)->links()
            ->with(['linkable' => TaskLink::namedRecords(...)])
            ->orderBy('id')
            ->get()
            ->filter(fn (TaskLink $link): bool => $link->isShownTo($request->user()->account))
            ->values();

        return response()->json(['data' => TaskLinkResource::collection($links)->resolve($request)]);
    }

    public function create(Request $request, string $vault, string $task): JsonResponse
    {
        $task = $this->task($request, $vault, $task);

        $validated = $request->validate([
            'type' => ['required', 'string'],
            'id' => ['required', 'string'],
        ]);

        $link = new LinkTaskToRecord(
            user: $request->user(),
            task: $task,
            type: $validated['type'],
            id: $validated['id'],
        )->execute();

        return new TaskLinkResource($link)->response($request)->setStatusCode(201);
    }

    public function destroy(Request $request, string $vault, string $task, string $link): Response
    {
        $task = $this->task($request, $vault, $task);
        $taskLink = $task->links()->with(['linkable' => TaskLink::namedRecords(...)])->where('uuid', $link)->firstOrFail();

        throw_unless($taskLink->isShownTo($request->user()->account), ModelNotFoundException::class);

        new UnlinkTaskFromRecord(user: $request->user(), task: $task, link: $taskLink)->execute();

        return response()->noContent(204);
    }
}
