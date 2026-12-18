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

#[Description('Change a relationship type. Offering it is set-relationship-type-activation.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class UpdateRelationshipType extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.relationshipTypes.update';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'relationship_type' => ['required', 'string'],
            'relationship_category_id' => ['nullable', 'string'],
        ]);

        if (isset($validated['relationship_category_id'])) {
            $this->relationshipCategory($request, $validated['relationship_category_id']);
        }

        $relationshipType = $this->relationshipType($request, $validated['relationship_type']);

        return $this->answerThroughApi($request, $relationshipType->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'relationship_type' => $schema->string()->description('The id from list-relationship-types.')->required(),
            'relationship_category_id' => $schema->string()->description('The id of the new category, from list-relationship-categories.'),
            'name' => $schema->string()->description('New name.'),
            'role_a' => $schema->string()->description('New role of the first contact.'),
            'role_b' => $schema->string()->nullable()->description('New role of the other contact; not null when is_symmetric is false.'),
            'is_symmetric' => $schema->boolean()->nullable()->description('True when both hold the same role. Fixed for a type that came with the account or is in use.'),
        ];
    }
}
