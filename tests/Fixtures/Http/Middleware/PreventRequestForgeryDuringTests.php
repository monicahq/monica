<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Fixtures\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Override;

class PreventRequestForgeryDuringTests extends PreventRequestForgery
{
    #[Override]
    protected function runningUnitTests(): bool
    {
        return false;
    }
}
