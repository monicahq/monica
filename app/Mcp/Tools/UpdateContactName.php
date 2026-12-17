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

#[Description('Correct the name of a contact.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class UpdateContactName extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.contacts.name.update';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'vault' => ['required', 'string'],
            'contact' => ['required', 'string'],
        ]);

        $vault = $this->vault($request, $validated['vault']);
        $contact = $this->contact($vault, $validated['contact']);

        return $this->answerThroughApi($request, $vault->uuid, $contact->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'vault' => $schema->string()->description('The id from list-vaults.')->required(),
            'contact' => $schema->string()->description('The id from list-contacts.')->required(),
            'prefix' => $schema->string()->nullable()->description('Such as Dr.'),
            'first_name' => $schema->string()->nullable()->description('Given name.'),
            'middle_name' => $schema->string()->nullable()->description('Middle name.'),
            'last_name' => $schema->string()->nullable()->description('Family name.'),
            'suffix' => $schema->string()->nullable()->description('Such as Jr.'),
            'maiden_name' => $schema->string()->nullable()->description('Name before marriage.'),
            'nickname' => $schema->string()->nullable()->description('Nickname.'),
            'name_order' => $schema->string()->nullable()->enum(array_column(NameOrderEnum::cases(), 'value'))->description('Which part reads first.'),
        ];
    }
}
