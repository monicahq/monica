<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Enums\IntegrationCallResultEnum;
use App\Enums\IntegrationOperationEnum;
use App\Enums\IntegrationProtocolEnum;
use App\Helpers\IntegrationConnection;
use App\Http\Controllers\Controller;
use App\Http\Resources\IntegrationCallResource;
use App\Models\IntegrationCall;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IntegrationCallController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'period' => ['nullable', Rule::in(array_keys(IntegrationCall::PERIODS))],
            'protocol' => ['nullable', Rule::enum(IntegrationProtocolEnum::class)],
            'connection' => ['nullable', 'string', 'regex:/^(api_key|oauth_connection|oauth_client):.+$/'],
            'operation' => ['nullable', Rule::enum(IntegrationOperationEnum::class)],
            'result' => ['nullable', Rule::enum(IntegrationCallResultEnum::class)],
            'operation_name' => ['nullable', 'string', 'max:255'],
        ]);

        $perPage = max(1, min(
            (int) $request->query('per_page', (string) config('monica.api_default_items_per_page')),
            (int) config('monica.api_maximum_items_per_page'),
        ));

        $filters = [];

        foreach (['period', 'protocol', 'connection', 'operation', 'result', 'operation_name'] as $filter) {
            $filters[$filter] = $request->filled($filter) ? $request->string($filter)->toString() : null;
        }

        $calls = $request->user()->account->integrationCalls()
            ->with('vault')
            ->matching($filters)
            ->latest('started_at')
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        $active = IntegrationConnection::activeFor($request->user());

        return response()->json([
            'data' => array_map(fn (IntegrationCall $call): array => new IntegrationCallResource($call, $active)->resolve(), $calls->items()),
            'meta' => [
                'page' => $calls->currentPage(),
                'per_page' => $calls->perPage(),
                'total' => $calls->total(),
            ],
        ]);
    }

    public function show(Request $request, string $integrationCall): JsonResponse
    {
        $call = $request->user()->account->integrationCalls()
            ->with(['vault', 'logs'])
            ->where('uuid', $integrationCall)
            ->firstOrFail();

        return new IntegrationCallResource($call, IntegrationConnection::activeFor($request->user()))->response()->setStatusCode(200);
    }
}
