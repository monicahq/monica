<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Components;

use App\Models\User;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TimestampTest extends TestCase
{
    #[Test]
    public function it_spells_the_moment_out_in_the_time_zone_of_the_reader(): void
    {
        $this->actingAs(User::factory()->make(['account_id' => 1, 'timezone' => 'America/New_York']));

        $this->blade('<x-timestamp :at="$at">two days ago</x-timestamp>', ['at' => Carbon::parse('2026-03-06 02:30:00', 'UTC')])
            ->assertSee('datetime="2026-03-06T02:30:00+00:00"', escape: false)
            ->assertSee('title="Thu, Mar 5, 2026 9:30 PM"', escape: false);
    }

    #[Test]
    public function it_writes_the_moment_for_a_machine_and_spells_it_out_for_a_reader(): void
    {
        $at = Carbon::parse('2026-03-05 14:30:00');

        $this->blade('<x-timestamp :at="$at">two days ago</x-timestamp>', ['at' => $at])
            ->assertSee('datetime="'.$at->toIso8601String().'"', escape: false)
            ->assertSee('title="'.$at->toDayDateTimeString().'"', escape: false)
            ->assertSee('two days ago', escape: false);
    }
}
