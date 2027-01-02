<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api\Tasks;

use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Models\Vault;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

trait FindsTasks
{
    private function vault(Request $request, string $address): Vault
    {
        return $request->user()->vaults()->addressedBy($address)->firstOrFail();
    }

    private function task(Request $request, string $vault, string $uuid): Task
    {
        return Task::query()
            ->where('vault_id', $this->vault($request, $vault)->id)
            ->readableBy($request->user())
            ->where('uuid', $uuid)
            ->firstOrFail();
    }

    private function answer(Request $request, Task $task, int $status = 200): JsonResponse
    {
        $task = Task::query()->withDetails($request->user())->findOrFail($task->id);

        return new TaskResource($task)->response($request)->setStatusCode($status);
    }

    private function perPage(Request $request): int
    {
        return max(1, min(
            (int) $request->query('per_page', (string) config('monica.api_default_items_per_page')),
            (int) config('monica.api_maximum_items_per_page'),
        ));
    }
}
