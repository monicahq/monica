<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api\Possessions;

use App\Actions\AttachPossessionPhotos;
use App\Actions\DetachPossessionPhoto;
use App\Exceptions\NotEnoughStorageLeft;
use App\Http\Controllers\Controller;
use App\Http\Resources\PossessionPhotoResource;
use App\Models\File;
use App\Models\Possession;
use App\Models\Vault;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class PossessionPhotoController extends Controller
{
    public function index(Request $request, string $vault, string $possession): JsonResponse
    {
        $record = $this->possession($this->vault($request, $vault), $possession);

        return $this->photos($record);
    }

    public function create(Request $request, string $vault, string $possession): JsonResponse
    {
        $record = $this->possession($this->vault($request, $vault), $possession);

        $validated = $request->validate([
            'photos' => ['required', 'array', 'max:'.Possession::MAX_PHOTOS],
            'photos.*' => ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:'.(int) config('monica.max_file_size_in_kilobytes'), 'dimensions:max_width=8192,max_height=8192'],
        ]);

        try {
            new AttachPossessionPhotos(
                user: $request->user(),
                possession: $record,
                uploads: array_values($validated['photos']),
            )->execute();
        } catch (AuthorizationException|NotEnoughStorageLeft|InvalidArgumentException $e) {
            throw ValidationException::withMessages(['photos' => $e->getMessage()]);
        }

        return $this->photos($record)->setStatusCode(201);
    }

    public function destroy(Request $request, string $vault, string $possession, string $photo): Response
    {
        $record = $this->possession($this->vault($request, $vault), $possession);

        new DetachPossessionPhoto(
            user: $request->user(),
            possession: $record,
            file: $record->photos()->where('files.uuid', $photo)->firstOrFail(),
        )->execute();

        return response()->noContent(204);
    }

    private function photos(Possession $possession): JsonResponse
    {
        return response()->json([
            'data' => $possession->photos()->get()->values()->map(fn (File $file, int $index): PossessionPhotoResource => new PossessionPhotoResource($file, $possession, isMain: $index === 0)),
        ]);
    }

    private function vault(Request $request, string $address): Vault
    {
        return $request->user()->account->vaults()
            ->addressedBy($address)
            ->firstOrFail();
    }

    private function possession(Vault $vault, string $uuid): Possession
    {
        return Possession::query()
            ->where('vault_id', $vault->id)
            ->where('uuid', $uuid)
            ->firstOrFail();
    }
}
