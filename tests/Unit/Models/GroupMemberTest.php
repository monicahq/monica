<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Models;

use App\Models\GroupMember;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class GroupMemberTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_is_current_until_the_contact_leaves(): void
    {
        $this->assertTrue(GroupMember::factory()->create()->isCurrent());
        $this->assertFalse(GroupMember::factory()->former()->create()->isCurrent());
    }
}
