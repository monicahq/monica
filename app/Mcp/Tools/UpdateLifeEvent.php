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

#[Description('Change a life event. fields replaces its custom values, except sensitive ones, kept unless given.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class UpdateLifeEvent extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.lifeEvents.update';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'vault' => ['required', 'string'],
            'life_event' => ['required', 'string'],
        ]);

        $vault = $this->vault($request, $validated['vault']);
        $lifeEvent = $this->lifeEvent($vault, $validated['life_event']);

        return $this->answerThroughApi($request, $vault->uuid, $lifeEvent->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'vault' => $schema->string()->description('The id from list-vaults.')->required(),
            'life_event' => $schema->string()->description('The id from list-life-events.')->required(),
            'life_event_type' => $schema->string()->description('The id of another type, from list-life-event-types. Old custom values are dropped.'),
            'happened_on' => $schema->string()->description('YYYY-MM-DD.'),
            'participants' => $schema->array()->items($schema->string())->description('The ids of the contacts who were there, from list-contacts; replaces the list. The first must stay the same.'),
            'title' => $schema->string()->nullable()->description('A title.'),
            'narrative' => $schema->string()->nullable()->description('What happened.'),
            'location' => $schema->string()->nullable()->description('Where it happened.'),
            'duration_in_minutes' => $schema->integer()->nullable()->description('Duration in minutes.'),
            'user_was_there' => $schema->boolean()->description('True adds the user’s own contact to the participants, false removes it (refused when recorded for that contact). Last in touch moves only when true and the type allows.'),
            'is_in_person' => $schema->boolean()->nullable()->description('Met the participants in person; null clears it. Unspecified is not remote.'),
            'fields' => $schema->object()->nullable()->description('Custom values by field id from get-life-event. A repeating group takes a list of {id, values} (id: the row from get-life-event; values by field id).'),
            'year_is_unknown' => $schema->object()->description('True when a date year is unknown, keyed by field id.'),
            'month_is_unknown' => $schema->object()->description('True when a date month is unknown too, keyed by field id.'),
            'calendars' => $schema->object()->description('Calendar id from list-calendars, keyed by field id; without one a date keeps its calendar. A date in another calendar goes in fields as {year or null, month, day, is_leap_month}; get-calendar-year gives its months.'),
        ];
    }
}
