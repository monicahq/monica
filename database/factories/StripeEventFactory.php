<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Database\Factories;

use App\Models\StripeEvent;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Override;

/** @extends Factory<StripeEvent> */
class StripeEventFactory extends Factory
{
    protected $model = StripeEvent::class;

    /** @return array<string, mixed> */
    #[Override]
    public function definition(): array
    {
        return [
            'stripe_id' => 'evt_'.Str::lower(Str::random(16)),
            'type' => 'invoice.paid',
        ];
    }
}
