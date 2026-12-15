<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\CancelContactRhythmSnooze;
use App\Actions\SnoozeContactRhythm;
use App\Exceptions\RhythmIsNotValid;
use App\Http\Controllers\Controller;
use App\Http\Resources\ContactRhythmResource;
use App\Models\Contact;
use App\Models\Vault;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ContactRhythmSnoozeController extends Controller
{
    public function update(Request $request, string $vault, string $contact): JsonResponse
    {
        $contact = $this->contact($this->vault($request, $vault), $contact);

        $validated = $request->validate([
            'until' => ['required', 'date_format:Y-m-d'],
        ]);

        try {
            new SnoozeContactRhythm(user: $request->user(), contact: $contact, until: $validated['until'])->execute();
        } catch (RhythmIsNotValid $e) {
            throw ValidationException::withMessages([$e->field ?? 'until' => $e->getMessage()]);
        } catch (AuthorizationException $e) {
            throw ValidationException::withMessages(['until' => $e->getMessage()]);
        }

        return new ContactRhythmResource($contact->load('rhythm'))->response()->setStatusCode(200);
    }

    public function destroy(Request $request, string $vault, string $contact): JsonResponse
    {
        $contact = $this->contact($this->vault($request, $vault), $contact);

        try {
            new CancelContactRhythmSnooze(user: $request->user(), contact: $contact)->execute();
        } catch (AuthorizationException $e) {
            throw ValidationException::withMessages(['until' => $e->getMessage()]);
        }

        return new ContactRhythmResource($contact->load('rhythm'))->response()->setStatusCode(200);
    }

    private function vault(Request $request, string $address): Vault
    {
        return $request->user()->account->vaults()
            ->addressedBy($address)
            ->firstOrFail();
    }

    private function contact(Vault $vault, string $address): Contact
    {
        return Contact::query()
            ->where('vault_id', $vault->id)
            ->addressedBy($address)
            ->with(['vault', 'rhythm'])
            ->firstOrFail();
    }
}
