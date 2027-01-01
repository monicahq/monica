<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\ReactivateReminders;
use App\Enums\ReminderInactiveReasonEnum;
use App\Http\Controllers\Controller;
use App\Http\Resources\ReminderResource;
use App\Models\Contact;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ContactReminderActivationController extends Controller
{
    public function update(Request $request, string $vault, string $contact, string $reminder): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();
        $contact = Contact::query()->where('vault_id', $vault->id)->addressedBy($contact)->firstOrFail();
        $reminder = $contact->reminders()
            ->unless($request->user()->reachesSensitiveFields(), fn (Builder $query): Builder => $query->withoutSensitiveValues())
            ->where('uuid', $reminder)
            ->firstOrFail();

        if ($reminder->inactive_reason !== ReminderInactiveReasonEnum::ContactDeceased) {
            throw ValidationException::withMessages([
                'reminder' => __('Only a reminder suspended when the person was marked as deceased can be reactivated here.'),
            ]);
        }

        $restored = new ReactivateReminders(
            user: $request->user(),
            subject: $reminder,
            reason: ReminderInactiveReasonEnum::ContactDeceased,
        )->execute();

        if ($restored === 0 && ! $reminder->refresh()->is_active) {
            throw ValidationException::withMessages(['reminder' => __('This reminder is stopped.')]);
        }

        return new ReminderResource(
            $reminder->refresh()->load(['vault', 'field', 'fieldValue', 'remindable']),
        )->response()->setStatusCode(200);
    }
}
