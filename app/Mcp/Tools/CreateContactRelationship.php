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

#[Description('Link a contact to anybody else with a relationship type; one relationship holds both sides, with no reverse to add. first_name always creates a new person, even if the name exists; to link somebody who exists, such as a child already added to the other parent, pass other_contact.')]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class CreateContactRelationship extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.contacts.relationships.create';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'vault' => ['required', 'string'],
            'contact' => ['required', 'string'],
            'other_contact' => ['nullable', 'string'],
        ]);

        $vault = $this->vault($request, $validated['vault']);
        $contact = $this->contact($vault, $validated['contact']);

        if (($validated['other_contact'] ?? null) !== null) {
            $this->contact($vault, $validated['other_contact']);
        }

        return $this->answerThroughApi($request, $vault->uuid, $contact->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'vault' => $schema->string()->description('The id from list-vaults.')->required(),
            'contact' => $schema->string()->description('The id from list-contacts.')->required(),
            'relationship_type' => $schema->string()->description('The id from list-relationship-types.')->required(),
            'other_contact' => $schema->string()->description('The id of the other person, from list-contacts (filter names-only for people without a record) or an earlier answer (contact_a or contact_b).'),
            'first_name' => $schema->string()->description('First name of a new person. Not with other_contact; never for somebody already created.'),
            'last_name' => $schema->string()->description('Last name; needs first_name.'),
            'creates_record' => $schema->boolean()->description('True to give the person named here a record of their own.'),
            'holds_role_a' => $schema->boolean()->description('Default true; ignored for a symmetric type.'),
        ];
    }
}
