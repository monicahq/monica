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
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Concerns\RunsRequestsOnOneWorker;
use Tests\TestCase;

final class ReadableAddressIsolationTest extends TestCase
{
    use RefreshDatabase;
    use RunsRequestsOnOneWorker;

    #[Test]
    public function it_reads_the_preference_of_another_account_again_on_the_next_request(): void
    {
        $ryan = User::factory()->create(['uses_readable_addresses' => true]);
        $vault = Vault::factory()->create(['account_id' => $ryan->account_id, 'name' => 'WUPHF']);
        Route::get('vault-address', fn (): string => route('vaults.show', $vault));

        $readable = $this->onWorker($this->pageRequest(null, 'vault-address'))->assertOk()->getContent();

        $ryan->update(['uses_readable_addresses' => false]);
        $plain = $this->onWorker($this->pageRequest(null, 'vault-address'))->assertOk()->getContent();

        $this->assertStringContainsStringIgnoringCase('wuphf', (string) $readable);
        $this->assertStringNotContainsStringIgnoringCase('wuphf', (string) $plain);
    }
}
