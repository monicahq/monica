<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Admin;

use App\Helpers\PageSize;
use App\Helpers\SupportQueue;
use App\Http\Controllers\Controller;
use App\Models\SupportRequest;
use App\ViewModels\Admin\SupportQueueViewModel;
use App\ViewModels\Admin\SupportRequestViewModel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupportController extends Controller
{
    public function index(Request $request): View
    {
        return view('app.admin.support.index', [
            'viewModel' => new SupportQueueViewModel(
                queue: $this->queue($request),
                size: PageSize::from($request, SupportQueueViewModel::PER_PAGE),
            ),
        ]);
    }

    public function show(Request $request, string $supportRequest): View
    {
        return view('app.admin.support.show', [
            'viewModel' => new SupportRequestViewModel(
                administrator: $request->user(),
                supportRequest: SupportRequest::query()->where('uuid', $supportRequest)->firstOrFail(),
                queue: $this->queue($request),
            ),
        ]);
    }

    private function queue(Request $request): SupportQueue
    {
        return new SupportQueue(
            view: (string) $request->string('view'),
            search: (string) $request->string('q'),
            category: (string) $request->string('category'),
            age: (string) $request->string('age'),
            linked: (string) $request->string('linked'),
        );
    }
}
