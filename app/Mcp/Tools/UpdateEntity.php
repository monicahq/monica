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

#[Description('Correct a record of an entity type, such as an animal: its name, the values of its template and the reminders its dates carry. The record stays on the template version it uses. The change is written to the account log.')]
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
            'vault' => $schema->string()->description('The id of the vault, as list-vaults gives it.')->required(),
            'entity' => $schema->string()->description('The id of the record, as list-entities gives it.')->required(),
            'name' => $schema->string()->description('What the record is called.'),
            'fields' => $schema->object()->description('Values keyed by the field id get-entity gives. A repeating group takes a list of repetitions, each as {id, values}: the id is the row get-entity gives, and the values are keyed by the ids of the fields inside the group.'),
            'year_is_unknown' => $schema->object()->description('For a date, true when its year is not known, keyed by the id of the field.'),
            'month_is_unknown' => $schema->object()->description('For a date, true when its month is not known either, keyed by the id of the field.'),
            'calendars' => $schema->object()->description('For a recurring date, the calendar it is written in, keyed by the id of the field: gregorian, chinese, dangi, hebrew, islamic-civil, islamic-umalqura or persian, as list-calendars gives them. A date in another calendar is then given in fields as {year, month, day, is_leap_month}, year null when unknown; get-calendar-year gives the months of a year. Without an entry the date keeps the calendar it holds.'),
            'reminders' => $schema->object()->description('For a date, such as a date of birth, the reminder it carries, keyed by the id of the field, or null to take it away. The object takes cadence (once, weekly, monthly or yearly, yearly when left out), interval, time (HH:MM, 09:00 when left out), timezone and name. An empty object turns on a yearly reminder. The date need not be sent again in fields, and a date left out of reminders keeps its reminder.'),
        ];
    }
}
