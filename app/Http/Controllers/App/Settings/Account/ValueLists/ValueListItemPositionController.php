<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Settings\Account\ValueLists;

use App\Actions\UpdateValueListItemPosition;
use App\Http\Controllers\Controller;
use App\Models\ValueListItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ValueListItemPositionController extends Controller
{
    public function update(Request $request, ValueListItem $valueListItem): RedirectResponse
    {
        $request->validate([
            'position' => ['required', 'integer', 'min:1'],
        ]);

        // Deleting a value leaves a gap in the stored positions, so its place on the screen is counted.
        $place = $valueListItem->valueList->items()->where('position', '<', $valueListItem->position)->count() + 1;
        $direction = $request->integer('position') < $place ? 'up' : 'down';

        $valueListItem = new UpdateValueListItemPosition(
            user: $request->user(),
            item: $valueListItem,
            position: $request->integer('position'),
        )->execute();

        return redirect()->route('settings.valueLists.index')
            ->with('status', __('“:name” is moved to position :position.', ['name' => $valueListItem->label, 'position' => $valueListItem->position]))
            ->with('status_description', __('The values are offered in the order you put them in.'))
            ->with('moved', $valueListItem->id)
            ->with('direction', $direction);
    }
}
