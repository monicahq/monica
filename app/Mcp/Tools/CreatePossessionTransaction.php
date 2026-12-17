<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\PossessionTransactionTypeEnum;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Record money or ownership changing hands for a possession. Figures are 0 or more and need a currency. The earliest purchase, exchange, gift received or inheritance sets the acquisition.')]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class CreatePossessionTransaction extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.possessions.transactions.create';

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
            'type' => $schema->string()->enum(array_column(PossessionTransactionTypeEnum::cases(), 'value'))->description('What happened.')->required(),
            'occurred_on' => $schema->string()->description('YYYY-MM-DD. Left out when unknown.'),
            'counterparty' => $schema->string()->description('A shop, a person, an estate.'),
            'amount' => $schema->number()->description('Two decimals.'),
            'tax' => $schema->number()->description('Tax paid.'),
            'fees' => $schema->number()->description('Fees paid.'),
            'shipping' => $schema->number()->description('Shipping paid.'),
            'entered_total' => $schema->number()->description('Only when not the sum of the figures.'),
            'currency' => $schema->string()->description('Account currency from list-currencies. Required with any figure.'),
            'reference' => $schema->string()->description('Invoice, receipt or deed.'),
            'source_url' => $schema->string()->description('Full URL.'),
            'note' => $schema->string()->description('Free note.'),
        ];
    }
}
