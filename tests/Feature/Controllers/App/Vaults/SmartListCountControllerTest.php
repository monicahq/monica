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
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SmartListCountControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_answers_with_a_count_for_each_list(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $counted = SmartList::factory()->create(['vault_id' => $vault->id]);

        $this->actingAs($user)->get(route('smartLists.counts.index', $vault))
            ->assertOk()
            ->assertSee("id=\"smart-list-count-{$counted->uuid}\"", false);
    }
}
