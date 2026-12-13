<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\UpdateDashboardSections;
use App\Enums\DashboardSectionEnum;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MeDashboardSectionController extends Controller
{
    public function update(Request $request): UserResource
    {
        $validated = $request->validate([
            'expanded' => ['present', 'array'],
            'expanded.*' => ['string', 'distinct', Rule::enum(DashboardSectionEnum::class)],
        ]);

        new UpdateDashboardSections(
            user: $request->user(),
            expanded: array_map(DashboardSectionEnum::from(...), $validated['expanded']),
        )->execute();

        return new UserResource($request->user()->refresh());
    }
}
