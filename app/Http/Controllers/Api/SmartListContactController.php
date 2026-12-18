<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Enums\ContactSortEnum;
use App\Enums\SortDirectionEnum;
use App\Exceptions\FilterTimedOut;
use App\Helpers\FilterQuery;
use App\Http\Controllers\Controller;
use App\Http\Resources\ContactResource;
use App\Models\Contact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;

class SmartListContactController extends Controller
{
    use AddressesASmartList;

    public function index(Request $request, string $vault, string $smartList): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();

        $smartList = $this->smartList($vault, $smartList);
        $validated = $request->validate([
            'query' => ['nullable', 'string', 'max:255'],
            'sort' => ['nullable', 'string', Rule::in(ContactSortEnum::values())],
            'direction' => ['nullable', 'string', Rule::enum(SortDirectionEnum::class)],
        ]);
        $definition = $smartList->definitionFor($request->user(), $this->reachesSensitiveFields($request->user()));

        $refusal = $this->onHoldRefusal($definition);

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
                ->with(['vault', 'structureVersion.structure.owner', 'avatar', 'nameRepresentations', 'birthday.field', 'lastSeenLifeEvent:id,uuid'])
                ->paginate($perPage));
        } catch (FilterTimedOut) {
            return response()->json(['message' => __('These conditions took too long to compute. Try fewer, or narrower, conditions.')], 503);
        }

        $categories = Contact::heldCategoriesOf($contacts->getCollection(), $this->reachesSensitiveFields($request->user()));

        return response()->json([
            'data' => array_map(fn (Contact $contact): array => new ContactResource($contact, categories: $categories[$contact->id])->resolve($request), $contacts->items()),
            'meta' => [
                'page' => $contacts->currentPage(),
                'per_page' => $contacts->perPage(),
                'total' => $contacts->total(),
            ],
        ]);
    }
}
