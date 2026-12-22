<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Enums;

use App\Enums\ShareLinkExpiryEnum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ShareLinkExpiryEnumTest extends TestCase
{
    #[Test]
    public function it_counts_every_span_from_now(): void
    {
        $this->assertTrue(ShareLinkExpiryEnum::SevenDays->expiresAt()->isSameDay(now()->addDays(7)));
        $this->assertTrue(ShareLinkExpiryEnum::ThirtyDays->expiresAt()->isSameDay(now()->addDays(30)));
        $this->assertTrue(ShareLinkExpiryEnum::ThreeMonths->expiresAt()->isSameDay(now()->addMonths(3)));
    }

    #[Test]
    public function a_link_that_never_stops_has_no_date(): void
    {
        $this->assertNull(ShareLinkExpiryEnum::Never->expiresAt());
    }
}
