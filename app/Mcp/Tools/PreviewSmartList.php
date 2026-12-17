<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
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

#[Description('See who conditions would gather and what is wrong in them, saving nothing.')]
#[IsReadOnly]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class PreviewSmartList extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.smartLists.preview';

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
        $default = (int) config('monica.api_default_items_per_page');
        $maximum = (int) config('monica.api_maximum_items_per_page');

        return [
            'vault' => $schema->string()->description('The id from list-vaults.')->required(),
            'definition' => $schema->object()->description('{match: all or any, conditions: [{criterion, operator, value, fields, parameters}]} as list-smart-list-criteria says; nests five levels deep.')->required(),
            'template_ids' => $schema->array()->items($schema->string())->nullable()->description('The ids from list-templates to read. Null: every template.'),
            'page' => $schema->integer()->description('Page, from 1.'),
            'per_page' => $schema->integer()->description("Default {$default}, at most {$maximum}."),
        ];
    }
}
