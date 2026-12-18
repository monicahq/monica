<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Settings\Account\Security;

use App\Enums\IntegrationProtocolEnum;
use App\Helpers\FlagState;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class McpCallController extends Controller
{
    public function index(Request $request): RedirectResponse
    {
        if (! FlagState::isOn('mcp-server', $request->user()->account)) {
            return redirect()->route('settings.integrationCalls.index');
        }

        return redirect()->route('settings.integrationCalls.index', ['protocol' => IntegrationProtocolEnum::Mcp->value]);
    }
}
