<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\RelationshipStatusEnum;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Change a relationship: type, status, dates, roles, or the name of somebody who exists only through it.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class UpdateContactRelationship extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.contacts.relationships.update';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'vault' => ['required', 'string'],
            'contact' => ['required', 'string'],
            'relationship' => ['required', 'string'],
        ]);

        $vault = $this->vault($request, $validated['vault']);
        $contact = $this->contact($vault, $validated['contact']);
        $relationship = $this->relationship($contact, $validated['relationship']);

        return $this->answerThroughApi($request, $vault->uuid, $contact->uuid, $relationship->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'vault' => $schema->string()->description('The id from list-vaults.')->required(),
            'contact' => $schema->string()->description('The id of either person, from list-contacts; holds_role_a is read from this side.')->required(),
            'relationship' => $schema->string()->description('The id from list-contact-relationships.')->required(),
            'relationship_type' => $schema->string()->description('The id of the new type, from list-relationship-types.'),
            'status' => $schema->string()->enum(RelationshipStatusEnum::values())->description('Setting it back to current clears the end date.'),
            'started_on' => $schema->string()->nullable()->description('YYYY-MM-DD.'),
            'ended_on' => $schema->string()->nullable()->description('YYYY-MM-DD, for an ended relationship; not before started_on.'),
            'holds_role_a' => $schema->boolean()->description('Ignored for a symmetric type.'),
            'first_name' => $schema->string()->description('Only for somebody who exists through this relationship alone.'),
            'last_name' => $schema->string()->description('Last name; needs first_name.'),
            'creates_record' => $schema->boolean()->description('True to give the other person a record of their own.'),
        ];
    }
}
