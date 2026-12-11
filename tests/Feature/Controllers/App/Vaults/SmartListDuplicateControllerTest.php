<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Vaults;

use App\Models\SmartList;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SmartListDuplicateControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_copies_a_list_and_opens_the_copy(): void
    {
        Queue::fake();
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id, 'name' => 'Finer things club']);

        $response = $this->actingAs($user)->post(route('smartLists.duplicate.create', ['vault' => $vault, 'smartList' => $smartList]));

        $copy = SmartList::query()->where('name', 'Finer things club (copy)')->firstOrFail();
        $response->assertRedirect(route('smartLists.edit', ['vault' => $vault, 'smartList' => $copy]));
        $response->assertSessionHas('status', 'The smart list is copied. Rename the copy and change what you need.');
    }
}
