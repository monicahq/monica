<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Welcome;

use App\Models\User;
use App\ViewModels\Welcome\WelcomeViewModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class WelcomeViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_greets_somebody_by_the_first_word_of_their_first_name(): void
    {
        $user = User::factory()->create(['first_name' => 'Michael Gary', 'last_name' => 'Scott']);

        $greeting = new WelcomeViewModel(user: $user)->greeting();

        $this->assertStringContainsString('Michael', $greeting);
        $this->assertStringNotContainsString('Gary', $greeting);
    }
}
