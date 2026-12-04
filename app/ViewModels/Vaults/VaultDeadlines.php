<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Vaults;

use App\Helpers\NextReminderDeadlines;
use App\Helpers\VaultReminderDates;
use App\Models\Contact;
use App\Models\Entity;
use App\Models\Reminder;
use App\Models\ReminderOccurrence;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Collection;

/**
 * The dates of a vault still waiting for somebody: every deadline due by today that nobody has
 * answered, then the next deadline of each active reminder. The reminders screen and the dashboard
 * both list these, so they read them from one place. The dashboard stops at a day, and asks the
 * database for that span rather than building every row.
 */
class VaultDeadlines
{
    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
    ) {}

    /** @return Collection<int, ReminderRow> */
    public function rows(): Collection
    {
        $today = CarbonImmutable::now($this->user->timezone)->startOfDay();

        $waiting = ReminderOccurrence::query()
            ->awaitingAnswerInVault(vault: $this->vault, untilDay: $today)
            ->with(['reminder.remindable' => fn (MorphTo $record): MorphTo => $record->morphWith([Contact::class => ['avatar'], Entity::class => ['avatar', 'entityType']]), 'reminder.field'])
            ->get()
            ->each(fn (ReminderOccurrence $occurrence): ReminderOccurrence => $occurrence->setRelation('vault', $this->vault));

        $rules = Reminder::query()
            ->where('vault_id', $this->vault->id)
            ->where('account_id', $this->vault->account_id)
            ->active()
            ->with(['remindable' => fn (MorphTo $record): MorphTo => $record->morphWith([Contact::class => ['avatar'], Entity::class => ['avatar', 'entityType']]), 'field', 'fieldValue'])
            ->get()
            ->each(fn (Reminder $rule): Reminder => $rule->setRelation('vault', $this->vault));

        return $waiting
            ->concat(NextReminderDeadlines::for($rules, $today))
            ->map(fn (ReminderOccurrence $occurrence): ReminderRow => new ReminderRow(
                user: $this->user,
                occurrence: $occurrence,
            ))
            ->values();
    }

    /** @return Collection<int, ReminderRow> */
    public function rowsUntil(CarbonImmutable $lastDay): Collection
    {
        $today = CarbonImmutable::now($this->user->timezone)->startOfDay();

        return VaultReminderDates::until(vault: $this->vault, today: $today, lastDay: $lastDay)
            ->map(fn (ReminderOccurrence $occurrence): ReminderRow => new ReminderRow(
                user: $this->user,
                occurrence: $occurrence,
            ))
            ->values();
    }
}
