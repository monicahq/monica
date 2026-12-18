<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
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

#[Description('List one Keep in touch lane of a vault: undecided is everybody without a rhythm, days those with a custom day count. meta.counts gives each lane\'s size. Move people with create-contact-rhythm, update-contact-rhythm or delete-contact-rhythm.')]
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
        $default = (int) config('monica.api_default_items_per_page');
        $maximum = (int) config('monica.api_maximum_items_per_page');

        return [
            'vault' => $schema->string()->description('The id from list-vaults.')->required(),
            'lane' => $schema->string()->enum(KeepInTouchLaneEnum::values())->description('Lane to list.')->required(),
            'query' => $schema->string()->description('Name or nickname words; filters lanes and counts.'),
            'page' => $schema->integer()->description('From 1.'),
            'per_page' => $schema->integer()->description("Default {$default}, max {$maximum}."),
        ];
    }
}
