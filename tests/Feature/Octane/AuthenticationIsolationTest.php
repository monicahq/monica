<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Octane;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Concerns\RunsRequestsOnOneWorker;
use Tests\TestCase;

final class AuthenticationIsolationTest extends TestCase
{
    use RefreshDatabase;
    use RunsRequestsOnOneWorker;

    #[Test]
    public function it_treats_a_request_with_nobody_signed_in_as_a_visitor(): void
    {
        $jim = User::factory()->create();

        $this->onWorker($this->pageRequest($jim, route('vaults.index')))->assertOk();

        $this->onWorker($this->pageRequest(null, route('vaults.index')))->assertRedirect(route('auth.login.new'));
    }

    #[Test]
    public function it_refuses_an_api_request_without_a_key_after_one_that_had_one(): void
    {
        $jim = User::factory()->create();
        $key = $jim->createToken('Jim’s phone')->plainTextToken;
        $withoutKey = $this->apiRequest('', 'api/v1/vaults');
        $withoutKey->headers->remove('Authorization');

        $this->onWorker($this->apiRequest($key, 'api/v1/vaults'))->assertOk();

        $this->onWorker($withoutKey)->assertUnauthorized();
    }
}
