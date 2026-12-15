<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Actions\RestoreContactKeepInTouch;
use App\Helpers\KeepInTouchSnapshot;
use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Vault;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class KeepInTouchUndoController extends Controller
{
    public function update(Request $request, Vault $vault): RedirectResponse
    {
        $values = $request->session()->pull('keep_in_touch_undo');
        $board = redirect()->route('vaults.keepInTouch.index', ['vault' => $vault, 'query' => $request->string('query')->trim()->toString() ?: null]);

        if (! is_array($values)) {
            return $board->withErrors(['lane' => __('There is nothing to undo.')]);
        }

        $snapshot = KeepInTouchSnapshot::fromArray($values);

        $contact = Contact::query()
            ->where('account_id', $request->user()->account_id)
            ->where('vault_id', $vault->id)
            ->find($snapshot->contactId);

        abort_if($contact === null, 404);

        try {
            new RestoreContactKeepInTouch(user: $request->user(), contact: $contact, snapshot: $snapshot)->execute();
        } catch (AuthorizationException $e) {
            return $board->withErrors(['lane' => $e->getMessage()]);
        }

        return $board->with('keep_in_touch_moved', $contact->id)->with('keep_in_touch_undone', true);
    }
}
