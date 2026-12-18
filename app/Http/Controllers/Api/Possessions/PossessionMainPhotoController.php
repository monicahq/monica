<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api\Possessions;

use App\Actions\SetMainPossessionPhoto;
use App\Http\Controllers\Controller;
use App\Http\Resources\PossessionPhotoResource;
use App\Models\File;
use App\Models\Possession;
use App\Models\Vault;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PossessionMainPhotoController extends Controller
{
    public function update(Request $request, string $vault, string $possession, string $photo): JsonResponse
    {
        $record = $this->possession($this->vault($request, $vault), $possession);

        new SetMainPossessionPhoto(
            user: $request->user(),
            possession: $record,
            file: $record->photos()->where('files.uuid', $photo)->firstOrFail(),
        )->execute();

        return response()->json([
            'data' => $record->photos()->get()->values()->map(fn (File $file, int $index): PossessionPhotoResource => new PossessionPhotoResource($file, $record, isMain: $index === 0)),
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
