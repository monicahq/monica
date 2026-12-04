<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

enum LogSourceEnum: string
{
    case Web = 'web';
    case Api = 'api';
    case Dav = 'dav';
    case Mcp = 'mcp';
    case Import = 'import';
    case Automation = 'automation';
    case Module = 'module';
    case System = 'system';
}
