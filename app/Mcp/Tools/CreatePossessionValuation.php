<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\PossessionValuationConfidenceEnum;
use App\Enums\PossessionValuationTypeEnum;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Record what a possession is worth on a date. A valuation never changes: to correct one, record a new one. The latest by date gives the current value.')]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class CreatePossessionValuation extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.possessions.valuations.create';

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
            'type' => $schema->string()->enum(array_column(PossessionValuationTypeEnum::cases(), 'value'))->description('Where the figure comes from.')->required(),
            'valued_on' => $schema->string()->description('YYYY-MM-DD.')->required(),
            'confidence' => $schema->string()->enum(array_column(PossessionValuationConfidenceEnum::cases(), 'value'))->description('Unknown by default.'),
            'amount' => $schema->number()->description('0 or more.')->required(),
            'currency' => $schema->string()->description('Account currency from list-currencies.')->required(),
            'valuer' => $schema->string()->description('Who estimated it.'),
            'method' => $schema->string()->description('How, such as comparable sales.'),
            'reference_number' => $schema->string()->description('Appraisal, listing or offer.'),
            'source_url' => $schema->string()->description('Full URL.'),
            'note' => $schema->string()->description('Free note.'),
        ];
    }
}
