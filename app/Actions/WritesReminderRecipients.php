<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Exceptions\ReminderIsNotValid;
use App\Helpers\VaultPeople;
use App\Models\Reminder;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Support\Collection;

/**
 * Who a reminder about a task is sent to: people, whoever the task is assigned to, or both, and never
 * nobody.
 */
trait WritesReminderRecipients
{
    /**
     * @param  list<int|string>  $recipients  ids of the people
     * @return Collection<int, User>
     */
    private function checkedRecipients(Vault $vault, array $recipients, bool $notifiesAssignees): Collection
    {
        $people = app(VaultPeople::class)->named($vault, $recipients, 'recipients');

        if ($people->isEmpty() && ! $notifiesAssignees) {
            throw new ReminderIsNotValid(__('Say who the reminder is for.'), field: 'recipients');
        }

        return $people;
    }

    /**
     * @param  Collection<int, User>  $people
     * @return bool whether anybody was added or removed
     */
    private function nameRecipients(Reminder $reminder, Collection $people): bool
    {
        $changes = $reminder->recipients()->sync($people->pluck('id')->all());
        $reminder->unsetRelation('recipients');

        return $changes['attached'] !== [] || $changes['detached'] !== [];
    }
}
