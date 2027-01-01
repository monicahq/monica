<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

enum ReminderOccurrenceCancelledReasonEnum: string
{
    case RuleDeleted = 'rule_deleted';
    case RecordArchived = 'record_archived';
    case RecordDeleted = 'record_deleted';
    case FieldRemoved = 'field_removed';
    case ValueCleared = 'value_cleared';
    case SourceChanged = 'source_changed';
    case RuleChanged = 'rule_changed';
    case ContactDeceased = 'contact_deceased';
    case CalendarNotSupported = 'calendar_not_supported';
    case TaskClosed = 'task_closed';

    public function isReversible(): bool
    {
        return in_array($this, [
            self::RuleDeleted,
            self::RecordArchived,
            self::RecordDeleted,
            self::FieldRemoved,
            self::ContactDeceased,
            self::TaskClosed,
        ], true);
    }

    public static function forInactiveReason(ReminderInactiveReasonEnum $reason): self
    {
        return match ($reason) {
            ReminderInactiveReasonEnum::ValueCleared => self::ValueCleared,
            ReminderInactiveReasonEnum::RecordArchived => self::RecordArchived,
            ReminderInactiveReasonEnum::RecordDeleted => self::RecordDeleted,
            ReminderInactiveReasonEnum::FieldRemoved => self::FieldRemoved,
            ReminderInactiveReasonEnum::ContactDeceased => self::ContactDeceased,
            ReminderInactiveReasonEnum::CalendarNotSupported => self::CalendarNotSupported,
            ReminderInactiveReasonEnum::TaskClosed => self::TaskClosed,
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
