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
use App\Http\Controllers\Controller;
use App\Http\Resources\ContactResource;
use App\Models\Contact;
use App\Models\SmartList;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;
use Laravel\Sanctum\PersonalAccessToken;

class SmartListContactController extends Controller
{
    public function index(Request $request, string $vault, string $smartList): JsonResponse
    {
        $smartList = $this->smartList($this->vault($request, $vault), $smartList);
        $validated = $request->validate([
            'query' => ['nullable', 'string', 'max:255'],
            'sort' => ['nullable', 'string', Rule::in(ContactSortEnum::values())],
            'direction' => ['nullable', 'string', Rule::enum(SortDirectionEnum::class)],
        ]);
        $definition = $smartList->definitionFor($request->user(), $this->reachesSensitiveFields($request->user()));

        $refusal = $this->refusal($request->user(), $smartList, $definition);

        if ($refusal !== null) {
            return $refusal;
        }

        $perPage = max(1, min(
            (int) $request->query('per_page', (string) config('monica.api_default_items_per_page')),
            (int) config('monica.api_maximum_items_per_page'),
        ));

        try {
            $contacts = FilterQuery::withinTimeLimit(fn (): LengthAwarePaginator => new FilterQuery(definition: $definition)->contacts()
                ->matchingSearch($validated['query'] ?? '')
                ->sortedBy(
                    ContactSortEnum::tryFrom((string) ($validated['sort'] ?? '')) ?? $smartList->sort ?? ContactSortEnum::Name,
                    SortDirectionEnum::tryFrom((string) ($validated['direction'] ?? '')) ?? $smartList->direction ?? SortDirectionEnum::Ascending,
                )
                ->with(['vault', 'structureVersion.structure.owner', 'avatar', 'birthday.field'])
                ->paginate($perPage));
        } catch (FilterTimedOut) {
            return response()->json(['message' => __('These conditions took too long to compute. Try fewer, or narrower, conditions.')], 503);
        }

        return response()->json([
            'data' => array_map(fn (Contact $contact): array => new ContactResource($contact)->resolve($request), $contacts->items()),
            'meta' => [
                'page' => $contacts->currentPage(),
                'per_page' => $contacts->perPage(),
                'total' => $contacts->total(),
            ],
        ]);
    }

    private function refusal(User $user, SmartList $smartList, FilterDefinition $definition): ?JsonResponse
    {
        if (! $definition->isOnHold()) {
            return null;
        }

        if (! $smartList->definitionFor($user)->isOnHold()) {
            return response()->json(['message' => __('This list reads a sensitive field, so it needs an API key with the sensitive fields scope.')], 403);
        }

        return response()->json(['message' => __('This list is on hold until its conditions are corrected.'), 'issues' => $definition->issues()], 409);
    }

    private function vault(Request $request, string $address): Vault
    {
        return $request->user()->account->vaults()
            ->addressedBy($address)
            ->firstOrFail();
    }

    private function smartList(Vault $vault, string $uuid): SmartList
    {
        return SmartList::query()
            ->where('vault_id', $vault->id)
            ->where('uuid', $uuid)
            ->with('vault')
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
