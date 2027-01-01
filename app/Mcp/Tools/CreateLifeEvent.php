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

#[Description('Record something that happened on a date, on the timeline of everybody who was there.')]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class CreateLifeEvent extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.lifeEvents.create';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'vault' => ['required', 'string'],
        ]);

        $vault = $this->vault($request, $validated['vault']);

        return $this->answerThroughApi($request, $vault->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'vault' => $schema->string()->description('The id from list-vaults.')->required(),
            'life_event_type' => $schema->string()->description('The id from list-life-event-types. Not a type switched off.')->required(),
            'happened_on' => $schema->string()->description('YYYY-MM-DD.')->required(),
            'happened_at_time' => $schema->string()->description('HH:MM, 24h.'),
            'participants' => $schema->array()->items($schema->string())->description('The ids of the contacts who were there, from list-contacts. The first is the person it is recorded for.')->required(),
            'title' => $schema->string()->description('Title; defaults to the type name.'),
            'narrative' => $schema->string()->description('What happened.'),
            'location' => $schema->string()->description('Where it happened.'),
            'duration_in_minutes' => $schema->integer(),
            'user_was_there' => $schema->boolean()->description('True adds the user’s own contact to the participants, false removes it (refused when recorded for that contact); left out, it follows the participants. Last in touch moves only when true and the type allows.'),
            'is_in_person' => $schema->boolean()->nullable()->description('Met the participants in person; left out, the type suggests it. Unspecified is not remote.'),
            'fields' => $schema->object()->description('Custom values keyed by field id from get-life-event-type-fields; a select field takes its choice id.'),
            'year_is_unknown' => $schema->object()->description('True when a date year is unknown, keyed by field id.'),
            'month_is_unknown' => $schema->object()->description('True when a date month is unknown too, keyed by field id.'),
            'calendars' => $schema->object()->description('Calendar id from list-calendars, keyed by field id; without one a date keeps its calendar. A date in another calendar goes in fields as {year or null, month, day, is_leap_month}; get-calendar-year gives its months.'),
        ];
    }
}
