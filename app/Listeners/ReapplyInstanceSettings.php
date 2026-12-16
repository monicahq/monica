<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Listeners;

use App\Helpers\InstanceSettings;
use Illuminate\Queue\Events\JobProcessing;

class ReapplyInstanceSettings
{
    /**
     * Re-read the settings before each queued job.
     *
     * `queue:work` runs with no `--max-time` in the shipped stack, so a
     * worker boots once and would otherwise hold the configuration it started
     * with for as long as it lives.
     */
    public function handle(JobProcessing $event): void
    {
        InstanceSettings::apply();
    }
}
