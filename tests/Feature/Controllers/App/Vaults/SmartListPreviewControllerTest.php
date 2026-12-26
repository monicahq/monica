<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Vaults;

use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SmartListPreviewControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_previews_the_conditions_being_written(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $this->actingAs($user)->post(route('smartLists.preview.show', $vault), [
            '_method' => 'QUERY',
            'template_scope' => 'all',
            'definition' => '{"match":"all","conditions":[{"criterion":"favourite","operator":"is_true"},{"criterion":"name","operator":null}]}',
        ])
            ->assertOk()
            ->assertSee('id="smart-list-preview"', false);
    }

    #[Test]
    public function it_refuses_a_definition_that_is_not_json(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->actingAs($user)->get(route('smartLists.preview.show', ['vault' => $vault, 'template_scope' => 'all', 'definition' => 'beets']))
            ->assertSessionHasErrors('definition');
    }
}
