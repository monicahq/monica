<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\PossessionInsuranceStatusEnum;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Change an insurance record of a possession.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class UpdatePossessionInsuranceRecord extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.possessions.insuranceRecords.update';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'vault' => ['required', 'string'],
            'possession' => ['required', 'string'],
            'insurance_record' => ['required', 'string'],
        ]);

        $vault = $this->vault($request, $validated['vault']);
        $possession = $this->possession($vault, $validated['possession']);
        $record = $this->possessionInsuranceRecord($possession, $validated['insurance_record']);

        return $this->answerThroughApi($request, $vault->uuid, $possession->uuid, $record->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'vault' => $schema->string()->description('The id from list-vaults.')->required(),
            'possession' => $schema->string()->description('The id from list-possessions.')->required(),
            'insurance_record' => $schema->string()->description('The id from list-possession-insurance-records.')->required(),
            'insurer' => $schema->string()->description('Insurer name.'),
            'status' => $schema->string()->enum(array_column(PossessionInsuranceStatusEnum::cases(), 'value'))->description('Policy status.'),
            'policy_number' => $schema->string()->description('Policy number.'),
            'coverage' => $schema->string()->description('Such as theft or fire.'),
            'insured_value' => $schema->number()->description('0 or more.'),
            'excess' => $schema->number()->description('0 or more.'),
            'currency' => $schema->string()->description('Account currency from list-currencies.'),
            'starts_on' => $schema->string()->description('YYYY-MM-DD.'),
            'ends_on' => $schema->string()->description('End or renewal, YYYY-MM-DD.'),
            'is_listed_individually' => $schema->boolean()->description('Named in the policy rather than covered as home contents.'),
            'contact_name' => $schema->string()->description('Contact at the insurer.'),
            'contact_email' => $schema->string()->description('Their email.'),
            'contact_phone' => $schema->string()->description('Their phone.'),
            'note' => $schema->string()->description('Conditions, exclusions.'),
        ];
    }
}
