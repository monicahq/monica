<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api\Possessions;

use App\Http\Controllers\Controller;
use App\Models\Possession;
use App\Models\Vault;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PossessionPhotoPreviewController extends Controller
{
    public function show(Request $request, string $vault, string $possession, string $photo): StreamedResponse
    {
        $record = $this->possession($this->vault($request, $vault), $possession);
        $file = $record->photos()->where('files.uuid', $photo)->firstOrFail();
        $disk = $file->disk();
        $path = $file->variantPath(Possession::PHOTO_PREVIEW_PIXELS) ?? $file->path;

        abort_unless($disk->exists($path), 404);

        return $disk->response($path, name: $file->original_name, headers: [
            'Content-Type' => $file->mime_type,
            'Cache-Control' => 'private, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ], disposition: $file->contentDisposition());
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
