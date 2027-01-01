<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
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

#[Description("Create an entity record, such as an animal, on the vault's template for its type unless another is named.")]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class CreateEntity extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.entities.create';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'vault' => ['required', 'string'],
            'entity_type' => ['required', 'string'],
        ]);

        $vault = $this->vault($request, $validated['vault']);
        $entityType = $this->entityType($request, $validated['entity_type']);

        return $this->answerThroughApi($request, $vault->uuid, $entityType->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'vault' => $schema->string()->description('From list-vaults.')->required(),
            'entity_type' => $schema->string()->description('From list-entity-types.')->required(),
            'name' => $schema->string()->required(),
            'structure_version_id' => $schema->integer()->description('A published version for this type, from list-template-versions.'),
            'fields' => $schema->object()->description('Values keyed by field id from get-template-version; a repeating group takes [{values}].'),
            'labels' => $schema->object()->description('As in update-contact-section.'),
            'label_wordings' => $schema->object()->description('As in update-contact-section.'),
            'year_is_unknown' => $schema->object()->description('By field id, true when its year is unknown.'),
            'month_is_unknown' => $schema->object()->description('By field id, true when its month is unknown too.'),
            'calendars' => $schema->object()->description('By field id, from list-calendars; left out, a date keeps its calendar. In another calendar, fields takes {year or null, month, day, is_leap_month}, months from get-calendar-year.'),
            'reminders' => $schema->object()->description('Date reminders keyed by field id: {cadence (once, weekly, monthly, yearly; default yearly), interval, time (HH:MM, default 09:00), timezone, name}; {} is yearly.'),
        ];
    }
}
