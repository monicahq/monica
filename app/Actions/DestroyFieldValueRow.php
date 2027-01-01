<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\ReminderInactiveReasonEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\NotEnoughRepetitions;
use App\Jobs\LogUserAction;
use App\Models\FieldValue;
use App\Models\FieldValueRow;
use App\Models\Reminder;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

/**
 * Remove one repetition of a repeater, and what was filled in on it. A reminder reading a date of the
 * repetition is switched off, as it is when that date is cleared on its own.
 */
class DestroyFieldValueRow
{
    use ReleasesValueListItems;

    private string $label;

    public function __construct(
        private readonly User $user,
        private readonly FieldValueRow $row,
        private readonly bool $writesToTheJournal = true,
    ) {}

    public function execute(): void
    {
        $this->validate();
        $this->destroy();
        $this->row->valuable?->searchable();
        $this->log();
    }

    private function validate(): void
    {
        if ($this->row->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This repetition is in another account.');
        }

        $field = $this->row->field;
        $count = $this->siblings()->count();

        if ($field->repeat_min !== null && $count <= $field->repeat_min) {
            throw new NotEnoughRepetitions("This field asks for at least {$field->repeat_min} repetitions.");
        }
    }

    private function destroy(): void
    {
        $this->label = $this->row->field->label;

        DB::transaction(function (): void {
            $this->letGoOfTheFiles();
            $this->silenceTheReminders();
            $this->releaseTheChoicesOf(FieldValue::query()->where('field_value_row_id', $this->row->id));

            FieldValue::query()->where('field_value_row_id', $this->row->id)->delete();

            $this->row->delete();

            $this->closeTheGap();
        });
    }

    private function letGoOfTheFiles(): void
    {
        FieldValue::query()
            ->where('field_value_row_id', $this->row->id)
            ->whereNotNull('value_file_id')
            ->with('file')
            ->get()
            ->each(function (FieldValue $value): void {
                if ($value->file !== null) {
                    new DetachFile(user: $this->user, file: $value->file)->execute();
                }
            });
    }

    private function silenceTheReminders(): void
    {
        Reminder::query()
            ->whereIn('field_value_id', FieldValue::query()->where('field_value_row_id', $this->row->id)->select('id'))
            ->where('is_active', true)
            ->get()
            ->each(fn (Reminder $rule): int => new DeactivateReminders(
                user: $this->user,
                subject: $rule,
                reason: ReminderInactiveReasonEnum::ValueCleared,
                writesToLog: $this->writesToTheJournal,
            )->execute());
    }

    private function closeTheGap(): void
    {
        $this->siblings()
            ->orderBy('position')
            ->get()
            ->each(function (FieldValueRow $row, int $index): void {
                $row->position = $index + 1;
                $row->save();
            });
    }

    /** @return Builder<FieldValueRow> */
    private function siblings(): Builder
    {
        return FieldValueRow::query()
            ->where('valuable_type', $this->row->valuable_type)
            ->where('valuable_id', $this->row->valuable_id)
            ->where('field_id', $this->row->field_id);
    }

    private function log(): void
    {
        if (! $this->writesToTheJournal) {
            return;
        }

        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::FieldValueRowDeletion,
            vault: $this->row->valuable->vault,
            parameters: ['label' => $this->label, 'name' => $this->row->valuable->name],
            loggable: $this->row,
        );
    }
}
