<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;
use Override;

/**
 * How a condition compares what a contact holds with the value it carries.
 */
enum FilterOperatorEnum: string implements Translatable
{
    case Is = 'is';

    case IsNot = 'is_not';

    case Contains = 'contains';

    case DoesNotContain = 'does_not_contain';

    case StartsWith = 'starts_with';

    case EndsWith = 'ends_with';

    case DomainIs = 'domain_is';

    case Equals = 'equals';

    case DoesNotEqual = 'does_not_equal';

    case GreaterThan = 'greater_than';

    case GreaterThanOrEqual = 'greater_than_or_equal';

    case LessThan = 'less_than';

    case LessThanOrEqual = 'less_than_or_equal';

    case Between = 'between';

    case IsTrue = 'is_true';

    case IsFalse = 'is_false';

    case IsAnyOf = 'is_any_of';

    case IsNoneOf = 'is_none_of';

    case ContainsAny = 'contains_any';

    case ContainsAll = 'contains_all';

    case ContainsNone = 'contains_none';

    case IsLinkedTo = 'is_linked_to';

    case IsNotLinkedTo = 'is_not_linked_to';

    case HasFile = 'has_file';

    case HasNoFile = 'has_no_file';

    case IsEmpty = 'is_empty';

    case IsNotEmpty = 'is_not_empty';

    case ExistsInTemplate = 'exists_in_template';

    case DoesNotExistInTemplate = 'does_not_exist_in_template';

    case HasNoKnownValue = 'has_no_known_value';

    case IsOn = 'is_on';

    case IsBefore = 'is_before';

    case IsAfter = 'is_after';

    case IsBetween = 'is_between';

    case IsInMonth = 'is_in_month';

    case IsToday = 'is_today';

    case IsInThePast = 'is_in_the_past';

    case IsInTheFuture = 'is_in_the_future';

    case WithinTheLast = 'within_the_last';

    case WithinTheNext = 'within_the_next';

    case MoreThanAgo = 'more_than_ago';

    case MoreThanFromNow = 'more_than_from_now';

    case Never = 'never';

    case OccursToday = 'occurs_today';

    case OccursThisMonth = 'occurs_this_month';

    case OccursWithinTheNext = 'occurs_within_the_next';

    case BelongsToAnyOf = 'belongs_to_any_of';

    case BelongsToAllOf = 'belongs_to_all_of';

    case BelongsToNoneOf = 'belongs_to_none_of';

    case HasAny = 'has_any';

    case HasNone = 'has_none';

    case HasAnyOf = 'has_any_of';

    case HasAllOf = 'has_all_of';

    case HasNoneOf = 'has_none_of';

    case Has = 'has';

    case DoesNotHave = 'does_not_have';

    public function label(): string
    {
        return match ($this) {
            self::Is => 'is',
            self::IsNot => 'is not',
            self::Contains => 'contains',
            self::DoesNotContain => 'does not contain',
            self::StartsWith => 'starts with',
            self::EndsWith => 'ends with',
            self::DomainIs => 'domain is',
            self::Equals => 'equals',
            self::DoesNotEqual => 'does not equal',
            self::GreaterThan => 'is greater than',
            self::GreaterThanOrEqual => 'is at least',
            self::LessThan => 'is less than',
            self::LessThanOrEqual => 'is at most',
            self::Between => 'is between',
            self::IsTrue => 'is yes',
            self::IsFalse => 'is no',
            self::IsAnyOf => 'is any of',
            self::IsNoneOf => 'is none of',
            self::ContainsAny => 'contains any of',
            self::ContainsAll => 'contains all of',
            self::ContainsNone => 'contains none of',
            self::IsLinkedTo => 'is linked to',
            self::IsNotLinkedTo => 'is not linked to',
            self::HasFile => 'has a file',
            self::HasNoFile => 'has no file',
            self::IsEmpty => 'is empty',
            self::IsNotEmpty => 'is not empty',
            self::ExistsInTemplate => 'exists in their template',
            self::DoesNotExistInTemplate => 'does not exist in their template',
            self::HasNoKnownValue => 'has no known value',
            self::IsOn => 'is on',
            self::IsBefore => 'is before',
            self::IsAfter => 'is after',
            self::IsBetween => 'is between',
            self::IsInMonth => 'is in month',
            self::IsToday => 'is today',
            self::IsInThePast => 'is in the past',
            self::IsInTheFuture => 'is in the future',
            self::WithinTheLast => 'is within the last',
            self::WithinTheNext => 'is within the next',
            self::MoreThanAgo => 'is longer ago than',
            self::MoreThanFromNow => 'is further away than',
            self::Never => 'never happened',
            self::OccursToday => 'occurs today',
            self::OccursThisMonth => 'occurs this month',
            self::OccursWithinTheNext => 'occurs within the next',
            self::BelongsToAnyOf => 'belongs to any of',
            self::BelongsToAllOf => 'belongs to all of',
            self::BelongsToNoneOf => 'belongs to none of',
            self::HasAny => 'has at least one',
            self::HasNone => 'has none',
            self::HasAnyOf => 'has any of',
            self::HasAllOf => 'has all of',
            self::HasNoneOf => 'has none of',
            self::Has => 'has',
            self::DoesNotHave => 'does not have',
        };
    }

    /**
     * Whether the operator asks that a value be absent, so a contact matches only when every value
     * it holds fails the positive comparison and at least one comparable value exists.
     */
    public function isNegative(): bool
    {
        return in_array($this, [
            self::IsNot, self::DoesNotContain, self::DoesNotEqual, self::IsNoneOf,
            self::IsNotLinkedTo,
        ], true);
    }

    /** The comparison a negative operator denies. */
    public function positive(): self
    {
        return match ($this) {
            self::IsNot => self::Is,
            self::DoesNotContain => self::Contains,
            self::DoesNotEqual => self::Equals,
            self::IsNoneOf => self::IsAnyOf,
            self::IsNotLinkedTo => self::IsLinkedTo,
            default => $this,
        };
    }

    /** @return list<string> */
    #[Override]
    public function translationKeys(): array
    {
        return [$this->label()];
    }
}
