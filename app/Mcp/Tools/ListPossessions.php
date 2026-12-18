<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\PossessionStatusEnum;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('List the possessions of a vault, a page at a time, with their type, location, field values and current value.')]
#[IsReadOnly]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class ListPossessions extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.possessions';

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
            'vault' => $schema->string()->description('The id from list-vaults.')->required(),
            'type' => $schema->string()->description('The id from list-possession-types.'),
            'status' => $schema->string()->enum(array_column(PossessionStatusEnum::cases(), 'value'))->description('Only this status.'),
            'featured' => $schema->boolean()->description('True for featured only, false for the rest.'),
            'location' => $schema->string()->description('The id from list-locations; includes places inside it.'),
            'sort' => $schema->string()->enum(['name', 'position'])->description('position puts featured first, in order.'),
            'compact' => $schema->boolean()->description('True for name, status, type, location and current value only.'),
            'page' => $schema->integer()->description('Page, from 1.'),
            'per_page' => $schema->integer()->description('Per page.'),
        ];
    }
}
