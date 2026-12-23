<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\AnswerReminderOccurrence;
use App\Enums\ReminderAnswerEnum;
use App\Http\Controllers\Controller;
use App\Http\Resources\ReminderOccurrenceResource;
use App\Models\Contact;
use App\Models\ReminderOccurrence;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ReminderOccurrenceAnswerController extends Controller
{
    public function update(Request $request, string $vault, string $contact, string $occurrence): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();

        $contact = $this->contact($vault, $contact);
        $occurrence = $this->occurrence($request->user(), $contact, $occurrence);

        $validated = $request->validate([
            'answer' => ['required', 'string', Rule::in(ReminderAnswerEnum::values())],
        ]);

        try {
            $occurrence = new AnswerReminderOccurrence(
                user: $request->user(),
                occurrence: $occurrence,
                answer: ReminderAnswerEnum::from($validated['answer']),
            )->execute();
        } catch (AuthorizationException $e) {
            throw ValidationException::withMessages(['answer' => $e->getMessage()]);
        }

        return new ReminderOccurrenceResource($occurrence->load(['vault', 'reminder.remindable']))->response()->setStatusCode(200);
    }

    private function contact(Vault $vault, string $address): Contact
    {
        return Contact::query()
            ->where('vault_id', $vault->id)
            ->addressedBy($address)
            ->firstOrFail();
    }

    private function occurrence(User $user, Contact $contact, string $uuid): ReminderOccurrence
    {
        return ReminderOccurrence::query()
            ->where('account_id', $contact->account_id)
            ->where('uuid', $uuid)
            ->whereIn('reminder_id', $contact->reminders()->select('id'))
            ->unless($user->reachesSensitiveFields(), fn (Builder $query): Builder => $query->withoutSensitiveValues())
            ->firstOrFail();
    }
}
