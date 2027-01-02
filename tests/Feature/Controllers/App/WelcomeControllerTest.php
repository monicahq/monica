<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App;

use App\Actions\CreateAccount;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class WelcomeControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_greets_somebody_who_has_just_arrived(): void
    {
        $user = User::factory()->notWelcomed()->create(['first_name' => 'Pam', 'last_name' => 'Beesly']);

        $this->actingAs($user)->get(route('welcome.index'))
            ->assertStatus(200)
            ->assertSee('action="'.route('welcome.update').'"', false);
    }

    #[Test]
    public function it_still_opens_for_somebody_who_was_welcomed_before(): void
    {
        $user = User::factory()->create(['first_name' => 'Jim', 'last_name' => 'Halpert']);

        $this->actingAs($user)->get(route('welcome.index'))
            ->assertStatus(200);
    }

    #[Test]
    public function it_marks_somebody_as_welcomed_and_sends_them_home(): void
    {
        $user = User::factory()->notWelcomed()->create();

        $this->actingAs($user)->put(route('welcome.update'))
            ->assertRedirect(route('home.index'));

        $this->assertNotNull($user->refresh()->welcomed_at);
    }

    #[Test]
    public function it_leads_a_new_account_to_the_dashboard_of_its_vault(): void
    {
        $user = new CreateAccount(firstName: 'Pam', lastName: 'Beesly', email: 'pam.beesly@dundermifflin.com')->execute();
        $user->markEmailAsVerified();

        $this->actingAs($user)
            ->followingRedirects()
            ->put(route('welcome.update'))
            ->assertOk()
            ->assertViewIs('app.vaults.show')
            ->assertSee('0 of 8 completed');
    }
}
