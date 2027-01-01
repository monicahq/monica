<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api\Tasks;

use App\Enums\TaskLinkKindEnum;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskLinkKindController extends Controller
{
    use FindsTasks;

    public function index(Request $request, string $vault): JsonResponse
    {
        $this->vault($request, $vault);

        return response()->json([
            'data' => array_map(fn (TaskLinkKindEnum $kind): array => [
                'type' => $kind->value,
                'label' => __($kind->label()),
            ], TaskLinkKindEnum::availableFor($request->user()->account)),
        ]);
    }
}
