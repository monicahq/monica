<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Settings\Account\Transfer;

use App\Actions\DownloadAccountExport;
use App\Http\Controllers\Controller;
use App\Models\AccountExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AccountExportDownloadController extends Controller
{
    public function show(Request $request, AccountExport $accountExport): StreamedResponse
    {
        new DownloadAccountExport(
            user: $request->user(),
            export: $accountExport,
        )->execute();

        return Storage::disk($accountExport->disk)->download($accountExport->path, basename($accountExport->path), [
            'Content-Type' => 'application/json',
        ]);
    }
}
