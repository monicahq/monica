<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Enums;

use App\Enums\KeepInTouchLaneEnum;
use App\Enums\RhythmFrequencyEnum;
use App\Enums\RhythmUnitEnum;
use App\Models\ContactRhythm;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class KeepInTouchLaneEnumTest extends TestCase
{
    #[Test]
    public function it_puts_somebody_without_a_rhythm_in_not_decided_yet(): void
    {
        $this->assertSame(KeepInTouchLaneEnum::Undecided, KeepInTouchLaneEnum::fromRhythm(null));
    }

    #[Test]
    public function it_puts_somebody_in_the_lane_of_their_rhythm(): void
    {
        $monthly = (new ContactRhythm)->forceFill(['interval_count' => 1, 'interval_unit' => RhythmUnitEnum::Month]);
        $tenDays = (new ContactRhythm)->forceFill(['interval_count' => 10, 'interval_unit' => RhythmUnitEnum::Day]);

        $this->assertSame(KeepInTouchLaneEnum::Monthly, KeepInTouchLaneEnum::fromRhythm($monthly));
        $this->assertSame(KeepInTouchLaneEnum::Days, KeepInTouchLaneEnum::fromRhythm($tenDays));
    }

    #[Test]
    public function it_maps_a_rhythm_lane_to_its_frequency_and_not_decided_yet_to_none(): void
    {
        $this->assertSame(RhythmFrequencyEnum::HalfYearly, KeepInTouchLaneEnum::HalfYearly->frequency());
        $this->assertNull(KeepInTouchLaneEnum::Undecided->frequency());
    }

    #[Test]
    public function it_refuses_cards_only_in_another_rhythm(): void
    {
        $refusing = array_filter(KeepInTouchLaneEnum::cases(), fn (KeepInTouchLaneEnum $lane): bool => ! $lane->acceptsCards());

        $this->assertSame([KeepInTouchLaneEnum::Days], array_values($refusing));
    }
}
