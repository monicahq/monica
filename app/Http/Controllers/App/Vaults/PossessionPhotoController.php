<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Actions\AttachPossessionPhotos;
use App\Actions\DetachPossessionPhoto;
use App\Exceptions\NotEnoughStorageLeft;
use App\Http\Controllers\Controller;
use App\Models\File;
use App\Models\Possession;
use App\Models\Vault;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class PossessionPhotoController extends Controller
{
    public function create(Request $request, Vault $vault, Possession $possession): RedirectResponse
    {
        $validated = $request->validate([
            'photos' => ['required', 'array', 'max:'.Possession::MAX_PHOTOS],
            'photos.*' => ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:'.(int) config('monica.max_file_size_in_kilobytes'), 'dimensions:max_width=8192,max_height=8192'],
        ]);

        try {
            new AttachPossessionPhotos(
                user: $request->user(),
                possession: $possession,
                uploads: array_values($validated['photos']),
            )->execute();
        } catch (AuthorizationException|NotEnoughStorageLeft|InvalidArgumentException $e) {
            throw ValidationException::withMessages(['photos' => $e->getMessage()]);
        }

        return redirect()
            ->route('possessions.show', [$vault, $possession])
            ->with('status', trans_choice(':count photo is added.|:count photos are added.', count($validated['photos'])));
    }

    public function destroy(Request $request, Vault $vault, Possession $possession, File $file): RedirectResponse
    {
        new DetachPossessionPhoto(
            user: $request->user(),
            possession: $possession,
            file: $file,
        )->execute();

        return redirect()
            ->route('possessions.show', [$vault, $possession])
            ->with('status', __('The photo is removed.'));
    }
}
