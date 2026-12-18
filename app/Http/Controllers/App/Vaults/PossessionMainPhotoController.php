<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Actions\SetMainPossessionPhoto;
use App\Http\Controllers\Controller;
use App\Models\File;
use App\Models\Possession;
use App\Models\Vault;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PossessionMainPhotoController extends Controller
{
    public function update(Request $request, Vault $vault, Possession $possession, File $file): RedirectResponse
    {
        new SetMainPossessionPhoto(
            user: $request->user(),
            possession: $possession,
            file: $file,
        )->execute();

        return redirect()
            ->route('possessions.show', [$vault, $possession])
            ->with('status', __('It is the main photo now.'));
    }
}
