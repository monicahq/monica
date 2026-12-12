<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Contracts\FilterCriterion;
use App\Enums\FilterCriterionEnum;
use App\Enums\FilterMatchEnum;
use App\Enums\FilterOperatorEnum;
use App\Enums\FilterValueEnum;
use App\Exceptions\SmartListDefinitionIsNotSavable;
use Carbon\CarbonImmutable;
use Illuminate\Validation\ValidationException;

/**
 * A definition read and checked against a scope. Every problem is reported with the path of the
 * node it concerns: a condition still being written is incomplete and is left out of a preview,
 * a condition that can no longer be evaluated is invalid and puts the results on hold. Saving
 * refuses both. Save, preview, the API and every reader go through this one class.
 */
class FilterDefinition
{
    public const int MAXIMUM_DEPTH = 5;

    public const int MAXIMUM_CONDITIONS = 50;

    public const int MAXIMUM_FIELDS = 20;

    public const int MAXIMUM_ITEMS = 100;

    public const int MAXIMUM_DURATION = 1000;

    public readonly FilterGroup $root;

    /** @var list<array{path: list<int>, kind: string, reason: string}> */
    private array $issues = [];

    /** @var array<string, FilterCriterion> */
    private array $criteria = [];

    private int $conditionCount = 0;

    public private(set) bool $accessDenied = false;

    public function __construct(
        public readonly mixed $tree,
        public readonly FilterScope $scope,
    ) {
        $this->root = $this->readGroup(is_array($tree) ? $tree : [], [], 1);

        if ($this->scope->missingTemplateUuids() !== []) {
            $this->report([], 'invalid', __('A template this list looks at was deleted. Choose the templates again.'));
        }

        if ($this->conditionCount > self::MAXIMUM_CONDITIONS) {
            $this->report([], 'invalid', __('A list can hold at most :maximum conditions.', ['maximum' => self::MAXIMUM_CONDITIONS]));
        }
    }

    /** @return list<array{path: list<int>, kind: string, reason: string}> */
    public function issues(): array
    {
        return $this->issues;
    }

    public function isOnHold(): bool
    {
        return collect($this->issues)->contains('kind', 'invalid');
    }

    public function incompleteCount(): int
    {
        return collect($this->issues)->where('kind', 'incomplete')->count();
    }

    public function hasEvaluableCondition(): bool
    {
        return $this->isEvaluable($this->root);
    }

    public function isEvaluable(FilterGroup|FilterCondition $node): bool
    {
        if ($this->hasIssueAt($node->path)) {
            return false;
        }

        if ($node instanceof FilterCondition) {
            return true;
        }

        foreach ($node->nodes as $child) {
            if ($this->isEvaluable($child)) {
                return true;
            }
        }

        return false;
    }

    public function conditionCount(): int
    {
        return $this->conditionCount;
    }

    /**
     * Refuse a definition that cannot be saved, with the sentence of its first problem.
     *
     * @throws ValidationException
     */
    public function ensureSavable(string $key = 'definition'): void
    {
        if ($this->conditionCount === 0) {
            throw SmartListDefinitionIsNotSavable::because($key, [['path' => [], 'kind' => 'incomplete', 'reason' => __('Add at least one condition.')]]);
        }

        if ($this->issues !== []) {
            throw SmartListDefinitionIsNotSavable::because($key, $this->issues);
        }
    }

    /** Whether the definition can be saved: at least one condition, and nothing to correct. */
    public function isSavable(): bool
    {
        return $this->conditionCount > 0 && $this->issues === [];
    }

    /**
     * Whether a condition or a group has a problem, so a query leaves it out.
     *
     * @param  list<int>  $path
     */
    public function hasIssueAt(array $path): bool
    {
        return collect($this->issues)->contains(fn (array $issue): bool => $issue['path'] === $path);
    }

    public function criterion(FilterCriterionEnum $criterion): ?FilterCriterion
    {
        $key = $criterion->value;

        if (array_key_exists($key, $this->criteria)) {
            return $this->criteria[$key];
        }

        $implementation = match ($criterion) {
            FilterCriterionEnum::Field => new TemplateFieldCriterion,
            FilterCriterionEnum::Group => FlagState::isOn('groups', $this->scope->vault->account) ? new GroupCriterion : null,
            FilterCriterionEnum::Category => new ContactCategoryCriterion,
            FilterCriterionEnum::Relationship => new RelationshipCriterion,
            FilterCriterionEnum::LifeEvent => new LifeEventCriterion,
            default => new ContactPropertyCriterion,
        };

        if ($implementation === null) {
            return null;
        }

        return $this->criteria[$key] = $implementation;
    }

    /**
     * @param  array<array-key, mixed>  $node
     * @param  list<int>  $path
     */
    private function readGroup(array $node, array $path, int $depth): FilterGroup
    {
        $match = FilterMatchEnum::tryFrom((string) ($node['match'] ?? 'all')) ?? FilterMatchEnum::All;
        $children = is_array($node['conditions'] ?? null) ? array_values($node['conditions']) : [];

        if (! FilterMatchEnum::tryFrom((string) ($node['match'] ?? 'all'))) {
            $this->report($path, 'invalid', __('A group matches all or any of its conditions, nothing else.'));
        }

        if ($depth > self::MAXIMUM_DEPTH) {
            $this->report($path, 'invalid', __('Groups can be nested at most :maximum levels deep.', ['maximum' => self::MAXIMUM_DEPTH]));

            return new FilterGroup(match: $match, nodes: [], path: $path);
        }

        if ($children === [] && $path !== []) {
            $this->report($path, 'incomplete', __('Add a condition to this group, or remove it.'));
        }

        $nodes = [];

        foreach ($children as $index => $child) {
            $childPath = [...$path, $index];
            $child = is_array($child) ? $child : [];

            $nodes[] = array_key_exists('match', $child) || array_key_exists('conditions', $child)
                ? $this->readGroup($child, $childPath, $depth + 1)
                : $this->readCondition($child, $childPath);
        }

        return new FilterGroup(match: $match, nodes: $nodes, path: $path);
    }

    /**
     * @param  array<array-key, mixed>  $node
     * @param  list<int>  $path
     */
    private function readCondition(array $node, array $path): FilterCondition
    {
        $this->conditionCount++;

        $criterionName = $node['criterion'] ?? null;
        $operatorName = $node['operator'] ?? null;
        $criterion = is_string($criterionName) ? FilterCriterionEnum::tryFrom($criterionName) : null;
        $operator = is_string($operatorName) ? FilterOperatorEnum::tryFrom($operatorName) : null;
        $rawFields = is_array($node['fields'] ?? null) ? array_values($node['fields']) : [];
        $fields = array_values(array_filter(array_map(FieldIdentity::fromArray(...), $rawFields)));

        $condition = new FilterCondition(
            criterion: $criterion ?? FilterCriterionEnum::Name,
            operator: $operator,
            value: $node['value'] ?? null,
            fields: $fields,
            parameters: is_array($node['parameters'] ?? null) ? array_filter($node['parameters'], fn (mixed $parameter): bool => $parameter !== null && $parameter !== '') : [],
            path: $path,
        );

        if ($criterionName === null || $criterionName === '') {
            $this->report($path, 'incomplete', __('Choose what this condition asks about.'));

            return $condition;
        }

        $implementation = $criterion === null ? null : $this->criterion($criterion);

        if ($implementation === null) {
            $this->report($path, 'invalid', __('This condition asks about something Monica does not offer.'));

            return $condition;
        }

        if (count($fields) !== count($rawFields)) {
            $this->report($path, 'invalid', __('A field this condition names is not one Monica knows.'));

            return $condition;
        }

        if (count($fields) > self::MAXIMUM_FIELDS) {
            $this->report($path, 'invalid', __('A condition can name at most :maximum fields.', ['maximum' => self::MAXIMUM_FIELDS]));

            return $condition;
        }

        if (! $this->scope->reachesSensitiveFields && $implementation instanceof TemplateFieldCriterion
            && $implementation->readsSensitiveField($condition, $this->scope)) {
            $this->accessDenied = true;
            $this->report($path, 'invalid', __('This condition reads a sensitive field, which this connection may not reach.'));

            return $condition;
        }

        $reason = $implementation->incompleteReason($condition, $this->scope);

        if ($reason !== null) {
            $this->report($path, 'incomplete', $reason);

            return $condition;
        }

        if ($operatorName === null || $operatorName === '') {
            $this->report($path, 'incomplete', __('Choose how to compare.'));

            return $condition;
        }

        if ($operator === null || ! in_array($operator, $implementation->operators($condition, $this->scope), true)) {
            $this->report($path, 'invalid', __('This comparison is not offered for what the condition asks about.'));

            return $condition;
        }

        $valueProblem = $this->valueProblem($implementation->valueKind($condition, $operator, $this->scope), $condition->value);

        if ($valueProblem !== null) {
            $this->report($path, $valueProblem[0], $valueProblem[1]);

            return $condition;
        }

        $reason = $implementation->invalidReason($condition, $this->scope);

        if ($reason !== null) {
            $this->report($path, 'invalid', $reason);
        }

        return $condition;
    }

    /** @return array{0: string, 1: string}|null */
    private function valueProblem(FilterValueEnum $kind, mixed $value): ?array
    {
        $missing = ['incomplete', __('Fill in the value to compare with.')];
        $wrong = ['invalid', __('This value does not fit the comparison.')];

        if ($kind === FilterValueEnum::None) {
            return null;
        }

        if ($value === null || $value === [] || (is_string($value) && mb_trim($value) === '')) {
            return $missing;
        }

        if (in_array($kind, [FilterValueEnum::NumberRange, FilterValueEnum::DateRange], true)
            && is_array($value) && array_is_list($value) && count($value) <= 2
            && (count($value) < 2 || in_array(null, $value, true) || in_array('', $value, true))) {
            return $missing;
        }

        $fits = match ($kind) {
            FilterValueEnum::Text => is_string($value) && mb_strlen($value) <= 255,
            FilterValueEnum::Number => is_numeric($value),
            FilterValueEnum::NumberRange => is_array($value) && count($value) === 2 && is_numeric($value[0] ?? null) && is_numeric($value[1] ?? null),
            FilterValueEnum::Date => self::isDate($value),
            FilterValueEnum::DateRange => is_array($value) && count($value) === 2 && self::isDate($value[0] ?? null) && self::isDate($value[1] ?? null) && $value[0] <= $value[1],
            FilterValueEnum::Month => is_numeric($value) && (int) $value >= 1 && (int) $value <= 12,
            FilterValueEnum::Duration => is_array($value)
                && is_numeric($value['amount'] ?? null)
                && (int) $value['amount'] >= 1
                && (int) $value['amount'] <= self::MAXIMUM_DURATION
                && in_array($value['unit'] ?? null, FilterDates::UNITS, true),
            FilterValueEnum::Item, FilterValueEnum::Record => is_string($value) || is_int($value),
            FilterValueEnum::Items => is_array($value) && array_is_list($value) && count($value) <= self::MAXIMUM_ITEMS
                && collect($value)->every(fn (mixed $item): bool => is_string($item) || is_int($item)),
        };

        return $fits ? null : $wrong;
    }

    private static function isDate(mixed $value): bool
    {
        if (! is_string($value) || preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) !== 1) {
            return false;
        }

        $date = CarbonImmutable::createFromFormat('!Y-m-d', $value);

        return $date !== null && $date->toDateString() === $value;
    }

    /** @param  list<int>  $path */
    private function report(array $path, string $kind, string $reason): void
    {
        $this->issues[] = ['path' => $path, 'kind' => $kind, 'reason' => $reason];
    }
}
