<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Settings\Account\RelationshipTypes;

use App\Actions\UpdateRelationshipTypePosition;
use App\Http\Controllers\Controller;
use App\Models\RelationshipType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RelationshipTypePositionController extends Controller
{
    public function update(Request $request, RelationshipType $relationshipType): RedirectResponse
    {
        $request->validate([
            'position' => ['required', 'integer', 'min:1'],
            'direction' => ['nullable', 'string', Rule::in(['up', 'down'])],
        ]);

        new UpdateRelationshipTypePosition(
            user: $request->user(),
            relationshipType: $relationshipType,
            position: $request->integer('position'),
        )->execute();

        return redirect()->route('settings.relationshipTypes.index')
            ->with('status', __('The order is saved.'))
            ->with('status_description', __('The types are offered in the order you put them in.'))
            ->with('moved', $relationshipType->id)
            ->with('direction', $request->input('direction'));
    }
}
