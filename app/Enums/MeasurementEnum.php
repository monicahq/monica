<?php

declare(strict_types=1);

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
