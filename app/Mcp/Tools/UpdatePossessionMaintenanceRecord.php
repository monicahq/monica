<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\PossessionMaintenanceTypeEnum;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Change a maintenance record of a possession.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class UpdatePossessionMaintenanceRecord extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.possessions.maintenanceRecords.update';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'vault' => ['required', 'string'],
            'possession' => ['required', 'string'],
            'maintenance_record' => ['required', 'string'],
        ]);

        $vault = $this->vault($request, $validated['vault']);
        $possession = $this->possession($vault, $validated['possession']);
        $record = $this->possessionMaintenanceRecord($possession, $validated['maintenance_record']);

        return $this->answerThroughApi($request, $vault->uuid, $possession->uuid, $record->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'vault' => $schema->string()->description('The id from list-vaults.')->required(),
            'possession' => $schema->string()->description('The id from list-possessions.')->required(),
            'maintenance_record' => $schema->string()->description('The id from list-possession-maintenance-records.')->required(),
            'maintenance_type' => $schema->string()->enum(array_column(PossessionMaintenanceTypeEnum::cases(), 'value'))->description('Kind of job.'),
            'title' => $schema->string()->description('Such as re-plating.'),
            'performed_by' => $schema->string()->description('Who did it, as text.'),
            'performed_on' => $schema->string()->description('YYYY-MM-DD, not after today.'),
            'cost' => $schema->number()->description('0 or more; needs a currency.'),
            'currency' => $schema->string()->description('Account currency from list-currencies.'),
            'condition_before_id' => $schema->string()->description('The id from list-possession-conditions.'),
            'condition_after_id' => $schema->string()->description('The id from list-possession-conditions.'),
            'next_due_on' => $schema->string()->description('YYYY-MM-DD, not before performed_on.'),
            'description' => $schema->string()->description('What was found and done.'),
        ];
    }
}
