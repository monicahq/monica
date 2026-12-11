<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Helpers\FlagState;
use App\Models\SmartList;
use App\Models\User;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Create a smart list: a saved set of conditions that gathers the contacts of a vault who meet them, and keeps itself up to date. Read list-smart-list-criteria first. The change is written to the account log.')]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class CreateSmartList extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.smartLists.create';

    public function shouldRegister(Request $request): bool
    {
        $user = $request->user();

        return $user instanceof User && FlagState::isOn('smart-lists', $user->account);
    }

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
            'vault' => $schema->string()->description('The id of the vault, as list-vaults gives it.')->required(),
            'name' => $schema->string()->description('The name of the list.')->required(),
            'description' => $schema->string()->nullable()->description('What the list is for, in a sentence.'),
            'icon' => $schema->string()->nullable()->enum(SmartList::ICONS)->description('The icon shown beside the list.'),
            'colour' => $schema->string()->description('The colour of the icon, as a hexadecimal colour one of the vault colours uses.'),
            'template_ids' => $schema->array()->items($schema->string())->nullable()->description('The ids of the templates whose contacts the list reads, as list-templates gives them. Null reads every template, including ones added later.'),
            'definition' => $schema->object()->description('The conditions, as {match: all or any, conditions: [...]}. A condition is {criterion, operator, value, fields, parameters}; list-smart-list-criteria says which criteria, operators and values exist. Groups nest up to five levels.')->required(),
        ];
    }
}
