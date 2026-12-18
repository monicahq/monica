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
use App\Helpers\FilterDefinition;
use App\Helpers\FilterQuery;
use App\Helpers\FilterScope;
use App\Http\Controllers\Controller;
use App\Http\Resources\ContactResource;
use App\Models\Contact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SmartListPreviewController extends Controller
{
    use AddressesASmartList;

    public function show(Request $request, string $vault): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();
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
                ->with(['vault', 'structureVersion.structure.owner', 'avatar', 'nameRepresentations', 'birthday.field', 'lastSeenLifeEvent:id,uuid'])
                ->paginate($perPage));
        } catch (FilterTimedOut) {
            return response()->json(['message' => __('These conditions took too long to compute. Try fewer, or narrower, conditions.')], 503);
        }

        $categories = Contact::heldCategoriesOf($contacts->getCollection(), $this->reachesSensitiveFields($request->user()));

        return response()->json([
            'count' => $contacts->total(),
            'issues' => $definition->issues(),
            'data' => array_map(fn (Contact $contact): array => new ContactResource($contact, categories: $categories[$contact->id])->resolve($request), $contacts->items()),
            'meta' => [
                'page' => $contacts->currentPage(),
                'per_page' => $contacts->perPage(),
                'total' => $contacts->total(),
            ],
        ]);
    }
}
