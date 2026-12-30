<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Settings\Account\Security;

use App\Models\IntegrationCall;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Pennant\Feature;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class IntegrationCallControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_shows_the_integration_activity(): void
    {
        $jim = User::factory()->create();

        IntegrationCall::factory()->overRest()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id]);

        $this->actingAs($jim)
            ->get(route('settings.integrationCalls.index'))
            ->assertOk()
            ->assertSee('Integration activity')
            ->assertSee('api.v1.contacts.show');
    }

    #[Test]
    public function it_narrows_the_activity_and_keeps_the_filters_across_pages(): void
    {
        $jim = User::factory()->create();

        IntegrationCall::factory()->count(11)->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'operation_name' => 'list-vaults']);
        IntegrationCall::factory()->overRest()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id]);

        $this->actingAs($jim)
            ->get(route('settings.integrationCalls.index', ['protocol' => 'mcp', 'operation_name' => 'list-vaults', 'size' => 10]))
            ->assertOk()
            ->assertSee('operation_name=list-vaults', false)
            ->assertSee('page=2', false);
    }

    #[Test]
    public function it_refuses_a_filter_it_does_not_know(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('settings.integrationCalls.index', ['period' => 'forever', 'protocol' => 'fax', 'connection' => 'fax:1', 'operation' => 'shred', 'result' => 'lost']))
            ->assertSessionHasErrors(['period', 'protocol', 'connection', 'operation', 'result']);
    }

    #[Test]
    public function it_stays_open_when_the_mcp_server_is_switched_off_for_the_account(): void
    {
        $jim = User::factory()->create();
        $jim->account->features()->deactivate('mcp-server');
        Feature::flushCache();

        $this->actingAs($jim)->get(route('settings.integrationCalls.index'))->assertOk();
        $this->actingAs($jim)->get(route('settings.security.index'))->assertSee(route('settings.integrationCalls.index'));
    }

    #[Test]
    public function it_sends_the_old_address_of_the_mcp_history_to_the_mcp_activity(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/settings/account/security/mcp-history')
            ->assertRedirect(route('settings.integrationCalls.index', ['protocol' => 'mcp']));
    }

    #[Test]
    public function it_sends_the_old_address_of_the_mcp_history_to_the_whole_activity_when_the_mcp_server_is_switched_off(): void
    {
        $jim = User::factory()->create();
        $jim->account->features()->deactivate('mcp-server');
        Feature::flushCache();

        $this->actingAs($jim)
            ->get('/settings/account/security/mcp-history')
            ->assertRedirect(route('settings.integrationCalls.index'));
    }
}
