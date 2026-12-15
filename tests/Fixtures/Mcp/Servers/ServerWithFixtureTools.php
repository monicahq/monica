<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Fixtures\Mcp\Servers;

use App\Mcp\Servers\MonicaServer;
use Tests\Fixtures\Mcp\Tools\BreakUnexpectedly;
use Tests\Fixtures\Mcp\Tools\DeleteLocationAnsweringRaw;
use Tests\Fixtures\Mcp\Tools\ReadOwnCallHistory;

class ServerWithFixtureTools extends MonicaServer
{
    protected array $tools = [
        ReadOwnCallHistory::class,
        BreakUnexpectedly::class,
        DeleteLocationAnsweringRaw::class,
    ];
}
