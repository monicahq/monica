<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Octane;

use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\Fixtures\Concerns\RunsRequestsOnOneWorker;
use Tests\TestCase;

final class FailedRequestIsolationTest extends TestCase
{
    use RefreshDatabase;
    use RunsRequestsOnOneWorker;

    #[Test]
    public function it_starts_clean_after_a_request_that_failed_halfway(): void
    {
        $jim = User::factory()->create();
        $levelBefore = DB::transactionLevel();
        Route::middleware(['web', 'auth'])->get('jello', function () use ($jim): void {
            App::setLocale('fr_FR');
            DB::transaction(function () use ($jim): never {
                Vault::factory()->create(['account_id' => $jim->account_id, 'name' => 'Stapler in jello']);

                throw new RuntimeException('The stapler is in the jello.');
            });
        });

        $this->onWorker($this->pageRequest($jim, 'jello'))->assertInternalServerError();

        $this->assertSame($levelBefore, DB::transactionLevel());
        $this->assertDatabaseMissing('vaults', ['account_id' => $jim->account_id]);
        $this->onWorker($this->pageRequest(null, route('auth.login.new')))->assertOk()->assertSee('lang="en-US"', escape: false);
    }
}
