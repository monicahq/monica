<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'date' => '2026-12-10',
    'entries' => [
        [
            'id' => 'integration-activity',
            'kind' => 'Added',
            'group' => 'Integration activity',
            'title' => 'See every request an app or a key made',
            'summary' => 'Two new endpoints list and show every request made to your account through the REST API or the MCP server, reads and refusals included: which key or connected app made it, the route or tool, the result and the status. Every response of the API now carries an X-Request-Id header naming its request, and a log entry names the request that caused it in integration_call.',
            'why' => 'Only the calls of assistants were recorded, so a script, a phone or the coming command line tool left no trace of what it read or was refused.',
            'breaking' => false,
            'changes' => [
                ['field' => 'integration_call', 'change' => 'Added', 'endpoints' => ['GET /integration-calls', 'GET /integration-calls/{integrationCall}']],
                ['field' => 'integration_call', 'change' => 'Added', 'endpoints' => ['GET /logs', 'GET /logs/{log}']],
            ],
        ],
        [
            'id' => 'mcp-history-keeps-identifiers-only',
            'kind' => 'Changed',
            'group' => 'MCP history',
            'title' => 'The MCP history keeps identifiers only',
            'summary' => 'parameters now holds only the identifiers of the records a call named and its paging. response is always null and response_truncated always false. error.message names the refused fields rather than quoting the message. For an assistant connected through OAuth, connection.id stays the id of its OAuth client. Calls recorded before were reduced the same way.',
            'why' => 'The history kept a copy of what assistants sent and received, which could hold personal data and secrets under any name.',
            'breaking' => true,
            'impact' => 'An integration reading the text of parameters, response or error.message no longer finds it.',
            'changes' => [
                ['field' => 'parameters, response, response_truncated, error.message', 'change' => 'Changed', 'endpoints' => ['GET /mcp-calls', 'GET /mcp-calls/{mcpCall}']],
            ],
        ],
    ],
];
