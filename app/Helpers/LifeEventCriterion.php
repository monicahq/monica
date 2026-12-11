<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Contracts\FilterCriterion;
use App\Enums\FilterOperatorEnum;
use App\Enums\FilterValueEnum;
use App\Models\Contact;
use App\Models\LifeEventCategory;
use App\Models\LifeEventType;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Throwable;

/**
 * Whether a contact took part in a life event, optionally of one type or category and within a
 * period. Every parameter given has to hold for the same event.
 */
class LifeEventCriterion implements FilterCriterion
{
    /** @return list<FilterOperatorEnum> */
    public function operators(FilterCondition $condition, FilterScope $scope): array
    {
        return [FilterOperatorEnum::Has, FilterOperatorEnum::DoesNotHave];
    }

    public function valueKind(FilterCondition $condition, FilterOperatorEnum $operator, FilterScope $scope): FilterValueEnum
    {
        return FilterValueEnum::None;
    }

    public function incompleteReason(FilterCondition $condition, FilterScope $scope): ?string
    {
        return null;
    }

    public function invalidReason(FilterCondition $condition, FilterScope $scope): ?string
    {
        $type = $condition->parameters['type'] ?? null;
        $category = $condition->parameters['category'] ?? null;

        if ($type !== null && $this->type($type, $scope) === null) {
            return __('A life event type this condition names was deleted. Choose another one, or remove the condition.');
        }

        if ($category !== null && $this->category($category, $scope) === null) {
            return __('A life event category this condition names was deleted. Choose another one, or remove the condition.');
        }

        foreach (['from', 'to'] as $bound) {
            if (($condition->parameters[$bound] ?? null) !== null && $this->day($condition->parameters[$bound]) === null) {
                return __('Write a date as year, month and day.');
            }
        }

        return null;
    }

    /** @param  Builder<Contact>  $query */
    public function apply(Builder $query, FilterCondition $condition, FilterScope $scope): void
    {
        $events = $this->events($condition, $scope);

        $condition->operator === FilterOperatorEnum::DoesNotHave
            ? $query->whereNotExists($events)
            : $query->whereExists($events);
    }

    /** @return \Closure(QueryBuilder): void */
    private function events(FilterCondition $condition, FilterScope $scope): \Closure
    {
        $type = isset($condition->parameters['type']) ? $this->type($condition->parameters['type'], $scope) : null;
        $category = isset($condition->parameters['category']) ? $this->category($condition->parameters['category'], $scope) : null;
        $from = isset($condition->parameters['from']) ? $this->day($condition->parameters['from']) : null;
        $to = isset($condition->parameters['to']) ? $this->day($condition->parameters['to']) : null;

        return function (QueryBuilder $event) use ($type, $category, $from, $to): void {
            $event->selectRaw('1')
                ->from('life_events')
                ->join('life_event_participants', 'life_event_participants.life_event_id', '=', 'life_events.id')
                ->where('life_event_participants.participant_type', Contact::class)
                ->whereColumn('life_event_participants.participant_id', 'contacts.id')
                ->whereNull('life_events.deleted_at')
                ->whereColumn('life_events.vault_id', 'contacts.vault_id')
                ->when($type !== null, fn (QueryBuilder $event) => $event->where('life_events.life_event_type_id', $type->id))
                ->when($category !== null, fn (QueryBuilder $event) => $event->whereIn(
                    'life_events.life_event_type_id',
                    LifeEventType::query()->where('life_event_category_id', $category->id)->select('id'),
                ))
                ->when($from !== null, fn (QueryBuilder $event) => $event->whereDate('life_events.happened_on', '>=', $from))
                ->when($to !== null, fn (QueryBuilder $event) => $event->whereDate('life_events.happened_on', '<=', $to));
        };
    }

    private function type(mixed $uuid, FilterScope $scope): ?LifeEventType
    {
        return LifeEventType::query()->where('account_id', $scope->vault->account_id)->where('uuid', (string) $uuid)->first();
    }

    private function category(mixed $uuid, FilterScope $scope): ?LifeEventCategory
    {
        return LifeEventCategory::query()->where('account_id', $scope->vault->account_id)->where('uuid', (string) $uuid)->first();
    }

    private function day(mixed $value): ?string
    {
        if (! is_string($value) || preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) !== 1) {
            return null;
        }

        try {
            return CarbonImmutable::createFromFormat('!Y-m-d', $value)?->toDateString();
        } catch (Throwable) {
            return null;
        }
    }
}
