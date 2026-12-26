<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\RefreshToken;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class OAuthTokenPurgeTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_purges_a_refresh_token_once_it_has_expired_too(): void
    {
        $token = $this->oauthTokenFor(
            user: User::factory()->create(),
            expiresAt: now()->subDays(40)->toImmutable(),
            refreshExpiresAt: now()->subDays(10)->toImmutable(),
        );

        $this->artisan('passport:purge')->assertSuccessful();

        $this->assertFalse(RefreshToken::query()->where('access_token_id', $token->id)->exists());
    }
}
