<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Admin;

use App\Actions\CheckTelegramWebhook;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TelegramRegistrationCheckController extends Controller
{
    public function create(Request $request): RedirectResponse
    {
        return redirect()->route('admin.configuration.index')
            ->with('telegram_check', new CheckTelegramWebhook()->execute());
    }
}
