<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Database\Factories;

use App\Enums\RhythmUnitEnum;
use App\Models\Contact;
use App\Models\ContactRhythm;
use Illuminate\Database\Eloquent\Factories\Factory;
use Override;

/** @extends Factory<ContactRhythm> */
class ContactRhythmFactory extends Factory
{
    protected $model = ContactRhythm::class;

    /** @return array<string, mixed> */
    #[Override]
    public function definition(): array
    {
        return [
            'contact_id' => Contact::factory(),
            'interval_count' => 1,
            'interval_unit' => RhythmUnitEnum::Month,
            'started_on' => now()->toDateString(),
            'snoozed_until' => null,
        ];
    }

    public function everyDays(int $days): static
    {
        return $this->state(fn (array $attributes): array => [
            'interval_count' => $days,
            'interval_unit' => RhythmUnitEnum::Day,
        ]);
    }

    public function snoozedUntil(string $day): static
    {
        return $this->state(fn (array $attributes): array => [
            'snoozed_until' => $day,
        ]);
    }
}
