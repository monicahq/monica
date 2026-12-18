<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\PossessionStatusEnum;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Record an object somebody owns. Then use set-possession-values and create-possession-transaction.')]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class CreatePossession extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.possessions.create';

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
            'type_id' => $schema->string()->description('The id from list-possession-types. Cannot change later.')->required(),
            'name' => $schema->string()->description('Like “Michael’s Chrysler Sebring”.')->required(),
            'description' => $schema->string()->description('Up to 2,000 characters.'),
            'location_id' => $schema->string()->description('The id from list-locations.'),
            'identifier' => $schema->string()->description('Serial, VIN or frame number.'),
            'status' => $schema->string()->enum(array_column(PossessionStatusEnum::cases(), 'value'))->description('Owned by default.'),
            'quantity' => $schema->integer()->description('1 to 1,000,000. 1 by default.'),
            'is_featured' => $schema->boolean()->description('Placed last among featured ones.'),
            'declared_value' => $schema->number()->description('Replacement cost, 0 or more.'),
            'declared_value_currency' => $schema->string()->description('Account currency from list-currencies. Required with declared_value.'),
            'tags' => $schema->array()->items($schema->string())->description('Tag names; an existing name (any case) is reused, others are created.'),
        ];
    }
}
