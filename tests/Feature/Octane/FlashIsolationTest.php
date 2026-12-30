<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Octane;

use App\Enums\VaultColourEnum;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Concerns\RunsRequestsOnOneWorker;
use Tests\TestCase;

final class FlashIsolationTest extends TestCase
{
    use RefreshDatabase;
    use RunsRequestsOnOneWorker;

    #[Test]
    public function it_shows_a_status_message_only_to_the_person_it_was_written_for(): void
    {
        $jim = User::factory()->create();
        $dwight = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $jim->account_id]);

        $this->onWorker($this->pageRequest($jim, route('vaults.update', $vault), 'PUT', ['name' => 'Athlead', 'colour' => VaultColourEnum::Blue->value]))->assertRedirect();

        $this->onWorker($this->pageRequest($dwight, route('vaults.index')))->assertOk()->assertDontSee('The vault is saved.');
        $this->onWorker($this->pageRequest($jim, route('vaults.index')))->assertOk()->assertSee('The vault is saved.');
    }

    #[Test]
    public function it_shows_validation_errors_only_to_the_person_who_made_them(): void
    {
        $jim = User::factory()->create();
        $dwight = User::factory()->create();
        $refused = $this->pageRequest($jim, route('vaults.create'), 'POST', ['name' => '']);
        $refused->headers->set('Referer', route('vaults.new'));

        $this->onWorker($refused)->assertRedirect(route('vaults.new'));

        $this->onWorker($this->pageRequest($dwight, route('vaults.new')))->assertOk()->assertDontSee('The name field is required.');
        $this->onWorker($this->pageRequest($jim, route('vaults.new')))->assertOk()->assertSee('The name field is required.');
    }
}
