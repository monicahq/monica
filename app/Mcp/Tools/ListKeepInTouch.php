<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\KeepInTouchViewEnum;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description("List a vault's people to reconnect with. needs_attention (default): suggested day reached, longest waiting first; upcoming: not yet or snoozed; all: everybody with a rhythm.")]
#[IsReadOnly]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class ListKeepInTouch extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.keepInTouch';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'vault' => ['required', 'string'],
        ]);

        $vault = $this->vault($request, $validated['vault']);

        return $this->answerThroughApi($request, $vault->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'vault' => $schema->string()->description('From list-vaults.')->required(),
            'view' => $schema->string()->enum(KeepInTouchViewEnum::values())->description('needs_attention if left out.'),
            'page' => $schema->integer(),
            'per_page' => $schema->integer(),
        ];
    }
}
