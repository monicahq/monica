<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Enums;

use App\Enums\SupportRequestStatusEnum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SupportRequestStatusEnumTest extends TestCase
{
    #[Test]
    public function it_words_each_status_for_the_administrators_and_for_the_user(): void
    {
        $this->assertSame('To handle', SupportRequestStatusEnum::ToHandle->administratorLabel());
        $this->assertSame('Waiting for support', SupportRequestStatusEnum::ToHandle->userLabel());
        $this->assertSame('Waiting on the user', SupportRequestStatusEnum::WaitingOnUser->administratorLabel());
        $this->assertSame('Reply from support', SupportRequestStatusEnum::WaitingOnUser->userLabel());
        $this->assertSame('Solved', SupportRequestStatusEnum::Solved->administratorLabel());
        $this->assertSame('Solved', SupportRequestStatusEnum::Solved->userLabel());
    }

    #[Test]
    public function it_offers_both_wordings_for_translation(): void
    {
        $this->assertEquals(
            ['Waiting on the user', 'Reply from support'],
            SupportRequestStatusEnum::WaitingOnUser->translationKeys(),
        );
    }
}
