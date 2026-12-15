<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Enums\KeepInTouchLaneEnum;
use App\Helpers\KeepInTouchBoard;
use App\Http\Controllers\Controller;
use App\Http\Resources\ContactRhythmResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KeepInTouchLaneController extends Controller
{
    public function show(Request $request, string $vault, string $lane): JsonResponse
    {
        $vault = $request->user()->account->vaults()
            ->addressedBy($vault)
            ->firstOrFail();

        $keepInTouchLane = KeepInTouchLaneEnum::tryFrom($lane);

        abort_if($keepInTouchLane === null, 404);

        $request->validate([
            'query' => ['nullable', 'string', 'max:255'],
        ]);

        $perPage = max(1, min(
            (int) $request->query('per_page', (string) config('monica.api_default_items_per_page')),
            (int) config('monica.api_maximum_items_per_page'),
        ));

        $board = new KeepInTouchBoard(user: $request->user(), vault: $vault, query: $request->string('query')->trim()->toString());
        $page = $board->page($keepInTouchLane, max(1, $request->integer('page', 1)), $perPage);

        $counts = [];
        foreach (KeepInTouchLaneEnum::cases() as $case) {
            $counts[$case->value] = $board->count($case);
        }

        return response()->json([
            'data' => ContactRhythmResource::collection($page->getCollection())->resolve(),
            'meta' => [
                'lane' => $keepInTouchLane->value,
                'page' => $page->currentPage(),
                'per_page' => $page->perPage(),
                'total' => $page->total(),
                'counts' => $counts,
            ],
        ]);
    }
}
