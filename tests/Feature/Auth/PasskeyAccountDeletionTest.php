<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Auth;

use App\Actions\DestroyAccount;
use App\Models\Passkey;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PasskeyAccountDeletionTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function deleting_an_account_leaves_no_passkey_behind(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $passkey = Passkey::factory()->create(['user_id' => $user->id]);

        new DestroyAccount(account: $user->account)->execute();

        $this->assertModelMissing($passkey);
        $this->assertDatabaseCount('passkeys', 0);
    }
}
