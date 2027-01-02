<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Models;

use App\Models\SupportMessage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SupportMessageTest extends TestCase
{
    #[Test]
    public function it_tells_a_message_of_the_user_from_one_of_the_support_team(): void
    {
        $this->assertFalse(SupportMessage::factory()->make(['support_request_id' => 1])->isFromSupportTeam());
        $this->assertTrue(SupportMessage::factory()->reply()->make(['support_request_id' => 1])->isFromSupportTeam());
        $this->assertTrue(SupportMessage::factory()->note()->make(['support_request_id' => 1])->isFromSupportTeam());
    }
}
