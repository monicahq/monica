<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Octane;

use App\Enums\InstanceSettingEnum;
use App\Models\InstanceSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Concerns\RunsRequestsOnOneWorker;
use Tests\TestCase;

final class InstanceSettingsIsolationTest extends TestCase
{
    use RefreshDatabase;
    use RunsRequestsOnOneWorker;

    #[Test]
    public function it_uses_a_setting_an_administrator_changed_since_the_last_request(): void
    {
        Route::get('instance-settings', fn (): array => [
            'free_contact_limit' => config('monica.free_contact_limit'),
            'remember_minutes' => config('auth.guards.web.remember'),
        ]);
        $this->onWorker($this->pageRequest(null, 'instance-settings'))->assertOk();

        InstanceSetting::factory()->create(['name' => InstanceSettingEnum::FreeContactLimit->value, 'value' => '5']);
        InstanceSetting::factory()->create(['name' => InstanceSettingEnum::RememberDurationDays->value, 'value' => '7']);

        $this->onWorker($this->pageRequest(null, 'instance-settings'))
            ->assertJsonPath('free_contact_limit', 5)
            ->assertJsonPath('remember_minutes', 10080);
    }
}
