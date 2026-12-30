<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Components;

use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TimestampTest extends TestCase
{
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
