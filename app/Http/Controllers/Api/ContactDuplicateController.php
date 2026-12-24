<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ContactDuplicateCandidateResource;
use App\Models\ContactDuplicateCandidate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContactDuplicateController extends Controller
{
    public function index(Request $request, string $vault): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();

        $perPage = max(1, min(
            (int) $request->query('per_page', (string) config('monica.api_default_items_per_page')),
            (int) config('monica.api_maximum_items_per_page'),
        ));

        $candidates = ContactDuplicateCandidate::query()
            ->standing()
            ->whereBothContactsExist()
            ->where('vault_id', $vault->id)
            ->with(['contact', 'otherContact'])
            ->orderByDesc('score')
            ->orderBy('id')
            ->paginate($perPage);

        $hiddenFieldKeys = ContactDuplicateCandidateResource::fieldKeysHiddenFrom($request->user());

        return response()->json([
            'data' => array_map(
                fn (ContactDuplicateCandidate $candidate): array => new ContactDuplicateCandidateResource($candidate, $hiddenFieldKeys)->resolve($request),
                $candidates->items(),
            ),
            'meta' => [
                'page' => $candidates->currentPage(),
                'per_page' => $candidates->perPage(),
                'total' => $candidates->total(),
            ],
        ]);
    }
}
