<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\AccessTokenId;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class AccessTokenIdTest extends TestCase
{
    #[Test]
    public function it_reads_the_id_of_an_access_token(): void
    {
        $this->assertSame('pretzel-day', AccessTokenId::of($this->accessTokenWithId('pretzel-day')));
    }

    #[Test]
    public function it_reads_nothing_from_what_is_not_a_token(): void
    {
        $this->assertNull(AccessTokenId::of(''));
        $this->assertNull(AccessTokenId::of('jello-stapler'));
        $this->assertNull(AccessTokenId::of('a.b.c'));
    }

    #[Test]
    public function it_reads_nothing_from_a_token_without_an_id(): void
    {
        $payload = rtrim(strtr(base64_encode((string) json_encode(['sub' => '1'])), '+/', '-_'), '=');

        $this->assertNull(AccessTokenId::of("header.{$payload}.signature"));
    }
}
