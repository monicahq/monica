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

#[Description('Correct one stay of a possession. The current stay cannot get a left day: use move-possession.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class UpdatePossessionLocationStay extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.possessions.locationStays.update';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'vault' => ['required', 'string'],
            'possession' => ['required', 'string'],
            'stay' => ['required', 'string'],
        ]);

        $vault = $this->vault($request, $validated['vault']);
        $possession = $this->possession($vault, $validated['possession']);
        $stay = $this->possessionLocationStay($possession, $validated['stay']);

        return $this->answerThroughApi($request, $vault->uuid, $possession->uuid, $stay->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'vault' => $schema->string()->description('The id from list-vaults.')->required(),
            'possession' => $schema->string()->description('The id from list-possessions.')->required(),
            'stay' => $schema->string()->description('The id from list-possession-location-stays.')->required(),
            'location_id' => $schema->string()->description('The id from list-locations.'),
            'arrived_on' => $schema->string()->nullable()->description('YYYY-MM-DD.'),
            'left_on' => $schema->string()->nullable()->description('YYYY-MM-DD, past stays only.'),
            'reason' => $schema->string()->nullable()->description('Up to 255 characters.'),
            'note' => $schema->string()->nullable()->description('Up to 5,000 characters.'),
        ];
    }
}
