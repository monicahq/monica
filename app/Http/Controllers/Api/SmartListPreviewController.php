<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Enums\ApiKeyScopeEnum;
use App\Enums\ContactSortEnum;
use App\Enums\SortDirectionEnum;
use App\Exceptions\FilterTimedOut;
use App\Helpers\FilterDefinition;
use App\Helpers\FilterQuery;
use App\Helpers\FilterScope;
use App\Http\Controllers\Controller;
use App\Http\Resources\ContactResource;
use App\Models\Contact;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

class SmartListPreviewController extends Controller
{
    public function show(Request $request, string $vault): JsonResponse
    {
        $vault = $this->vault($request, $vault);
        $validated = $request->validate([
            'definition' => ['required', 'array'],
            'template_ids' => ['nullable', 'array', 'min:1'],
            'template_ids.*' => ['string', 'uuid'],
        ]);

        $definition = new FilterDefinition(
            tree: $validated['definition'],
            scope: new FilterScope(
                user: $request->user(),
                vault: $vault,
                templateUuids: $validated['template_ids'] ?? null,
                reachesSensitiveFields: $this->reachesSensitiveFields($request->user()),
            ),
        );

        if ($definition->isOnHold() || ! $definition->hasEvaluableCondition()) {
            return response()->json(['count' => $definition->isOnHold() ? null : 0, 'issues' => $definition->issues(), 'data' => [], 'meta' => ['page' => 1, 'per_page' => 0, 'total' => 0]]);
        }

        $perPage = max(1, min(
            (int) $request->query('per_page', (string) config('monica.api_default_items_per_page')),
            (int) config('monica.api_maximum_items_per_page'),
        ));

        try {
            $contacts = FilterQuery::withinTimeLimit(fn () => new FilterQuery(definition: $definition)->contacts()
                ->sortedBy(ContactSortEnum::Name, SortDirectionEnum::Ascending)
                ->with(['vault', 'structureVersion.structure.owner', 'avatar', 'birthday.field'])
                ->paginate($perPage));
        } catch (FilterTimedOut) {
            return response()->json(['message' => __('These conditions took too long to compute. Try fewer, or narrower, conditions.')], 503);
        }

        return response()->json([
            'count' => $contacts->total(),
            'issues' => $definition->issues(),
            'data' => array_map(fn (Contact $contact): array => new ContactResource($contact)->resolve($request), $contacts->items()),
            'meta' => [
                'page' => $contacts->currentPage(),
                'per_page' => $contacts->perPage(),
                'total' => $contacts->total(),
            ],
        ]);
    }

    private function vault(Request $request, string $address): Vault
    {
        return $request->user()->account->vaults()
            ->addressedBy($address)
            ->firstOrFail();
    }

    private function reachesSensitiveFields(User $user): bool
    {
        $token = $user->currentAccessToken();

        if (! $token instanceof PersonalAccessToken) {
            return false;
        }

        return in_array(ApiKeyScopeEnum::SensitiveFields->value, $token->abilities ?? [], true);
    }
}
