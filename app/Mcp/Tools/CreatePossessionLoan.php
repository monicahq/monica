<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\PossessionLoanDirectionEnum;
use App\Enums\PossessionLoanStatusEnum;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Record a possession lent to or borrowed from a contact of its vault. Give contact_id or new_contact. The owner does not change. Only one loan can be active at a time.')]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class CreatePossessionLoan extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.possessions.loans.create';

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
            'direction' => $schema->string()->enum(array_column(PossessionLoanDirectionEnum::cases(), 'value'))->description('Lent out or borrowed in.')->required(),
            'status' => $schema->string()->enum(array_column(PossessionLoanStatusEnum::cases(), 'value'))->description('Loan status.')->required(),
            'contact_id' => $schema->string()->description('The id from list-contacts.'),
            'new_contact' => $schema->object([
                'first_name' => $schema->string()->description('First name.')->required(),
                'last_name' => $schema->string()->description('Last name.'),
            ])->description('Contact to create, instead of contact_id.'),
            'started_on' => $schema->string()->description('YYYY-MM-DD.')->required(),
            'due_on' => $schema->string()->description('Due back, YYYY-MM-DD.'),
            'returned_on' => $schema->string()->description('YYYY-MM-DD. Required when returned.'),
            'condition_out_id' => $schema->string()->description('The id from list-possession-conditions.'),
            'condition_back_id' => $schema->string()->description('The id from list-possession-conditions.'),
            'deposit_amount' => $schema->number()->description('0 or more.'),
            'deposit_currency' => $schema->string()->description('Account currency from list-currencies.'),
            'purpose' => $schema->string()->description('Why it was lent or borrowed.'),
            'is_in_provenance' => $schema->boolean()->description('True to record custody changes in the provenance.'),
        ];
    }
}
