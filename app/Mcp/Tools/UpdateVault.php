<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\VaultColourEnum;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Change a vault: name, description, colour, default, new contact template, shown sections. Hiding a section deletes nothing.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class UpdateVault extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.vaults.update';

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
            'name' => $schema->string()->description('Vault name.'),
            'description' => $schema->string()->nullable()->description('What the vault is for.'),
            'colour' => $schema->string()->enum(VaultColourEnum::values())->description('Colour.'),
            'is_default' => $schema->boolean()->description('True makes it the default vault.'),
            'structure_version_id' => $schema->integer()->description('Published contact template version new contacts start from.'),
            'shows_people' => $schema->boolean()->description('Show People (contacts, entities, groups).'),
            'shows_things' => $schema->boolean()->description('Show Things (possessions).'),
            'shows_knowledge' => $schema->boolean()->description('Show Knowledge (notes, lists).'),
        ];
    }
}
