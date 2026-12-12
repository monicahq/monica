<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\MarkContactAsDeceased;
use App\Actions\RemoveContactDeceasedStatus;
use App\Actions\UpdateContactDeath;
use App\Enums\ApiKeyScopeEnum;
use App\Exceptions\ContactDeathIsNotValid;
use App\Exceptions\LifeEventTypeIsNotAvailable;
use App\Exceptions\ReminderIsNotValid;
use App\Helpers\DeathDate;
use App\Http\Controllers\Controller;
use App\Http\Resources\ContactResource;
use App\Models\Contact;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class ContactDeceasedController extends Controller
{
    public function create(Request $request, string $vault, string $contact): JsonResponse
    {
        $contact = $this->contact($request, $vault, $contact);

        $validated = $request->validate([
            ...$this->dateRules(),
            'reminders' => ['nullable', 'array'],
            'reminders.*' => ['string', Rule::in([MarkContactAsDeceased::KEEP, MarkContactAsDeceased::SUSPEND])],
            'life_event' => ['nullable', 'array:type,type_name,existing'],
            'life_event.type' => ['nullable', 'string', 'uuid', 'prohibits:life_event.type_name,life_event.existing'],
            'life_event.type_name' => ['nullable', 'string', 'max:255', 'prohibits:life_event.existing'],
            'life_event.existing' => ['nullable', 'string', 'uuid'],
            'remembrance' => ['nullable', 'boolean'],
        ]);

        if (isset($validated['year'])) {
            $this->ensureBirthdayMayBeCompared($request, $contact);
        }

        try {
            new MarkContactAsDeceased(
                user: $request->user(),
                contact: $contact,
                date: $this->date($validated),
                reminderChoices: $validated['reminders'] ?? [],
                lifeEventTypeId: $validated['life_event']['type'] ?? null,
                newLifeEventTypeName: isset($validated['life_event']['type']) ? null : ($validated['life_event']['type_name'] ?? null),
                remembrance: (bool) ($validated['remembrance'] ?? false),
                existingLifeEventId: $validated['life_event']['existing'] ?? null,
            )->execute();
        } catch (ContactDeathIsNotValid $e) {
            throw ValidationException::withMessages([$e->field ?? 'deceased' => $e->getMessage()]);
        } catch (AuthorizationException|LifeEventTypeIsNotAvailable|ReminderIsNotValid $e) {
            throw ValidationException::withMessages(['deceased' => $e->getMessage()]);
        }

        return $this->answer($contact);
    }

    public function update(Request $request, string $vault, string $contact): JsonResponse
    {
        $contact = $this->contact($request, $vault, $contact);

        $validated = $request->validate($this->dateRules());

        if ($validated !== [] && (! array_key_exists('year', $validated) || isset($validated['year']))) {
            $this->ensureBirthdayMayBeCompared($request, $contact);
        }

        try {
            new UpdateContactDeath(
                user: $request->user(),
                contact: $contact,
                date: $this->date($validated),
                dateParts: array_keys($validated),
            )->execute();
        } catch (ContactDeathIsNotValid $e) {
            throw ValidationException::withMessages([$e->field ?? 'deceased' => $e->getMessage()]);
        } catch (ReminderIsNotValid $e) {
            throw ValidationException::withMessages(['date' => $e->getMessage()]);
        }

        return $this->answer($contact);
    }

    public function destroy(Request $request, string $vault, string $contact): JsonResponse
    {
        $contact = $this->contact($request, $vault, $contact);

        $validated = $request->validate([
            'restore' => ['nullable', 'array'],
            'restore.*' => ['string', 'uuid'],
            'suspend_remembrance' => ['nullable', 'boolean'],
        ]);

        try {
            new RemoveContactDeceasedStatus(
                user: $request->user(),
                contact: $contact,
                restore: isset($validated['restore']) ? array_values($validated['restore']) : null,
                suspendRemembrance: (bool) ($validated['suspend_remembrance'] ?? true),
            )->execute();
        } catch (ContactDeathIsNotValid $e) {
            throw ValidationException::withMessages(['deceased' => $e->getMessage()]);
        }

        return $this->answer($contact);
    }

    private function contact(Request $request, string $vault, string $contact): Contact
    {
        $vault = $request->user()->account->vaults()->addressedBy($vault)->firstOrFail();

        return Contact::query()->where('vault_id', $vault->id)->addressedBy($contact)->firstOrFail();
    }

    private function ensureBirthdayMayBeCompared(Request $request, Contact $contact): void
    {
        if ($contact->birthday?->field->is_sensitive !== true) {
            return;
        }

        $token = $request->user()->currentAccessToken();

        if (! $token instanceof PersonalAccessToken || ! in_array(ApiKeyScopeEnum::SensitiveFields->value, $token->abilities ?? [], true)) {
            throw new ModelNotFoundException;
        }
    }

    private function answer(Contact $contact): JsonResponse
    {
        return new ContactResource(
            $contact->refresh()->load(['vault', 'structureVersion.structure.owner', 'avatar']),
        )->response()->setStatusCode(200);
    }

    /** @return array<string, list<string>> */
    private function dateRules(): array
    {
        return [
            'day' => ['nullable', 'integer', 'between:1,31'],
            'month' => ['nullable', 'integer', 'between:1,12'],
            'year' => ['nullable', 'integer', 'between:1000,9999'],
        ];
    }

    /** @param  array<string, mixed>  $validated */
    private function date(array $validated): DeathDate
    {
        return new DeathDate(
            day: isset($validated['day']) ? (int) $validated['day'] : null,
            month: isset($validated['month']) ? (int) $validated['month'] : null,
            year: isset($validated['year']) ? (int) $validated['year'] : null,
        );
    }
}
