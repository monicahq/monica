<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\ViewModels\Docs\ApiDocsFields;
use App\ViewModels\Docs\ApiDocsViewModel;

$base = ApiDocsViewModel::baseUrl();

$rest = [
    'type' => 'integration_call',
    'id' => '01a26073-0883-7462-818e-7c7adb3b3e1d',
    'attributes' => [
        'protocol' => 'rest',
        'started_at_in_milliseconds' => 1797432881282,
        'duration_in_milliseconds' => 34,
        'connection' => [
            'type' => 'oauth_client',
            'id' => '3',
            'name' => 'Pixel 9',
            'connected' => true,
            'client' => [
                'id' => '9a1f4c2e-7b3d-4f8a-a6e1-3c5d9b2e7f14',
                'name' => 'Monica for Android',
            ],
        ],
        'operation_name' => 'api.v1.vaults.update',
        'operation' => 'update',
        'result' => 'invalid_parameters',
        'http' => [
            'method' => 'PUT',
            'status' => 422,
        ],
        'error' => [
            'code' => null,
            'fields' => ['name'],
        ],
        'vault' => null,
        'subject' => null,
        'parameters' => '{"vault":"0f7e2c1a-6b3d-4e59-8a21-5c9d3b7e1f60"}',
        'parameters_truncated' => false,
        'external_request_id' => null,
        'ip_address' => '192.168.1.24',
    ],
    'links' => [
        'self' => $base.'/integration-calls/01a26073-0883-7462-818e-7c7adb3b3e1d',
    ],
];

$mcp = [
    'type' => 'integration_call',
    'id' => '9d3c6a52-4a8e-4f6b-9f1e-2b7c1d0e5a41',
    'attributes' => [
        'protocol' => 'mcp',
        'started_at_in_milliseconds' => 1797432827412,
        'duration_in_milliseconds' => 58,
        'connection' => [
            'type' => 'api_key',
            'id' => '14',
            'name' => 'Dundie awards bot',
            'connected' => false,
            'client' => null,
        ],
        'operation_name' => 'get-contact',
        'operation' => 'read',
        'result' => 'succeeded',
        'http' => null,
        'error' => null,
        'vault' => [
            'id' => '0f7e2c1a-6b3d-4e59-8a21-5c9d3b7e1f60',
            'name' => 'Dunder Mifflin',
        ],
        'subject' => [
            'type' => 'contact',
            'label' => 'Dwight Schrute',
        ],
        'parameters' => '{"vault":"0f7e2c1a-6b3d-4e59-8a21-5c9d3b7e1f60","contact":"3e8b1d27-5c4a-4f96-b2e0-7a1c9d5f3b48"}',
        'parameters_truncated' => false,
        'external_request_id' => '7',
        'ip_address' => '192.168.1.24',
    ],
    'links' => [
        'self' => $base.'/integration-calls/9d3c6a52-4a8e-4f6b-9f1e-2b7c1d0e5a41',
    ],
];

$callAttributes = [
    ['name' => 'protocol', 'type' => 'string', 'description' => 'How the request reached Monica: rest for the REST API, mcp for the MCP server.'],
    ['name' => 'started_at_in_milliseconds', 'type' => 'integer', 'description' => 'When the request started, as a count of milliseconds since 1970.'],
    ['name' => 'duration_in_milliseconds', 'type' => 'integer', 'description' => 'How long the request took, or null while it is interrupted.'],
    ['name' => 'connection', 'type' => 'object', 'description' => 'What authenticated the request.'],
    ['name' => 'connection.type', 'type' => 'string', 'description' => 'api_key for an API key, oauth_client for an app connected through OAuth.'],
    ['name' => 'connection.id', 'type' => 'string', 'description' => 'The id of the key or of the connected app, which stays the same when the app renews its tokens. Null for an assistant call recorded before connections were told apart, which only names its client.'],
    ['name' => 'connection.name', 'type' => 'string', 'description' => 'The name the connection had at the time of the request. It is a name you or the app chose, not a verified identity.'],
    ['name' => 'connection.connected', 'type' => 'boolean', 'description' => 'Whether the key or the app can still reach your account.'],
    ['name' => 'connection.client', 'type' => 'object', 'description' => 'The OAuth client behind the connection, or null for an API key.'],
    ['name' => 'connection.client.id', 'type' => 'string', 'description' => 'The id of the OAuth client, shared by every installation of the same app.'],
    ['name' => 'connection.client.name', 'type' => 'string', 'description' => 'The name the client registered with.'],
    ['name' => 'operation_name', 'type' => 'string', 'description' => 'The name of the route for the REST API, such as api.v1.contacts.show, or of the tool for MCP, such as get-contact.'],
    ['name' => 'operation', 'type' => 'string', 'description' => 'read, create, update or delete, or null when the request does none of them reliably, such as sending a test notification.'],
    ['name' => 'result', 'type' => 'string', 'description' => 'succeeded, refused, invalid_parameters, error or interrupted. A REST request is read from its status: 401, 403, 404, 409, 410, 423 and 429 are refused, any other 4xx is invalid_parameters, and 5xx is error. A request that never finished stays interrupted.'],
    ['name' => 'http', 'type' => 'object', 'description' => 'The method and the status of a REST request, or null for MCP.'],
    ['name' => 'http.method', 'type' => 'string', 'description' => 'GET, QUERY, POST, PUT, PATCH or DELETE.'],
    ['name' => 'http.status', 'type' => 'integer', 'description' => 'The status the request was answered with, or null while it is interrupted.'],
    ['name' => 'error', 'type' => 'object', 'description' => 'What was refused, or null when nothing was.'],
    ['name' => 'error.code', 'type' => 'integer', 'description' => 'The JSON-RPC code of an MCP call, or null for the REST API.'],
    ['name' => 'error.fields', 'type' => 'array', 'description' => 'The names of the fields a validation refused. Neither their values nor the messages are kept.'],
    ['name' => 'error.fields[]', 'type' => 'string', 'description' => 'One field name, such as name.'],
    ['name' => 'vault', 'type' => 'object', 'description' => 'The vault the request reached, or null when it reached none of yours.'],
    ['name' => 'vault.id', 'type' => 'uuid', 'description' => 'The id of the vault.'],
    ['name' => 'vault.name', 'type' => 'string', 'description' => 'The name the vault had at the time of the request, or null once the vault is deleted.'],
    ['name' => 'subject', 'type' => 'object', 'description' => 'The record the request reached, or null when it is not known.'],
    ['name' => 'subject.type', 'type' => 'string', 'description' => 'What kind of record it is, such as contact.'],
    ['name' => 'subject.label', 'type' => 'string', 'description' => 'The name the record had at the time of the request, or null once the record is deleted for good.'],
    ['name' => 'parameters', 'type' => 'string', 'description' => 'The identifiers of the records the request named and its paging, as JSON, or null when it named none. Nothing else a request sends or receives is ever stored.'],
    ['name' => 'parameters_truncated', 'type' => 'boolean', 'description' => 'Whether the identifiers were longer than 16 384 bytes and only their beginning was kept.'],
    ['name' => 'external_request_id', 'type' => 'string', 'description' => 'The id an assistant gave its JSON-RPC request, or null for the REST API.'],
    ['name' => 'ip_address', 'type' => 'string', 'description' => 'The address the request came from.'],
];

$filters = [
    [
        'name' => 'period',
        'type' => 'string',
        'required' => false,
        'description' => 'How far back to look: day, week, month or all. Any other value answers 422.',
        'default' => 'all',
        'example' => 'week',
    ],
    [
        'name' => 'protocol',
        'type' => 'string',
        'required' => false,
        'description' => 'Only the requests of one protocol: rest or mcp.',
        'example' => 'rest',
    ],
    [
        'name' => 'connection',
        'type' => 'string',
        'required' => false,
        'description' => 'Only the requests of one connection: api_key:{id}, oauth_connection:{id}, or oauth_client:{id} for every installation of one app.',
    ],
    [
        'name' => 'operation',
        'type' => 'string',
        'required' => false,
        'description' => 'Only the requests of one operation: read, create, update or delete.',
    ],
    [
        'name' => 'result',
        'type' => 'string',
        'required' => false,
        'description' => 'Only the requests with one result: succeeded, refused, invalid_parameters, error or interrupted.',
    ],
    [
        'name' => 'operation_name',
        'type' => 'string',
        'required' => false,
        'description' => 'Only the requests to one route or tool, by its name.',
    ],
    [
        'name' => 'page',
        'type' => 'integer',
        'required' => false,
        'description' => 'Which page to answer with.',
        'default' => '1',
    ],
    [
        'name' => 'per_page',
        'type' => 'integer',
        'required' => false,
        'description' => 'How many requests one page holds, between 1 and 100.',
        'default' => '25',
    ],
];

return [
    'name' => 'Integration activity',
    'description' => 'Every request an API key or a connected app made to your account through the REST API or the MCP server: what it read, changed and asked for, and how it ended.',
    'sections' => [
        [
            'id' => 'integration-calls-index',
            'returnFields' => ApiDocsFields::page('integration_call', 'request', 'requests', $callAttributes),
            'title' => 'List integration activity',
            'label' => 'List requests',
            'method' => 'GET',
            'path' => '/integration-calls',
            'description' => 'List the requests made to your account through the API and the MCP server, newest first.',
            'body' => [
                'The account log records what changed. This records who asked and what happened, reads and refusals included. A request with no valid credential is never attributed to an account, so it never appears here.',
                'Reading this list is a request too, so it appears at the top of the page it answers, as interrupted, since it has not finished yet. It is recorded once and never again.',
                'Requests are kept for 90 days by default, a period the instance sets. Every response of the API carries an X-Request-Id header naming the request here.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'permissions' => 'Your own account only.',
            'queryParams' => $filters,
            'returns' => 'A page of requests, and how many there are in all.',
            'response' => [
                'data' => [$rest, $mcp],
                'meta' => [
                    'page' => 1,
                    'per_page' => 25,
                    'total' => 2,
                ],
            ],
        ],
        [
            'id' => 'integration-calls-show',
            'returnFields' => ApiDocsFields::one('integration_call', 'request', [
                ...$callAttributes,
                ['name' => 'logs', 'type' => 'array', 'description' => 'The entries of the account log the request caused, possibly none.'],
                ['name' => 'logs[]', 'type' => 'object', 'description' => 'One entry of the account log.'],
                ['name' => 'logs[].id', 'type' => 'string', 'description' => 'The id of the log entry.'],
                ['name' => 'logs[].action', 'type' => 'string', 'description' => 'What was done, such as vault_update.'],
                ['name' => 'logs[].created_at', 'type' => 'integer', 'description' => 'When it was written, as a Unix timestamp.'],
            ]),
            'title' => 'Get an integration request',
            'label' => 'Get a request',
            'method' => 'GET',
            'path' => '/integration-calls/{integrationCall}',
            'examplePath' => '/integration-calls/01a26073-0883-7462-818e-7c7adb3b3e1d',
            'description' => 'Retrieve one request made to your account, with the entries of the account log it caused.',
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'permissions' => 'Your own account only.',
            'pathParams' => [
                [
                    'name' => 'integrationCall',
                    'type' => 'uuid',
                    'required' => true,
                    'description' => 'The id of the request, as the X-Request-Id header gave it.',
                ],
            ],
            'returns' => 'A request. A request of another account answers 404.',
            'response' => ['data' => [
                ...$rest,
                'attributes' => [
                    ...$rest['attributes'],
                    'vault' => [
                        'id' => '0f7e2c1a-6b3d-4e59-8a21-5c9d3b7e1f60',
                        'name' => 'Dunder Mifflin',
                    ],
                    'subject' => [
                        'type' => 'vault',
                        'label' => 'Dunder Mifflin',
                    ],
                    'logs' => [
                        ['id' => '48211', 'action' => 'vault_update', 'created_at' => 1797432881],
                    ],
                ],
            ]],
        ],
    ],
];
