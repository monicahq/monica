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

#[Description('Replace all written forms of a contact name and pick the one shown. Omitted forms are deleted; nothing is transliterated.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class UpdateContactNameRepresentations extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.contacts.nameRepresentations.update';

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
            'name_representations' => $schema->array()->items($schema->object())->description('In order. Each: id (keeps one from list-contact-name-representations), kind (written, transliteration, phonetic), language (BCP 47), script (ISO 15924), phonetic_system (phonetic only, such as ipa), formatted_name, prefix, given_name, additional_name, family_name, suffix, name_order (given_first, family_first). Needs formatted_name or a part; phonetic takes parts only and cannot be displayed.'),
            'display' => $schema->integer()->nullable()->description('Index in name_representations of the one shown, from 0. Required unless empty.'),
            'nickname' => $schema->string()->nullable()->description('Nickname.'),
            'maiden_name' => $schema->string()->nullable()->description('Name before marriage.'),
        ];
    }
}
