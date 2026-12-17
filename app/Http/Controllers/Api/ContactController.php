<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\CreateContact;
use App\Actions\DestroyContact;
use App\Enums\ApiKeyScopeEnum;
use App\Enums\ContactGroupingEnum;
use App\Enums\ContactSortEnum;
use App\Enums\NameOrderEnum;
use App\Enums\SortDirectionEnum;
use App\Enums\ValueListEnum;
use App\Exceptions\VaultHasNoContactDefault;
use App\Helpers\ContactListCatalogue;
use App\Helpers\ContactListCells;
use App\Helpers\FlagState;
use App\Http\Controllers\Controller;
use App\Http\Resources\ContactResource;
use App\Jobs\RecordContactVisit;
use App\Models\Contact;
use App\Models\ContactListColumn;
use App\Models\Group;
use App\Models\StructureVersion;
use App\Models\User;
use App\Models\ValueList;
use App\Models\Vault;
use App\Rules\PublishedContactStructureVersion;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class ContactController extends Controller
{
    public function index(Request $request, string $vault): JsonResponse
    {
        $vault = $this->vault($request, $vault);

        $validated = $request->validate([
            'filter' => ['nullable', 'string', Rule::in(ContactGroupingEnum::values())],
            'query' => ['nullable', 'string', 'max:255'],
            'deceased' => ['nullable', 'string', Rule::in([Contact::LIVING, Contact::DECEASED])],
            ...FlagState::isOn('groups', $vault->account) ? [
                'groups' => ['array'],
                'groups.*' => ['string', 'uuid', Rule::exists('groups', 'uuid')->where('vault_id', $vault->id)->whereNull('deleted_at')],
            ] : [],
            'sort' => ['nullable', 'string', Rule::in(ContactSortEnum::values())],
            'direction' => ['nullable', 'string', Rule::enum(SortDirectionEnum::class)],
            'categories' => ['array'],
            'categories.*' => ['integer', Rule::exists('value_list_items', 'id')
                ->where('account_id', $vault->account_id)
                ->where('value_list_id', ValueList::query()
                    ->where('account_id', $vault->account_id)
                    ->where('key', ValueListEnum::ContactCategories->value)
                    ->value('id'))],
        ]);

        $categoryIds = array_map(intval(...), $validated['categories'] ?? []);
        $groupIds = ($validated['groups'] ?? []) === [] ? [] : Group::query()
            ->where('vault_id', $vault->id)
            ->whereIn('uuid', $validated['groups'])
            ->pluck('id')
            ->all();

        $perPage = max(1, min(
            (int) $request->query('per_page', (string) config('monica.api_default_items_per_page')),
            (int) config('monica.api_maximum_items_per_page'),
        ));

        $contacts = Contact::query()
            ->where('vault_id', $vault->id)
            ->inGrouping(ContactGroupingEnum::fromValueOrEveryone($validated['filter'] ?? null))
            ->matchingSearch($validated['query'] ?? '')
            ->inLifeState($validated['deceased'] ?? null)
            ->when($categoryIds !== [], fn (Builder $query): Builder => $query->holdingAnyCategory($categoryIds, $this->reachesSensitiveFields($request->user())))
            ->when($groupIds !== [], fn (Builder $query): Builder => $query->inAnyGroup($groupIds))
            ->sortedBy(
                ContactSortEnum::fromValueOrName($validated['sort'] ?? null),
                SortDirectionEnum::fromValueOrAscending($validated['direction'] ?? null),
            )
            ->with(['vault', 'structureVersion.structure.owner', 'avatar', 'nameRepresentations', 'birthday.field', 'lastSeenLifeEvent:id,uuid'])
            ->paginate($perPage);

        $categories = Contact::heldCategoriesOf($contacts->getCollection(), $this->reachesSensitiveFields($request->user()));

        $columns = new ContactListCatalogue($vault->account)->shownColumnsOf($vault);
        $cells = new ContactListCells(
            user: $request->user(),
            vault: $vault,
            columns: $columns,
            contacts: $contacts->items(),
        );

        return response()->json([
            'data' => array_map(fn (Contact $contact): array => [
                ...new ContactResource($contact, categories: $categories[$contact->id])->resolve(),
                'columns' => array_map(fn (ContactListColumn $column, array $values): array => [
                    'source' => $column->source->value,
                    'section' => $column->section?->uuid,
                    'field_key' => $column->field_key,
                    'values' => $values,
                ], $columns, $cells->for($contact)),
            ], $contacts->items()),
            'meta' => [
                'page' => $contacts->currentPage(),
                'per_page' => $contacts->perPage(),
                'total' => $contacts->total(),
            ],
        ]);
    }

    public function show(Request $request, string $vault, string $contact): JsonResponse
    {
        $vault = $this->vault($request, $vault);
        $contact = $this->contact($vault, $contact);

        RecordContactVisit::dispatch(contact: $contact)->onQueue('low');

        return new ContactResource($contact)->response()->setStatusCode(200);
    }

    public function create(Request $request, string $vault): JsonResponse
    {
        $vault = $this->vault($request, $vault);

        $validated = $request->validate([
            'prefix' => ['nullable', 'string', 'max:50'],
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'suffix' => ['nullable', 'string', 'max:50'],
            'maiden_name' => ['nullable', 'string', 'max:255'],
            'nickname' => ['nullable', 'string', 'max:255'],
            'name_order' => ['nullable', Rule::enum(NameOrderEnum::class)],
            'is_partial' => ['nullable', 'boolean'],
            'is_favourite' => ['nullable', 'boolean'],
            'structure_version_id' => [
                'nullable',
                'integer',
                new PublishedContactStructureVersion($request->user()->account_id),
            ],
        ]);

        try {
            $contact = new CreateContact(
                user: $request->user(),
                vault: $vault,
                structureVersion: $request->filled('structure_version_id')
                    ? StructureVersion::query()->find($request->integer('structure_version_id'))
                    : null,
                prefix: $validated['prefix'] ?? null,
                firstName: $validated['first_name'],
                middleName: $validated['middle_name'] ?? null,
                lastName: $validated['last_name'] ?? null,
                suffix: $validated['suffix'] ?? null,
                maidenName: $validated['maiden_name'] ?? null,
                nickname: $validated['nickname'] ?? null,
                nameOrder: isset($validated['name_order']) ? NameOrderEnum::from($validated['name_order']) : null,
                isPartial: $request->boolean('is_partial'),
                isFavourite: $request->boolean('is_favourite'),
            )->execute();
        } catch (AuthorizationException $e) {
            throw ValidationException::withMessages(['first_name' => $e->getMessage()]);
        } catch (VaultHasNoContactDefault) {
            throw ValidationException::withMessages(['structure_version_id' => __('This vault has no template for new contacts to start from. Choose one in the vault settings.')]);
        }

        return new ContactResource($this->contact($vault, $contact->uuid))->response()->setStatusCode(201);
    }

    public function destroy(Request $request, string $vault, string $contact): Response
    {
        $vault = $this->vault($request, $vault);

        try {
            new DestroyContact(
                user: $request->user(),
                contact: $this->contact($vault, $contact),
            )->execute();
        } catch (AuthorizationException $e) {
            throw ValidationException::withMessages(['contact' => $e->getMessage()]);
        }

        return response()->noContent(204);
    }

    private function vault(Request $request, string $address): Vault
    {
        return $request->user()->account->vaults()
            ->addressedBy($address)
            ->firstOrFail();
    }

    private function contact(Vault $vault, string $address): Contact
    {
        return Contact::query()
            ->where('vault_id', $vault->id)
            ->addressedBy($address)
            ->with(['vault', 'structureVersion.structure.owner', 'avatar', 'birthday.field', 'lastSeenLifeEvent:id,uuid'])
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
