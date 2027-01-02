<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\UpdateGettingStartedGuideMinimization;
use App\Actions\UpdateGettingStartedGuideVisibility;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;

class MeGettingStartedController extends Controller
{
    /** A field left out keeps its value. A step is completed by its own action, never from here. */
    public function update(Request $request): UserResource
    {
        $request->validate([
            'shows_getting_started_guide' => ['sometimes', 'required', 'boolean'],
            'is_getting_started_guide_minimized' => ['sometimes', 'required', 'boolean'],
        ]);

        if ($request->has('shows_getting_started_guide')) {
            new UpdateGettingStartedGuideVisibility(
                user: $request->user(),
                showsGuide: $request->boolean('shows_getting_started_guide'),
            )->execute();
        }

        if ($request->has('is_getting_started_guide_minimized')) {
            new UpdateGettingStartedGuideMinimization(
                user: $request->user(),
                isMinimized: $request->boolean('is_getting_started_guide_minimized'),
            )->execute();
        }

        return new UserResource($request->user()->refresh());
    }
}
