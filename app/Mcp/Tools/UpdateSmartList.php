<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\VaultColourEnum;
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

#[Description('Change the name, description, icon, templates or conditions of a smart list.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class UpdateSmartList extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.smartLists.update';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'vault' => ['required', 'string'],
            'smart_list' => ['required', 'string'],
        ]);

        $vault = $this->vault($request, $validated['vault']);
        $smartList = $this->smartList($vault, $validated['smart_list']);

        return $this->answerThroughApi($request, $vault->uuid, $smartList->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'vault' => $schema->string()->description('The id from list-vaults.')->required(),
            'smart_list' => $schema->string()->description('The id from list-smart-lists.')->required(),
            'name' => $schema->string()->description('List name.'),
            'description' => $schema->string()->nullable()->description('Purpose.'),
            'icon' => $schema->string()->nullable()->enum(SmartList::ICONS),
            'colour' => $schema->string()->enum(VaultColourEnum::values())->description('Vault colour.'),
            'template_ids' => $schema->array()->items($schema->string())->nullable()->description('The ids from list-templates to read. Null: all, future ones too.'),
            'definition' => $schema->object()->description('{match: all or any, conditions: [{criterion, operator, value, fields, parameters}]} as list-smart-list-criteria says; nests five levels deep.'),
        ];
    }
}
