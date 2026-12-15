<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Actions\MoveContactToKeepInTouchLane;
use App\Enums\KeepInTouchLaneEnum;
use App\Exceptions\RhythmIsNotValid;
use App\Helpers\KeepInTouchSnapshot;
use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Vault;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactKeepInTouchController extends Controller
{
    public function update(Request $request, Vault $vault, Contact $contact): RedirectResponse
    {
        abort_unless($contact->isReachableThrough($request->user(), $vault), 404);

        $validated = $request->validate([
            'lane' => ['required', Rule::enum(KeepInTouchLaneEnum::class)],
            'query' => ['nullable', 'string', 'max:255'],
        ]);

        $lane = KeepInTouchLaneEnum::from($validated['lane']);
        $snapshot = KeepInTouchSnapshot::of($contact);
        $board = redirect()->route('vaults.keepInTouch.index', ['vault' => $vault, 'query' => $validated['query'] ?? null]);

        if (KeepInTouchLaneEnum::fromRhythm($contact->rhythm) === $lane) {
            return $board;
        }

        try {
            new MoveContactToKeepInTouchLane(
                user: $request->user(),
                contact: $contact,
                lane: $lane,
            )->execute();
        } catch (RhythmIsNotValid|AuthorizationException $e) {
            return back()->withErrors(['lane' => $e->getMessage()]);
        }

        $request->session()->put('keep_in_touch_undo', $snapshot->toArray());

        return $board->with('keep_in_touch_moved', $contact->id);
    }
}
