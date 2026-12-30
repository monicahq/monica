<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Admin;

use App\Models\Administrator;
use App\Models\User;
use App\ViewModels\Admin\AdministratorsViewModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class AdministratorsViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_lists_everybody_holding_the_capacity(): void
    {
        $michael = User::factory()->create(['first_name' => 'Michael', 'last_name' => 'Scott']);
        $dwight = User::factory()->create(['first_name' => 'Dwight', 'last_name' => 'Schrute']);
        Administrator::factory()->create(['user_id' => $michael->id]);
        Administrator::factory()->create(['user_id' => $dwight->id]);
        User::factory()->create(['first_name' => 'Jim', 'last_name' => 'Halpert']);

        $administrators = new AdministratorsViewModel()->administrators();

        $this->assertCount(2, $administrators);
        $this->assertSame(2, new AdministratorsViewModel()->count());
    }

    #[Test]
    public function it_keeps_somebody_who_cannot_sign_in_in_the_list_so_the_state_is_plain(): void
    {
        $dwight = User::factory()->create(['is_active' => false]);
        Administrator::factory()->create(['user_id' => $dwight->id]);

        $administrator = new AdministratorsViewModel()->administrators()->first();

        $this->assertFalse($administrator->user->is_active);
        $this->assertFalse($administrator->user->isAdministrator());
    }

    #[Test]
    public function it_knows_when_there_is_only_one_left(): void
    {
        Administrator::factory()->create();

        $this->assertTrue(new AdministratorsViewModel()->isTheLastOne());

        Administrator::factory()->create();

        $this->assertFalse(new AdministratorsViewModel()->isTheLastOne());
    }
}
