<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Octane;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Laravel\Pennant\Feature;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Concerns\RunsRequestsOnOneWorker;
use Tests\Fixtures\Features\ExampleCapability;
use Tests\TestCase;

final class FlagIsolationTest extends TestCase
{
    use RefreshDatabase;
    use RunsRequestsOnOneWorker;

    #[Test]
    public function it_answers_each_account_with_its_own_flag(): void
    {
        Feature::discover('Tests\Fixtures\Features', base_path('tests/Fixtures/Features'));
        Route::middleware(['web', 'auth', 'flag:example-capability'])->get('example-capability', fn (): string => 'Dunder Mifflin Infinity');
        $jim = User::factory()->create();
        $dwight = User::factory()->create();
        $jim->account->features()->activate(ExampleCapability::class);

        $this->onWorker($this->pageRequest($jim, 'example-capability'))->assertOk();
        $this->onWorker($this->pageRequest($dwight, 'example-capability'))->assertNotFound();
        $this->onWorker($this->pageRequest($jim, 'example-capability'))->assertOk();
    }
}
