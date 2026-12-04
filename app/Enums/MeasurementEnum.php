<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

enum MeasurementEnum: string
{
    case AccountCreated = 'account.created';
    case AccountDeleted = 'account.deleted';
    case SignIn = 'sign_in';
    case EmailSent = 'email.sent';
    case McpToolCalled = 'mcp.tool_called';
    case DataTransferred = 'data.transferred';
}
