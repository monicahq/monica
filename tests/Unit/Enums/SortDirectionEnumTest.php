<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Enums;

use App\Enums\SortDirectionEnum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SortDirectionEnumTest extends TestCase
{
    #[Test]
    public function it_reads_a_direction_somebody_asked_for(): void
    {
        $this->assertSame(SortDirectionEnum::Descending, SortDirectionEnum::fromValueOrAscending('desc'));
        $this->assertSame(SortDirectionEnum::Ascending, SortDirectionEnum::fromValueOrAscending('asc'));
    }

    #[Test]
    public function it_runs_upwards_when_nobody_asked_for_a_direction(): void
    {
        $this->assertSame(SortDirectionEnum::Ascending, SortDirectionEnum::fromValueOrAscending(null));
        $this->assertSame(SortDirectionEnum::Ascending, SortDirectionEnum::fromValueOrAscending(''));
        $this->assertSame(SortDirectionEnum::Ascending, SortDirectionEnum::fromValueOrAscending('sideways'));
    }
}
