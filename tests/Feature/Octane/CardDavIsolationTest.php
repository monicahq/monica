<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Octane;

use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Concerns\RunsRequestsOnOneWorker;
use Tests\TestCase;

final class CardDavIsolationTest extends TestCase
{
    use RefreshDatabase;
    use RunsRequestsOnOneWorker;

    #[Test]
    public function it_hands_each_person_only_their_own_address_books(): void
    {
        $oscar = User::factory()->create();
        $kevin = User::factory()->create();
        $oscarVault = Vault::factory()->create(['account_id' => $oscar->account_id]);
        $kevinVault = Vault::factory()->create(['account_id' => $kevin->account_id]);

        $this->onWorker($this->addressBooksOf($oscar))->assertStatus(207)
            ->assertSee($oscarVault->uuid, escape: false)->assertDontSee($kevinVault->uuid, escape: false);

        $this->onWorker($this->addressBooksOf($kevin))->assertStatus(207)
            ->assertSee($kevinVault->uuid, escape: false)->assertDontSee($oscarVault->uuid, escape: false);
    }

    private function addressBooksOf(User $user): Request
    {
        $key = $user->createToken('Phone')->plainTextToken;

        return Request::create("dav/addressbooks/{$user->email}/", 'PROPFIND', server: [
            'HTTP_AUTHORIZATION' => 'Basic '.base64_encode("{$user->email}:{$key}"),
            'HTTP_DEPTH' => '1',
            'CONTENT_TYPE' => 'application/xml',
        ]);
    }
}
