<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\EnableTwoFactorAuthentication;
use App\Models\SecurityKey;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class EnableTwoFactorAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_writes_down_a_secret_and_draws_the_square_for_it(): void
    {
        $user = User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        $enrolment = new EnableTwoFactorAuthentication(user: $user)->execute();

        $this->assertNotEmpty($enrolment['secret']);
        $this->assertEquals($enrolment['secret'], $user->refresh()->two_factor_secret);

        $this->assertStringStartsWith('<svg', $enrolment['qrCode']);
        $this->assertStringNotContainsString('<?xml', $enrolment['qrCode']);
    }

    #[Test]
    public function it_leaves_the_account_unprotected_until_the_code_is_confirmed(): void
    {
        $user = User::factory()->create();

        new EnableTwoFactorAuthentication(user: $user)->execute();

        $user->refresh();

        $this->assertNull($user->two_factor_confirmed_at);
        $this->assertNull($user->two_factor_recovery_codes);
        $this->assertFalse($user->usesTwoFactorAuthentication());
    }

    #[Test]
    public function it_mints_a_new_secret_every_time_until_one_is_confirmed(): void
    {
        $user = User::factory()->create();

        $first = new EnableTwoFactorAuthentication(user: $user)->execute();
        $second = new EnableTwoFactorAuthentication(user: $user)->execute();

        $this->assertNotEquals($first['secret'], $second['secret']);
        $this->assertEquals($second['secret'], $user->refresh()->two_factor_secret);
    }

    #[Test]
    public function it_leaves_a_confirmed_app_untouched(): void
    {
        $user = User::factory()->twoFactor(secret: 'DWIGHTSCHRUTEBEETS')->create([
            'two_factor_confirmed_at' => '2026-10-01 09:00:00',
        ]);

        $enrolment = new EnableTwoFactorAuthentication(user: $user)->execute();

        $user->refresh();

        $this->assertNull($enrolment);
        $this->assertEquals('DWIGHTSCHRUTEBEETS', $user->two_factor_secret);
        $this->assertEquals('2026-10-01 09:00:00', $user->two_factor_confirmed_at->toDateTimeString());
        $this->assertEquals(['scranton-1', 'scranton-2'], $user->two_factor_recovery_codes);
    }

    #[Test]
    public function it_keeps_the_recovery_codes_while_a_security_key_stands(): void
    {
        $user = User::factory()->create(['two_factor_recovery_codes' => ['scranton-1', 'scranton-2']]);
        SecurityKey::factory()->for($user)->create();

        new EnableTwoFactorAuthentication(user: $user)->execute();

        $this->assertEquals(['scranton-1', 'scranton-2'], $user->refresh()->two_factor_recovery_codes);
    }
}
