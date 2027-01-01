<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\KeepInTouchLaneEnum;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('List one Keep in touch lane of a vault: undecided has no rhythm, days a custom day count. meta.counts sizes each lane. Move people with create-contact-rhythm, update-contact-rhythm or delete-contact-rhythm.')]
#[IsReadOnly]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class ListKeepInTouchLane extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.keepInTouch.lanes.show';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'vault' => ['required', 'string'],
            'lane' => ['required', 'string'],
        ]);

        $vault = $this->vault($request, $validated['vault']);

        return $this->answerThroughApi($request, $vault->uuid, $validated['lane']);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'vault' => $schema->string()->description('From list-vaults.')->required(),
            'lane' => $schema->string()->enum(KeepInTouchLaneEnum::values())->required(),
            'query' => $schema->string()->description('Name or nickname words; filters lanes and counts.'),
            'page' => $schema->integer(),
            'per_page' => $schema->integer(),
        ];
    }
}
