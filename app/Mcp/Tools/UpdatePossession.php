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

#[Description('Change a possession. Its type never changes; acquisition changes with update-possession-transaction.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class UpdatePossession extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.possessions.update';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'vault' => ['required', 'string'],
            'possession' => ['required', 'string'],
        ]);

        $vault = $this->vault($request, $validated['vault']);
        $possession = $this->possession($vault, $validated['possession']);

        return $this->answerThroughApi($request, $vault->uuid, $possession->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'vault' => $schema->string()->description('The id from list-vaults.')->required(),
            'possession' => $schema->string()->description('The id from list-possessions.')->required(),
            'name' => $schema->string()->description('New name.'),
            'description' => $schema->string()->nullable()->description('Up to 2,000 characters.'),
            'location_id' => $schema->string()->nullable()->description('The id from list-locations.'),
            'identifier' => $schema->string()->nullable()->description('Serial number or other identifier.'),
            'status' => $schema->string()->enum(array_column(PossessionStatusEnum::cases(), 'value'))->description('The new status.'),
            'quantity' => $schema->integer()->description('1 to 1,000,000.'),
            'is_featured' => $schema->boolean()->description('Becoming featured places it last.'),
            'declared_value' => $schema->number()->nullable()->description('Replacement cost, 0 or more.'),
            'declared_value_currency' => $schema->string()->nullable()->description('Account currency from list-currencies. Required with declared_value.'),
            'tags' => $schema->array()->items($schema->string())->nullable()->description('All its tag names, replacing the current ones; an existing name (any case) is reused, others are created.'),
        ];
    }
}
