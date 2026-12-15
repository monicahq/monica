<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Settings\Account\RelationshipTypes;

use App\Actions\UpdateRelationshipCategoryPosition;
use App\Http\Controllers\Controller;
use App\Models\RelationshipCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RelationshipCategoryPositionController extends Controller
{
    public function update(Request $request, RelationshipCategory $relationshipCategory): RedirectResponse
    {
        $request->validate([
            'position' => ['required', 'integer', 'min:1'],
        ]);

        new UpdateRelationshipCategoryPosition(
            user: $request->user(),
            relationshipCategory: $relationshipCategory,
            position: $request->integer('position'),
        )->execute();

        return redirect()->route('settings.relationshipTypes.index')
            ->with('status', __('The order is saved.'));
    }
}
