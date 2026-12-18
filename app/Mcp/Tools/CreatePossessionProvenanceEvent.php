<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\PossessionProvenanceDatePrecisionEnum;
use App\Enums\PossessionProvenanceEventTypeEnum;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Record one moment in the provenance of a possession. An event holds no money: point it at the transaction that records the cost.')]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class CreatePossessionProvenanceEvent extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.possessions.provenance.create';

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
            'type' => $schema->string()->enum(array_column(PossessionProvenanceEventTypeEnum::cases(), 'value'))->description('What happened.')->required(),
            'date_precision' => $schema->string()->enum(array_column(PossessionProvenanceDatePrecisionEnum::cases(), 'value'))->description('Day by default.'),
            'occurred_on' => $schema->string()->description('YYYY-MM-DD, YYYY-MM or YYYY per date_precision.'),
            'title' => $schema->string()->description('Type name by default.'),
            'from' => $schema->string()->description('Who it came from.'),
            'to' => $schema->string()->description('Who held it afterwards.'),
            'location' => $schema->string()->description('Where it happened.'),
            'description' => $schema->string()->description('How it is known.'),
            'reference_number' => $schema->string()->description('Lot, deed or certificate.'),
            'source_url' => $schema->string()->description('Full URL.'),
            'transaction_id' => $schema->string()->description('The id from list-possession-transactions.'),
            'is_verified' => $schema->boolean()->description('Confirmed by a document or expert.'),
        ];
    }
}
