<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Helpers\ReminderDates;
use App\Helpers\VaultReminderDates;
use App\Http\Controllers\Controller;
use App\Http\Resources\VaultReminderDateResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VaultReminderOccurrenceController extends Controller
{
    public function index(Request $request, string $vault): JsonResponse
    {
        $vault = $request->user()->vaults()
            ->addressedBy($vault)
            ->firstOrFail();

        $validated = $request->validate([
            'category' => ['nullable', 'string', Rule::in(ReminderDates::categories())],
            'kind' => ['nullable', 'string', Rule::in(VaultReminderDates::kinds())],
            'days' => ['nullable', 'integer', 'min:1', 'max:'.VaultReminderDates::MAXIMUM_DAYS],
        ]);

        $perPage = max(1, min(
            (int) $request->query('per_page', (string) config('monica.api_default_items_per_page')),
            (int) config('monica.api_maximum_items_per_page'),
        ));

        $paginated = VaultReminderDates::page(
            user: $request->user(),
            vault: $vault,
            category: $validated['category'] ?? null,
            kind: $validated['kind'] ?? VaultReminderDates::ALL,
            days: (int) ($validated['days'] ?? VaultReminderDates::DEFAULT_DAYS),
            reachesSensitiveFields: $request->user()->reachesSensitiveFields(),
            perPage: $perPage,
            page: max(1, (int) $request->query('page', '1')),
        );

        return response()->json([
            'data' => VaultReminderDateResource::collection($paginated->items())->resolve(),
            'meta' => [
                'page' => $paginated->currentPage(),
                'per_page' => $paginated->perPage(),
                'total' => $paginated->total(),
            ],
        ]);
    }
}
