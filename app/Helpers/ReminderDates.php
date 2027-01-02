<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\ReminderOccurrenceCategoryEnum;
use App\Models\Contact;
use App\Models\Group;
use App\Models\Reminder;
use App\Models\ReminderOccurrence;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class ReminderDates
{
    public const string HISTORY = 'history';

    /** @return list<string> */
    public static function categories(): array
    {
        return [...ReminderOccurrenceCategoryEnum::values(), self::HISTORY];
    }

    /** @return LengthAwarePaginator<int, ReminderOccurrence> */
    public static function page(User $user, Contact|Group $record, ?string $category, int $perPage, int $page, bool $reachesSensitiveFields = true): LengthAwarePaginator
    {
        $today = CarbonImmutable::now($user->timezone)->startOfDay();

        $rules = Reminder::withTrashed()
            ->where('account_id', $record->account_id)
            ->where('remindable_type', $record->getMorphClass())
            ->where('remindable_id', $record->id)
            ->unless($reachesSensitiveFields, fn (Builder $rules): Builder => $rules->withoutSensitiveValues())
            ->with(['vault', 'field', 'fieldValue', 'remindable'])
            ->get();

        $activeRules = $rules->filter(fn (Reminder $rule): bool => $rule->deleted_at === null && $rule->is_active);

        if ($category === ReminderOccurrenceCategoryEnum::Upcoming->value) {
            $upcoming = NextReminderDeadlines::for($activeRules, $today);

            return new LengthAwarePaginator($upcoming->forPage($page, $perPage)->values(), $upcoming->count(), $perPage, $page);
        }

        $query = ReminderOccurrence::query()->whereIn('reminder_id', $rules->modelKeys())->with('vault');

        $query = match ($category) {
            ReminderOccurrenceCategoryEnum::Overdue->value => $query->whereIn('reminder_id', $activeRules->modelKeys())->active()->where('local_date', '<', $today->toDateString())->orderBy('local_date'),
            ReminderOccurrenceCategoryEnum::Today->value => $query->whereIn('reminder_id', $activeRules->modelKeys())->active()->where('local_date', '>=', $today->toDateString())->where('local_date', '<', $today->addDay()->toDateString()),
            self::HISTORY => $query->answered()->orderByDesc('answered_at'),
            default => $query->orderByDesc('local_date'),
        };

        $paginated = $query->orderBy('id')->paginate($perPage, ['*'], 'page', $page);

        foreach ($paginated->items() as $occurrence) {
            $occurrence->setRelation('reminder', $rules->find($occurrence->reminder_id));
        }

        return $paginated;
    }
}
