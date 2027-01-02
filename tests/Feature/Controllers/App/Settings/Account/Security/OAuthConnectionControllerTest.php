<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Settings\Account\Security;

use App\Models\OAuthConnection;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class OAuthConnectionControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_disconnects_an_app(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $connection = OAuthConnection::factory()->create(['user_id' => $user->id, 'label' => 'Pixel 9']);

        $response = $this->withConfirmedPassword()->actingAs($user)
            ->delete(route('settings.oauthConnections.destroy', $connection->id));

        $response->assertRedirect(route('settings.security.index').'#connected-apps');
        $response->assertSessionHas('status', 'Pixel 9 is disconnected.');
        $this->assertInstanceOf(CarbonImmutable::class, $connection->refresh()->ended_at);
    }

    #[Test]
    public function it_does_not_find_the_connection_of_somebody_else(): void
    {
        $connection = OAuthConnection::factory()->create();

        $this->withConfirmedPassword()->actingAs(User::factory()->create())
            ->delete(route('settings.oauthConnections.destroy', $connection->id))
            ->assertNotFound();

        $this->assertNull($connection->refresh()->ended_at);
    }

    #[Test]
    public function it_does_not_find_a_connection_already_ended(): void
    {
        $user = User::factory()->create();
        $connection = OAuthConnection::factory()->ended()->create(['user_id' => $user->id]);

        $this->withConfirmedPassword()->actingAs($user)
            ->delete(route('settings.oauthConnections.destroy', $connection->id))
            ->assertNotFound();
    }
}
