<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\StorageSize;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class StorageSizeTest extends TestCase
{
    #[Test]
    public function it_leaves_bytes_as_bytes(): void
    {
        $this->assertSame('0 B', StorageSize::readable(0));
        $this->assertSame('512 B', StorageSize::readable(512));
        $this->assertSame('1023 B', StorageSize::readable(1023));
    }

    #[Test]
    public function it_steps_up_a_unit_at_a_time(): void
    {
        $this->assertSame('1 KB', StorageSize::readable(1024));
        $this->assertSame('1 MB', StorageSize::readable(1024 * 1024));
        $this->assertSame('1 GB', StorageSize::readable(1024 * 1024 * 1024));
        $this->assertSame('1 TB', StorageSize::readable(1024 ** 4));
    }

    #[Test]
    public function it_keeps_one_decimal_once_it_is_past_bytes(): void
    {
        $this->assertSame('1.5 KB', StorageSize::readable(1536));
        $this->assertSame('2.5 MB', StorageSize::readable((int) (2.5 * 1024 * 1024)));
    }

    #[Test]
    public function it_stops_at_terabytes_rather_than_inventing_a_unit(): void
    {
        $this->assertSame('2048 TB', StorageSize::readable(2048 * (1024 ** 4)));
    }
}
