<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\RecurringDateOccurrenceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Override;

/**
 * Class RecurringDateOccurrence
 *
 * One Gregorian day a recurring date written in another calendar falls on. The database cannot
 * work such a day out, so the days from the day before the current month began to 400 days
 * ahead are written down, and a smart list filtering on a date reads them like any column.
 * Gregorian dates have no rows: their day is read from the date itself.
 *
 * @property int $id
 * @property int $account_id
 * @property int $vault_id
 * @property int $field_value_id
 * @property CarbonImmutable $occurs_on
 * @property-read Account $account
 * @property-read Vault $vault
 * @property-read FieldValue $fieldValue
 */
#[Fillable([
    'account_id',
    'vault_id',
    'field_value_id',
    'occurs_on',
])]
class RecurringDateOccurrence extends Model
{
    /** @use HasFactory<RecurringDateOccurrenceFactory> */
    use HasFactory;

    public $timestamps = false;

    /**
     * Get the account of the value.
     *
     * @return BelongsTo<Account, $this>
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    /**
     * Get the vault of the value.
     *
     * @return BelongsTo<Vault, $this>
     */
    public function vault(): BelongsTo
    {
        return $this->belongsTo(Vault::class);
    }

    /**
     * Get the recurring date that falls on this day.
     *
     * @return BelongsTo<FieldValue, $this>
     */
    public function fieldValue(): BelongsTo
    {
        return $this->belongsTo(FieldValue::class);
    }

    /** @return array<string, string> */
    #[Override]
    protected function casts(): array
    {
        return [
            'occurs_on' => 'immutable_date',
        ];
    }
}
