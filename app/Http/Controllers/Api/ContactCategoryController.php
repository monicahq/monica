<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\ChangeContactCategories;
use App\Enums\ApiKeyScopeEnum;
use App\Enums\ContactGroupingEnum;
use App\Http\Controllers\Controller;
use App\Http\Resources\ContactCategoryChangeResource;
use App\Models\Contact;
use App\Models\User;
use App\Models\ValueListItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use Laravel\Sanctum\PersonalAccessToken;

class ContactCategoryController extends Controller
{
    public function index(Request $request, string $vault): JsonResponse
    {
        $vault = $request->user()->account->vaults()->addressedBy($vault)->firstOrFail();

        $validated = $request->validate([
            'filter' => ['nullable', 'string', Rule::in(ContactGroupingEnum::values())],
        ]);

        $held = $vault->categoriesHeldByContacts(
            ContactGroupingEnum::fromValueOrEveryone($validated['filter'] ?? null),
            $this->reachesSensitiveFields($request->user()),
        );

        return response()->json([
            'data' => array_map(fn (array $category): array => [
                'type' => 'contact_category',
                'id' => $category['item']->id,
                'attributes' => [
                    'label' => $category['item']->label,
                    'is_active' => $category['item']->is_active,
                    'contacts_count' => $category['contacts'],
                ],
            ], $held),
        ]);
    }

    public function update(Request $request, string $vault): JsonResponse
    {
        $vault = $request->user()->account->vaults()
            ->addressedBy($vault)
            ->firstOrFail();

        $validated = $request->validate([
            'contacts' => ['required', 'array', 'min:1', 'max:'.ChangeContactCategories::LIMIT],
            'contacts.*.contact' => ['required', 'string', 'max:255'],
            'contacts.*.categories' => ['present', 'array'],
            'contacts.*.categories.*' => ['integer'],
        ]);

        $addresses = array_values(array_unique(array_column($validated['contacts'], 'contact')));
        $uuids = array_values(array_filter($addresses, fn (string $address): bool => Str::isUuid($address)));

        $contacts = Contact::query()->withTrashed()
            ->where('vault_id', $vault->id)
            ->where(fn (Builder $query): Builder => $query->whereIn('slug', $addresses)->when($uuids !== [], fn (Builder $query): Builder => $query->orWhereIn('uuid', $uuids)))
            ->get();

        $contactsBySlug = $contacts->keyBy('slug');
        $contactsByUuid = $contacts->keyBy('uuid');

        $allCategories = ValueListItem::query()
            ->where('account_id', $request->user()->account_id)
            ->whereIn('id', array_merge(...array_column($validated['contacts'], 'categories')))
            ->get()
            ->keyBy('id');

        $assignments = [];

        foreach ($validated['contacts'] as $index => $assignment) {
            $contact = $contactsBySlug->get($assignment['contact']) ?? $contactsByUuid->get($assignment['contact']);

            if ($contact === null) {
                throw ValidationException::withMessages([
                    "contacts.{$index}.contact" => __('That contact does not exist.'),
                ]);
            }

            $categories = $allCategories->only(array_map(intval(...), $assignment['categories']));

            if ($categories->count() !== count(array_unique($assignment['categories']))) {
                throw ValidationException::withMessages([
                    "contacts.{$index}.categories" => __('That category does not exist.'),
                ]);
            }

            $assignments[] = ['contact' => $contact, 'categories' => $categories->values()->all()];
        }

        try {
            $outcome = new ChangeContactCategories(
                user: $request->user(),
                vault: $vault,
                assignments: $assignments,
                reachesSensitiveFields: $this->reachesSensitiveFields($request->user()),
            )->execute();
        } catch (InvalidArgumentException $e) {
            throw ValidationException::withMessages(['contacts' => $e->getMessage()]);
        }

        return response()->json(['data' => new ContactCategoryChangeResource($outcome)]);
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
