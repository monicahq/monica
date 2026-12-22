<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Admin;

use App\Enums\AdministratorActionEnum;
use App\Models\Administrator;
use App\Models\AdministratorLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class AdministratorLogControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_shows_what_administrators_have_done(): void
    {
        $michael = $this->administrator();

        AdministratorLog::factory()->create([
            'user_id' => $michael->id,
            'action' => AdministratorActionEnum::UserDeactivated->value,
            'parameters' => ['name' => 'Todd Packer'],
        ]);

        $response = $this->actingAs($michael)->get(route('admin.logs.index'));

        $response->assertStatus(200);
        $response->assertSee('Michael Scott', escape: false);
        $response->assertSee('Write once', escape: false);
        $response->assertSee('Today', escape: false);
    }

    #[Test]
    public function it_links_the_person_an_entry_names_to_their_account(): void
    {
        $michael = $this->administrator();
        $pam = User::factory()->create(['first_name' => 'Pam', 'last_name' => 'Beesly']);

        AdministratorLog::factory()->create([
            'user_id' => $michael->id,
            'action' => AdministratorActionEnum::FlagActivated->value,
            'parameters' => ['flag' => 'groups', 'name' => 'Pam Beesly'],
            'account_id' => $pam->account_id,
        ]);

        $response = $this->actingAs($michael)->get(route('admin.logs.index'));

        $url = route('admin.accounts.show', ['account' => $pam->account_id]);

        $response->assertSee("href=\"{$url}\"", escape: false);
    }

    #[Test]
    public function it_shows_everything_support_did_to_an_account(): void
    {
        $michael = $this->administrator();
        $todd = User::factory()->create(['first_name' => 'Todd', 'last_name' => 'Packer']);

        $this->actingAs($michael)->delete(route('admin.accounts.activation.destroy', ['account' => $todd->account_id]));
        $this->actingAs($michael)->post(route('admin.accounts.activation.create', ['account' => $todd->account_id]));
        $this->actingAs($michael)->put(route('admin.accounts.storageLimit.update', ['account' => $todd->account_id]), [
            'storage_limit_in_bytes' => 2048,
        ]);
        $this->actingAs($michael)->post(route('admin.accounts.lifetimeAccess.create', ['account' => $todd->account_id]));
        $this->actingAs($michael)->delete(route('admin.accounts.lifetimeAccess.destroy', ['account' => $todd->account_id]));

        $response = $this->actingAs($michael)->get(route('admin.logs.index', ['account' => $todd->account_id]));

        $response->assertSee('Michael Scott', escape: false);
    }

    private function administrator(): User
    {
        $michael = User::factory()->create(['first_name' => 'Michael', 'last_name' => 'Scott']);
        Administrator::factory()->create(['user_id' => $michael->id]);

        return $michael;
    }
}
