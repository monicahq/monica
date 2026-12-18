<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Database\Factories;

use App\Models\FieldValue;
use App\Models\RecurringDateOccurrence;
use Illuminate\Database\Eloquent\Factories\Factory;
use Override;

/** @extends Factory<RecurringDateOccurrence> */
class RecurringDateOccurrenceFactory extends Factory
{
    protected $model = RecurringDateOccurrence::class;

    /** @return array<string, mixed> */
    #[Override]
    public function definition(): array
    {
        return [
            'field_value_id' => FieldValue::factory()->recurringDate(),
            'account_id' => fn (array $attributes): int => FieldValue::query()->findOrFail($attributes['field_value_id'])->account_id,
            'vault_id' => fn (array $attributes): int => FieldValue::query()->findOrFail($attributes['field_value_id'])->vault_id,
            'occurs_on' => '2027-02-20',
        ];
    }
}
