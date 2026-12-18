<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Models\SmartList;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Create a smart list: saved conditions gathering matching contacts of a vault. Read list-smart-list-criteria first.')]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class CreateSmartList extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.smartLists.create';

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
            'name' => $schema->string()->description('List name.')->required(),
            'description' => $schema->string()->nullable()->description('Purpose.'),
            'icon' => $schema->string()->nullable()->enum(SmartList::ICONS)->description('Icon.'),
            'colour' => $schema->string()->description('Hex colour of a vault colour.'),
            'template_ids' => $schema->array()->items($schema->string())->nullable()->description('The ids from list-templates to read. Null: all, future ones too.'),
            'definition' => $schema->object()->description('{match: all or any, conditions: [{criterion, operator, value, fields, parameters}]} as list-smart-list-criteria says; nests five levels deep.')->required(),
        ];
    }
}
