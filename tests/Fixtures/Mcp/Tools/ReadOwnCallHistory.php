<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Fixtures\Mcp\Tools;

use App\Models\IntegrationCall;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Say what the integration activity holds about this call while it is still running.')]
class ReadOwnCallHistory extends Tool
{
    public function handle(Request $request): Response
    {
        $call = IntegrationCall::query()->where('operation_name', $this->name())->latest('id')->first();

        return Response::json([
            'rows' => IntegrationCall::query()->count(),
            'result' => $call?->result->value,
            'duration_in_milliseconds' => $call?->duration_in_milliseconds,
        ]);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [];
    }
}
