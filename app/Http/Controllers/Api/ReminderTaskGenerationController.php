<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\SetReminderTaskGeneration;
use App\Helpers\FlagState;
use App\Http\Controllers\Controller;
use App\Http\Resources\ReminderResource;
use App\Models\Group;
use App\Models\Reminder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReminderTaskGenerationController extends Controller
{
    public function update(Request $request, string $vault, string $reminder): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();

        $reminder = Reminder::query()
            ->where('vault_id', $vault->id)
            ->where('uuid', $reminder)
            ->unless($request->user()->reachesSensitiveFields(), fn (Builder $query): Builder => $query->withoutSensitiveValues())
            ->unless(FlagState::isOn('groups', $request->user()->account), fn (Builder $query): Builder => $query->where('remindable_type', '!=', new Group()->getMorphClass()))
            ->firstOrFail();

        $validated = $request->validate([
            'requires_action' => ['required', 'boolean'],
            'assignees' => ['nullable', 'array'],
            'assignees.*' => ['required', 'integer'],
        ]);

        new SetReminderTaskGeneration(
            user: $request->user(),
            reminder: $reminder,
            requiresAction: $request->boolean('requires_action'),
            assignees: array_values($validated['assignees'] ?? []),
        )->execute();

        return new ReminderResource($reminder->load(['vault', 'field', 'fieldValue', 'remindable', 'recipients', 'taskAssignees']))->response()->setStatusCode(200);
    }
}
