<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\CreateVault;
use App\Actions\DestroyVault;
use App\Actions\SetDefaultVault;
use App\Actions\SetVaultDefaultTemplate;
use App\Actions\UpdateVault;
use App\Actions\UpdateVaultSectionVisibility;
use App\Enums\VaultColourEnum;
use App\Exceptions\VaultHasNoContactDefault;
use App\Http\Controllers\Controller;
use App\Http\Resources\VaultResource;
use App\Models\StructureVersion;
use App\Models\Vault;
use App\Rules\PublishedContactStructureVersion;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class VaultController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = max(1, min(
            (int) $request->query('per_page', (string) config('monica.api_default_items_per_page')),
            (int) config('monica.api_maximum_items_per_page'),
        ));

        $validated = $request->validate([
            'sort' => ['nullable', 'string', Rule::in(['recent'])],
        ]);

        $vaults = $request->user()->account->vaults()
            ->withCardValues($request->user())
            ->when(
                ($validated['sort'] ?? null) === 'recent',
                fn (Builder $query): Builder => $query->orderedByRecentVisit(),
                fn (Builder $query): Builder => $query->orderBy('position'),
            )
            ->orderBy('id')
            ->paginate($perPage);

        return response()->json([
            'data' => VaultResource::collection($vaults->items())->resolve(),
            'meta' => [
                'page' => $vaults->currentPage(),
                'per_page' => $vaults->perPage(),
                'total' => $vaults->total(),
            ],
        ]);
    }

    public function show(Request $request, string $vault): JsonResponse
    {
        return new VaultResource($this->find($request, $vault))->response()->setStatusCode(200);
    }

    public function create(Request $request): JsonResponse
    {
        $validated = $request->validate(array_merge([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:65535'],
            'colour' => ['nullable', 'string', Rule::in(VaultColourEnum::values())],
        ], $this->decisionRules($request)));

        try {
            $vault = new CreateVault(
                user: $request->user(),
                name: $validated['name'],
                description: $validated['description'] ?? null,
                colour: $validated['colour'] ?? null,
                structureVersion: $request->filled('structure_version_id')
                    ? StructureVersion::query()->findOrFail($request->integer('structure_version_id'))
                    : null,
            )->execute();
        } catch (AuthorizationException $e) {
            throw ValidationException::withMessages(['name' => $e->getMessage()]);
        } catch (VaultHasNoContactDefault) {
            throw ValidationException::withMessages(['name' => __('This account has no template for contacts to start from, so the vault cannot be created.')]);
        }

        if ($request->boolean('is_default')) {
            new SetDefaultVault(user: $request->user(), vault: $vault)->execute();
        }

        return new VaultResource($this->find($request, $vault->uuid))->response()->setStatusCode(201);
    }

    public function update(Request $request, string $vault): JsonResponse
    {
        $vault = $this->find($request, $vault);

        $validated = $request->validate(array_merge([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string', 'max:65535'],
            'colour' => ['sometimes', 'required', 'string', Rule::in(VaultColourEnum::values())],
            'shows_people' => ['sometimes', 'boolean'],
            'shows_things' => ['sometimes', 'boolean'],
            'shows_knowledge' => ['sometimes', 'boolean'],
        ], $this->decisionRules($request)));

        new UpdateVault(
            user: $request->user(),
            vault: $vault,
            name: $validated['name'] ?? $vault->name,
            description: array_key_exists('description', $validated) ? $validated['description'] : $vault->description,
            colour: $validated['colour'] ?? $vault->colour,
        )->execute();

        if ($request->hasAny(['shows_people', 'shows_things', 'shows_knowledge'])) {
            new UpdateVaultSectionVisibility(
                user: $request->user(),
                vault: $vault,
                showsPeople: $request->boolean('shows_people', $vault->shows_people),
                showsThings: $request->boolean('shows_things', $vault->shows_things),
                showsKnowledge: $request->boolean('shows_knowledge', $vault->shows_knowledge),
            )->execute();
        }

        $this->settleTheTwoDecisions($request, $vault);

        return new VaultResource($this->find($request, $vault->uuid))->response()->setStatusCode(200);
    }

    public function destroy(Request $request, string $vault): Response
    {
        try {
            new DestroyVault(
                user: $request->user(),
                vault: $this->find($request, $vault),
            )->execute();
        } catch (AuthorizationException $e) {
            throw ValidationException::withMessages(['vault' => $e->getMessage()]);
        }

        return response()->noContent(204);
    }

    /** @return array<string, array<int, mixed>> */
    private function decisionRules(Request $request): array
    {
        return [
            'is_default' => ['nullable', 'boolean'],
            'structure_version_id' => [
                'nullable',
                'integer',
                new PublishedContactStructureVersion($request->user()->account_id),
            ],
        ];
    }

    private function settleTheTwoDecisions(Request $request, Vault $vault): void
    {
        if ($request->filled('structure_version_id')) {
            new SetVaultDefaultTemplate(
                user: $request->user(),
                vault: $vault,
                structureVersion: StructureVersion::query()->findOrFail($request->integer('structure_version_id')),
            )->execute();
        }

        if ($request->boolean('is_default')) {
            new SetDefaultVault(user: $request->user(), vault: $vault)->execute();
        }
    }

    private function find(Request $request, string $address): Vault
    {
        return $request->user()->account->vaults()
            ->addressedBy($address)
            ->withCardValues($request->user())
            ->firstOrFail();
    }
}
