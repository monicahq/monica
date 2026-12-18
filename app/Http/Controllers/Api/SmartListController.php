<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\CreateSmartList;
use App\Actions\DestroySmartList;
use App\Actions\UpdateSmartList;
use App\Enums\VaultColourEnum;
use App\Exceptions\SmartListDefinitionIsNotSavable;
use App\Http\Controllers\Controller;
use App\Http\Resources\SmartListResource;
use App\Models\SmartList;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class SmartListController extends Controller
{
    use AddressesASmartList;

    public function index(Request $request, string $vault): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();
        $reaches = $this->reachesSensitiveFields($request->user());

        return response()->json([
            'data' => $vault->smartLists()->with('vault')->get()
                ->map(function (SmartList $smartList) use ($request, $reaches): ?array {
                    $definition = $smartList->definitionFor($request->user(), $reaches);

                    return $definition->accessDenied ? null : new SmartListResource($smartList, $definition)->resolve($request);
                })
                ->filter()
                ->values()
                ->all(),
        ]);
    }

    public function show(Request $request, string $vault, string $smartList): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();

        $smartList = $this->smartList($vault, $smartList);
        $definition = $smartList->definitionFor($request->user(), $this->reachesSensitiveFields($request->user()));

        if ($refusal = $this->sensitiveRefusal($definition)) {
            return $refusal;
        }

        return new SmartListResource($smartList, $definition)->response();
    }

    public function create(Request $request, string $vault): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();
        $validated = $request->validate($this->rules(isCreating: true));
        $reaches = $this->reachesSensitiveFields($request->user());
        $templateIds = $validated['template_ids'] ?? null;

        try {
            $smartList = new CreateSmartList(
                user: $request->user(),
                vault: $vault,
                name: $validated['name'],
                description: $validated['description'] ?? null,
                icon: $validated['icon'] ?? null,
                colour: isset($validated['colour']) ? VaultColourEnum::from($validated['colour']) : VaultColourEnum::Blue,
                templateIds: $templateIds,
                definition: $validated['definition'],
                reachesSensitiveFields: $reaches,
            )->execute();
        } catch (SmartListDefinitionIsNotSavable $exception) {
            return $this->refusal($exception);
        }

        return new SmartListResource($smartList, $smartList->definitionFor($request->user(), $reaches))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, string $vault, string $smartList): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();
        $smartList = $this->smartList($vault, $smartList);
        $existing = $smartList->definitionFor($request->user(), $this->reachesSensitiveFields($request->user()));

        if ($refusal = $this->sensitiveRefusal($existing)) {
            return $refusal;
        }

        $validated = $request->validate($this->rules(isCreating: false));
        $reaches = $this->reachesSensitiveFields($request->user());
        $templateIds = array_key_exists('template_ids', $validated) ? $validated['template_ids'] : $smartList->template_ids;
        $definition = $validated['definition'] ?? $smartList->definition;

        try {
            $smartList = new UpdateSmartList(
                user: $request->user(),
                smartList: $smartList,
                name: $validated['name'] ?? $smartList->name,
                description: array_key_exists('description', $validated) ? $validated['description'] : $smartList->description,
                icon: array_key_exists('icon', $validated) ? $validated['icon'] : $smartList->icon,
                colour: isset($validated['colour']) ? VaultColourEnum::from($validated['colour']) : $smartList->colour,
                templateIds: $templateIds,
                definition: $definition,
                reachesSensitiveFields: $reaches,
            )->execute();
        } catch (SmartListDefinitionIsNotSavable $exception) {
            return $this->refusal($exception);
        }

        return new SmartListResource($smartList, $smartList->definitionFor($request->user(), $reaches))->response();
    }

    public function destroy(Request $request, string $vault, string $smartList): Response|JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();

        $smartList = $this->smartList($vault, $smartList);
        $definition = $smartList->definitionFor($request->user(), $this->reachesSensitiveFields($request->user()));

        if ($refusal = $this->sensitiveRefusal($definition)) {
            return $refusal;
        }

        new DestroySmartList(
            user: $request->user(),
            smartList: $smartList,
        )->execute();

        return response()->noContent(204);
    }

    private function refusal(SmartListDefinitionIsNotSavable $exception): JsonResponse
    {
        return response()->json([
            'message' => $exception->issues[0]['reason'],
            'errors' => ['definition' => $exception->issues],
        ], 422);
    }

    /** @return array<string, array<int, mixed>> */
    private function rules(bool $isCreating): array
    {
        return [
            'name' => [$isCreating ? 'required' : 'sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'icon' => ['nullable', 'string', Rule::in(SmartList::ICONS)],
            'colour' => ['sometimes', 'string', Rule::enum(VaultColourEnum::class)],
            'template_ids' => ['nullable', 'array', 'min:1'],
            'template_ids.*' => ['string', 'uuid'],
            'definition' => [$isCreating ? 'required' : 'sometimes', 'array'],
        ];
    }
}
