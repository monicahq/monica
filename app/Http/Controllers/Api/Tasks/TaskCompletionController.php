<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api\Tasks;

use App\Actions\CompleteTask;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskCompletionController extends Controller
{
    use FindsTasks;

    public function update(Request $request, string $vault, string $task): JsonResponse
    {
        $task = new CompleteTask(user: $request->user(), task: $this->task($request, $vault, $task))->execute();

        return $this->answer($request, $task);
    }
}
