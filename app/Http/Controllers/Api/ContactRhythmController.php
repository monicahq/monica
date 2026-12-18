<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\CreateContactRhythm;
use App\Actions\DestroyContactRhythm;
use App\Actions\UpdateContactRhythm;
use App\Enums\RhythmFrequencyEnum;
use App\Exceptions\RhythmIsNotValid;
use App\Http\Controllers\Controller;
use App\Http\Resources\ContactRhythmResource;
use App\Models\Contact;
use App\Models\Vault;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ContactRhythmController extends Controller
{
    public function show(Request $request, string $vault, string $contact): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();

        $contact = $this->contact($vault, $contact);

        return new ContactRhythmResource($contact)->response()->setStatusCode(200);
    }

    public function create(Request $request, string $vault, string $contact): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();

        $contact = $this->contact($vault, $contact);
        $validated = $this->validated($request);

        try {
            new CreateContactRhythm(
                user: $request->user(),
                contact: $contact,
                frequency: RhythmFrequencyEnum::from($validated['frequency']),
                days: isset($validated['days']) ? (int) $validated['days'] : null,
            )->execute();
        } catch (RhythmIsNotValid $e) {
            throw ValidationException::withMessages([$e->field ?? 'frequency' => $e->getMessage()]);
        } catch (AuthorizationException $e) {
            throw ValidationException::withMessages(['frequency' => $e->getMessage()]);
        }

        return new ContactRhythmResource($contact->load('rhythm'))->response()->setStatusCode(201);
    }

    public function update(Request $request, string $vault, string $contact): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();

        $contact = $this->contact($vault, $contact);
        $validated = $this->validated($request);

        try {
            new UpdateContactRhythm(
                user: $request->user(),
                contact: $contact,
                frequency: RhythmFrequencyEnum::from($validated['frequency']),
                days: isset($validated['days']) ? (int) $validated['days'] : null,
            )->execute();
        } catch (RhythmIsNotValid $e) {
            throw ValidationException::withMessages([$e->field ?? 'frequency' => $e->getMessage()]);
        } catch (AuthorizationException $e) {
            throw ValidationException::withMessages(['frequency' => $e->getMessage()]);
        }

        return new ContactRhythmResource($contact->load('rhythm'))->response()->setStatusCode(200);
    }

    public function destroy(Request $request, string $vault, string $contact): Response
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();

        $contact = $this->contact($vault, $contact);

        new DestroyContactRhythm(user: $request->user(), contact: $contact)->execute();

        return response()->noContent(204);
    }

    /** @return array{frequency: string, days?: int|string|null} */
    private function validated(Request $request): array
    {
        return $request->validate([
            'frequency' => ['required', Rule::enum(RhythmFrequencyEnum::class)],
            'days' => ['nullable', 'required_if:frequency,days', 'integer', 'min:1', 'max:'.RhythmFrequencyEnum::MAXIMUM_DAYS],
        ]);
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
