<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\NameOrderEnum;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Record a new contact in a vault.')]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class CreateContact extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.contacts.create';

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
            'first_name' => $schema->string()->description('Given name.')->required(),
            'prefix' => $schema->string()->description('Such as Dr.'),
            'middle_name' => $schema->string()->description('Middle name.'),
            'last_name' => $schema->string()->description('Family name.'),
            'suffix' => $schema->string()->description('Such as Jr.'),
            'maiden_name' => $schema->string()->description('Name before marriage.'),
            'nickname' => $schema->string()->description('Nickname.'),
            'name_order' => $schema->string()->enum(array_column(NameOrderEnum::cases(), 'value'))->description('Which part reads first.'),
            'is_partial' => $schema->boolean()->description('True for a partial contact, off the people list and plan count.'),
            'is_favourite' => $schema->boolean()->description('True to pin them at the top of the list.'),
            'structure_version_id' => $schema->integer()->description('The id of a published contact template version, from list-template-versions.'),
        ];
    }
}
