<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Notifications;

use App\Enums\EmailType;
use App\Models\User;
use App\Notifications\PasswordChanged;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PasswordChangedTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_goes_out_as_an_email(): void
    {
        $angela = User::factory()->create();

        $this->assertEquals(['mail'], new PasswordChanged()->via($angela));
    }

    #[Test]
    public function it_belongs_in_the_journal_as_a_password_that_was_changed(): void
    {
        $this->assertSame(EmailType::PasswordChanged, new PasswordChanged()->emailType());
    }
}
