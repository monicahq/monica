<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Settings\Account\Security;

use App\Enums\IntegrationCallResultEnum;
use App\Enums\IntegrationOperationEnum;
use App\Enums\IntegrationProtocolEnum;
use App\Helpers\PageSize;
use App\Http\Controllers\Controller;
use App\Models\IntegrationCall;
use App\ViewModels\Settings\Account\Security\IntegrationCallsViewModel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class IntegrationCallController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'period' => ['nullable', Rule::in(array_keys(IntegrationCall::PERIODS))],
            'protocol' => ['nullable', Rule::enum(IntegrationProtocolEnum::class)],
            'connection' => ['nullable', 'string', 'regex:/^(api_key|oauth_connection|oauth_client):.+$/'],
            'operation' => ['nullable', Rule::enum(IntegrationOperationEnum::class)],
            'result' => ['nullable', Rule::enum(IntegrationCallResultEnum::class)],
            'operation_name' => ['nullable', 'string', 'max:255'],
            'request' => ['nullable', 'uuid'],
        ]);

        $filters = [];

        foreach (['period', 'protocol', 'connection', 'operation', 'result', 'operation_name', 'request'] as $filter) {
            $filters[$filter] = $request->filled($filter) ? $request->string($filter)->toString() : null;
        }

        if ($filters['period'] === 'all') {
            $filters['period'] = null;
        }

        return view('app.settings.account.security.integration-calls', [
            'viewModel' => new IntegrationCallsViewModel(
                user: $request->user(),
                size: PageSize::from($request, IntegrationCallsViewModel::PER_PAGE),
                filters: $filters,
            ),
        ]);
    }
}
