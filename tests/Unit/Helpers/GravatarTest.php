<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\Gravatar;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class GravatarTest extends TestCase
{
    #[Test]
    public function it_asks_for_the_hash_of_the_trimmed_lowercased_address_and_never_for_a_placeholder(): void
    {
        Http::fake(['gravatar.com/*' => Http::response('jim-face', 200, ['Content-Type' => 'image/jpeg'])]);

        $picture = Gravatar::picture('  Jim.Halpert@Dunder-Mifflin.com ');

        $this->assertSame(['body' => 'jim-face', 'type' => 'image/jpeg'], $picture);

        $hash = hash('sha256', 'jim.halpert@dunder-mifflin.com');

        Http::assertSent(fn (Request $request): bool => str_starts_with($request->url(), "https://gravatar.com/avatar/{$hash}?")
            && $request['d'] === '404'
            && ! str_contains($request->url(), 'halpert'));
    }

    #[Test]
    public function it_remembers_a_picture_for_a_week_and_an_absence_for_a_day(): void
    {
        Http::fake([
            'gravatar.com/avatar/'.hash('sha256', 'jim@dundermifflin.com').'*' => Http::response('jim-face', 200, ['Content-Type' => 'image/png']),
            'gravatar.com/*' => Http::response('', 404),
        ]);

        Gravatar::picture('jim@dundermifflin.com');
        Gravatar::picture('dwight@dundermifflin.com');

        $this->travel(2)->days();

        $this->assertSame(['body' => 'jim-face', 'type' => 'image/png'], Gravatar::picture('jim@dundermifflin.com'));
        $this->assertNull(Gravatar::picture('dwight@dundermifflin.com'));

        Http::assertSentCount(3);

        $this->travel(6)->days();

        Gravatar::picture('jim@dundermifflin.com');

        Http::assertSentCount(4);
    }

    #[Test]
    public function it_remembers_nothing_when_gravatar_cannot_be_reached(): void
    {
        Http::fake(['gravatar.com/*' => Http::failedConnection()]);

        $this->assertNull(Gravatar::picture('michael@dundermifflin.com'));
        $this->assertFalse(Cache::has('gravatar:'.hash('sha256', 'michael@dundermifflin.com')));
    }

    #[Test]
    public function it_remembers_nothing_when_gravatar_fails(): void
    {
        Http::fake(['gravatar.com/*' => Http::response('', 503)]);

        $this->assertNull(Gravatar::picture('michael@dundermifflin.com'));
        $this->assertNull(Gravatar::picture('michael@dundermifflin.com'));

        Http::assertSentCount(2);
    }
}
