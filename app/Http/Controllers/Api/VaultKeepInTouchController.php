<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Enums\KeepInTouchViewEnum;
use App\Helpers\KeepInTouchList;
use App\Helpers\KeepInTouchSchedule;
use App\Http\Controllers\Controller;
use App\Http\Resources\ContactRhythmResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VaultKeepInTouchController extends Controller
{
    public function index(Request $request, string $vault): JsonResponse
    {
        $vault = $request->user()->account->vaults()
            ->addressedBy($vault)
            ->firstOrFail();

        $validated = $request->validate([
            'view' => ['nullable', Rule::enum(KeepInTouchViewEnum::class)],
        ]);

        $perPage = max(1, min(
            (int) $request->query('per_page', (string) config('monica.api_default_items_per_page')),
            (int) config('monica.api_maximum_items_per_page'),
        ));

        $view = KeepInTouchViewEnum::tryFrom($validated['view'] ?? '') ?? KeepInTouchViewEnum::NeedsAttention;
        $page = KeepInTouchList::page(
            KeepInTouchList::view(new KeepInTouchList($request->user())->schedules($vault), $view),
            $perPage,
            $request->integer('page', 1),
        );

        $contacts = $page->getCollection()->map(fn (KeepInTouchSchedule $schedule) => $schedule->rhythm()->contact->setRelation('rhythm', $schedule->rhythm()));

        return response()->json([
            'data' => ContactRhythmResource::collection($contacts)->resolve(),
            'meta' => [
                'view' => $view->value,
                'page' => $page->currentPage(),
                'per_page' => $page->perPage(),
                'total' => $page->total(),
            ],
        ]);
    }
}
