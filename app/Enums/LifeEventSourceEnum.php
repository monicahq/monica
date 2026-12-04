<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

enum LifeEventSourceEnum: string
{
    case Day = 'day';
    case Contact = 'contact';
    case Group = 'group';
    case Dashboard = 'dashboard';
    case Api = 'api';
    case Mcp = 'mcp';
    case Import = 'import';
    case Module = 'module';
}
