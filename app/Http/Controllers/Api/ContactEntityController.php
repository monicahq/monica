<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Enums\ApiKeyScopeEnum;
use App\Http\Controllers\Controller;
use App\Http\Resources\EntityResource;
use App\Models\Contact;
use App\Models\Entity;
use App\Models\FieldValue;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Laravel\Sanctum\PersonalAccessToken;

class ContactEntityController extends Controller
{
    public function index(Request $request, string $vault, string $contact): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();

        $contact = $this->contact($vault, $contact);

        $validated = $request->validate([
            'entity_types' => ['array'],
            'entity_types.*' => ['string', 'uuid', Rule::exists('entity_types', 'uuid')
                ->where('account_id', $vault->account_id)
                ->whereNull('deleted_at')],
        ]);

        $entityTypes = $validated['entity_types'] ?? [];

        $perPage = max(1, min(
            (int) $request->query('per_page', (string) config('monica.api_default_items_per_page')),
            (int) config('monica.api_maximum_items_per_page'),
        ));

        $entities = Entity::query()
            ->naming($contact)
            ->when($entityTypes !== [], fn (Builder $query): Builder => $query->whereHas(
                'entityType',
                fn (Builder $query): Builder => $query->whereIn('uuid', $entityTypes),
            ))
            ->with([
                'vault',
                'entityType',
                'structureVersion.structure.owner',
                'avatar',
                'fieldValues.field.parent',
                'fieldValues.valueListItem',
                'fieldValues.file.vault',
                'fieldValues.relatedContact',
                'fieldValues.relatedEntity',
            ])
            ->orderBy('sort_name')
            ->paginate($perPage);

        FieldValue::loadChosenItems($entities->getCollection()->flatMap(fn (Entity $entity): Collection => $entity->fieldValues));

        $withSensitive = $this->reachesSensitiveFields($request->user());

        return response()->json([
            'data' => array_map(function (Entity $entity) use ($withSensitive, $request): array {
                $resource = new EntityResource($entity);
                $resource->withSensitive = $withSensitive;

                return $resource->resolve($request);
            }, $entities->items()),
            'meta' => [
                'page' => $entities->currentPage(),
                'per_page' => $entities->perPage(),
                'total' => $entities->total(),
            ],
        ]);
    }

    private function reachesSensitiveFields(User $user): bool
    {
        $token = $user->currentAccessToken();

        if (! $token instanceof PersonalAccessToken) {
            return false;
        }

        return in_array(ApiKeyScopeEnum::SensitiveFields->value, $token->abilities ?? [], true);
    }

    private function contact(Vault $vault, string $address): Contact
    {
        return Contact::query()
            ->where('vault_id', $vault->id)
            ->addressedBy($address)
            ->firstOrFail();
    }
}
