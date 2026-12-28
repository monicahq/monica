<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Contracts\FilterCriterion;
use App\Enums\FilterCriterionEnum;
use App\Enums\FilterOperatorEnum;
use App\Enums\FilterValueEnum;
use App\Models\Contact;
use App\Models\StructureVersion;
use Illuminate\Database\Eloquent\Builder;

/**
 * What every contact has, whatever its template: its name, its template, whether it is a favourite
 * or only a name, when it was added and changed, Last in touch as Monica already computes it, its
 * last life event and whether it has a profile picture.
 */
class ContactPropertyCriterion implements FilterCriterion
{
    /** @var list<FilterOperatorEnum> */
    private const array NAME_OPERATORS = [
        FilterOperatorEnum::Is,
        FilterOperatorEnum::IsNot,
        FilterOperatorEnum::Contains,
        FilterOperatorEnum::DoesNotContain,
        FilterOperatorEnum::StartsWith,
        FilterOperatorEnum::EndsWith,
    ];

    /** @var list<FilterOperatorEnum> */
    private const array TEMPLATE_OPERATORS = [
        FilterOperatorEnum::Is,
        FilterOperatorEnum::IsNot,
        FilterOperatorEnum::IsAnyOf,
        FilterOperatorEnum::IsNoneOf,
    ];

    /** @return list<FilterOperatorEnum> */
    public function operators(FilterCondition $condition, FilterScope $scope): array
    {
        return match ($condition->criterion) {
            FilterCriterionEnum::Name => self::NAME_OPERATORS,
            FilterCriterionEnum::Template => self::TEMPLATE_OPERATORS,
            FilterCriterionEnum::Favourite, FilterCriterionEnum::Partial => [FilterOperatorEnum::IsTrue, FilterOperatorEnum::IsFalse],
            FilterCriterionEnum::ProfilePicture => [FilterOperatorEnum::HasFile, FilterOperatorEnum::HasNoFile],
            FilterCriterionEnum::LastInTouch, FilterCriterionEnum::LastLifeEvent => [...FilterDates::MOMENT_OPERATORS, FilterOperatorEnum::Never],
            default => FilterDates::MOMENT_OPERATORS,
        };
    }

    public function valueKind(FilterCondition $condition, FilterOperatorEnum $operator, FilterScope $scope): FilterValueEnum
    {
        return match ($condition->criterion) {
            FilterCriterionEnum::Name => FilterValueEnum::Text,
            FilterCriterionEnum::Template => in_array($operator, [FilterOperatorEnum::Is, FilterOperatorEnum::IsNot], true) ? FilterValueEnum::Item : FilterValueEnum::Items,
            FilterCriterionEnum::Favourite, FilterCriterionEnum::Partial, FilterCriterionEnum::ProfilePicture => FilterValueEnum::None,
            default => FilterDates::valueKind($operator),
        };
    }

    public function incompleteReason(FilterCondition $condition, FilterScope $scope): ?string
    {
        return null;
    }

    public function invalidReason(FilterCondition $condition, FilterScope $scope): ?string
    {
        if ($condition->criterion === FilterCriterionEnum::Name && $this->namePhrase((string) $condition->value, $scope) === '') {
            return __('This value does not fit the comparison.');
        }

        if ($condition->criterion !== FilterCriterionEnum::Template) {
            return null;
        }

        $named = array_map(strval(...), (array) $condition->value);
        $found = $scope->templatesOfKind()->pluck('uuid')->all();

        return array_diff($named, $found) === []
            ? null
            : __('A template this condition names was deleted. Choose another one, or remove the condition.');
    }

    /** @param  Builder<Contact>  $query */
    public function apply(Builder $query, FilterCondition $condition, FilterScope $scope): void
    {
        $operator = $condition->operator;

        match ($condition->criterion) {
            FilterCriterionEnum::Name => $this->applyToName($query, $operator, (string) $condition->value, $scope),
            FilterCriterionEnum::Template => $this->applyToTemplate($query, $operator, (array) $condition->value, $scope),
            FilterCriterionEnum::Favourite => $query->where('contacts.is_favourite', $operator === FilterOperatorEnum::IsTrue),
            FilterCriterionEnum::Partial => $query->where('contacts.is_partial', $operator === FilterOperatorEnum::IsTrue),
            FilterCriterionEnum::ProfilePicture => $operator === FilterOperatorEnum::HasFile
                ? $query->whereNotNull('contacts.avatar_file_id')
                : $query->whereNull('contacts.avatar_file_id'),
            default => $this->applyToMoment($query, $condition, $scope),
        };
    }

    /** @param  Builder<Contact>  $query */
    private function applyToMoment(Builder $query, FilterCondition $condition, FilterScope $scope): void
    {
        $column = match ($condition->criterion) {
            FilterCriterionEnum::Created => 'contacts.created_at',
            FilterCriterionEnum::Modified => 'contacts.updated_at',
            FilterCriterionEnum::LastInTouch => 'contacts.last_interaction_at',
            default => 'contacts.last_life_event_at',
        };

        if ($condition->operator === FilterOperatorEnum::Never) {
            $query->whereNull($column);

            return;
        }

        // Added and changed are moments, read in the reader's timezone. Last in touch and the
        // last life event are days, stored at midnight, and keep their date in every timezone.
        if (in_array($condition->criterion, [FilterCriterionEnum::LastInTouch, FilterCriterionEnum::LastLifeEvent], true)) {
            FilterDates::applyToDay($query->getQuery(), $column, $condition->operator, $condition->value, $scope);

            return;
        }

        FilterDates::applyToMoment($query->getQuery(), $column, $condition->operator, $condition->value, $scope);
    }

    private function namePhrase(string $value, FilterScope $scope): string
    {
        return implode(' ', SearchWords::split(LocaleCollation::foldForSearch(mb_strtolower($value), $scope->vault->account->locale())));
    }

    /**
     * The name is read the way search reads it: the folded name, compared word for word, so "is
     * Michael" finds Michael Scott and "starts with sch" finds Dwight Schrute. Every word typed
     * must match on its own, because the name is stored family name first: "is Michael Scott"
     * finds Michael Scott, whose name is stored as "scott michael".
     *
     * @param  Builder<Contact>  $query
     */
    private function applyToName(Builder $query, FilterOperatorEnum $operator, string $value, FilterScope $scope): void
    {
        $words = explode(' ', $this->namePhrase($value, $scope));

        $matching = function (Builder $query) use ($operator, $words): void {
            foreach ($words as $word) {
                $patterns = match ($operator->positive()) {
                    FilterOperatorEnum::Is => [$word, "{$word} %", "% {$word}", "% {$word} %"],
                    FilterOperatorEnum::Contains => ["%{$word}%"],
                    FilterOperatorEnum::StartsWith => ["{$word}%", "% {$word}%"],
                    default => ["%{$word}", "%{$word} %"],
                };

                $query->where(function (Builder $query) use ($patterns): void {
                    foreach ($patterns as $pattern) {
                        $query->orWhereLike('contacts.search_key', $pattern, caseSensitive: true);
                    }
                });
            }
        };

        $operator->isNegative() ? $query->whereNot($matching) : $query->where($matching);
    }

    /**
     * @param  Builder<Contact>  $query
     * @param  array<int, mixed>  $uuids
     */
    private function applyToTemplate(Builder $query, FilterOperatorEnum $operator, array $uuids, FilterScope $scope): void
    {
        $structureIds = $scope->templatesOfKind()
            ->whereIn('uuid', array_map(strval(...), $uuids))
            ->pluck('structure.id')
            ->all();

        $versions = StructureVersion::query()->whereIn('structure_id', $structureIds)->select('id');

        $operator->isNegative()
            ? $query->whereNotIn('contacts.structure_version_id', $versions)
            : $query->whereIn('contacts.structure_version_id', $versions);
    }
}
