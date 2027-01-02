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

#[Description('Correct an entity record: name, values and date reminders. It keeps its template version.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class UpdateEntity extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.entities.update';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'vault' => ['required', 'string'],
            'entity' => ['required', 'string'],
        ]);

        $vault = $this->vault($request, $validated['vault']);
        $entity = $this->entity($vault, $validated['entity']);

        return $this->answerThroughApi($request, $vault->uuid, $entity->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'vault' => $schema->string()->description('The id from list-vaults.')->required(),
            'entity' => $schema->string()->description('The id from list-entities.')->required(),
            'name' => $schema->string()->description('Record name.'),
            'fields' => $schema->object()->description('Values keyed by field id from get-entity; a repeating group takes [{id, values}], id being the row from get-entity.'),
            'labels' => $schema->object()->description('As in update-contact-section.'),
            'label_wordings' => $schema->object()->description('As in update-contact-section.'),
            'year_is_unknown' => $schema->object()->description('True when a date year is unknown, keyed by field id.'),
            'month_is_unknown' => $schema->object()->description('True when a date month is unknown too, keyed by field id.'),
            'calendars' => $schema->object()->description('Calendar id from list-calendars, keyed by field id; without one a date keeps its calendar. A date in another calendar goes in fields as {year or null, month, day, is_leap_month}; get-calendar-year gives its months.'),
            'reminders' => $schema->object()->description('Date reminders keyed by field id, null removes one: {cadence (once, weekly, monthly, yearly; default yearly), interval, time (HH:MM, default 09:00), timezone, name}; {} is yearly. A date left out keeps its reminder and need not be in fields.'),
        ];
    }
}
