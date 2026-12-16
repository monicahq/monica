<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Listeners;

use App\Helpers\InstanceSettings;
use Illuminate\Contracts\Events\ShouldBeDiscovered;
use Laravel\Octane\Events\RequestReceived;

class ReapplyInstanceSettingsForRequest implements ShouldBeDiscovered
{
    /** Registered in `config/octane.php`: discovery would run it twice. */
    public static function shouldBeDiscovered(): bool
    {
        return false;
    }

    public function handle(RequestReceived $event): void
    {
        InstanceSettings::apply();
    }
}
