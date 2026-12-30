<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Models;

use App\Models\File;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class FileTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_is_written_under_the_account_and_then_the_vault(): void
    {
        $this->assertSame('accounts/12', File::directoryFor(12, null));
        $this->assertSame('accounts/12/vaults/7', File::directoryFor(12, 7));
    }

    #[Test]
    public function it_is_an_orphan_when_nothing_points_at_it(): void
    {
        $orphan = File::factory()->create();
        $used = File::factory()->used()->create();

        $this->assertTrue($orphan->isOrphan());
        $this->assertFalse($used->isOrphan());
    }
}
