<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description("List a vault's life events, newest first; list-life-event-slices counts each slice.")]
#[IsReadOnly]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class ListLifeEvents extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.lifeEvents';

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
            'contact' => $schema->string()->description('From list-contacts. Only its life events.'),
            'life_event_type' => $schema->string()->description('From list-life-event-types. Only this type.'),
            'slice' => $schema->string()->description('upcoming (today or later, nearest first), past (before today), or a year such as 2024 (up to yesterday).'),
            'in_person' => $schema->string()->enum(['true', 'false', 'unspecified'])->description('In person (true), not (false), no answer (unspecified).'),
            'page' => $schema->integer(),
            'per_page' => $schema->integer(),
        ];
    }
}
