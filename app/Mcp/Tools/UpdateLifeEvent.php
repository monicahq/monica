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

#[Description('Change a life event. fields replaces its custom values, except sensitive ones you cannot see.')]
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
            'vault' => $schema->string()->description('From list-vaults.')->required(),
            'life_event' => $schema->string()->description('From list-life-events.')->required(),
            'life_event_type' => $schema->string()->description('Another one, from list-life-event-types. Old custom values are dropped.'),
            'happened_on' => $schema->string()->description('YYYY-MM-DD.'),
            'participants' => $schema->array()->items($schema->string())->description('Who was there, from list-contacts; replaces the list. The first must stay the same.'),
            'title' => $schema->string()->nullable(),
            'narrative' => $schema->string()->nullable(),
            'location' => $schema->string()->nullable()->description('Free text.'),
            'duration_in_minutes' => $schema->integer()->nullable(),
            'user_was_there' => $schema->boolean()->description('True adds the user’s own contact to the participants, false removes it (refused when recorded for that contact). Last in touch moves only when true and the type allows.'),
            'is_in_person' => $schema->boolean()->nullable()->description('Met in person; null clears it. Unspecified is not remote.'),
            'fields' => $schema->object()->nullable()->description('By field id from get-life-event. A repeating group takes [{id, values}], id being its row there, values by field id.'),
            'year_is_unknown' => $schema->object()->description('By field id, true when its year is unknown.'),
            'month_is_unknown' => $schema->object()->description('By field id, true when its month is unknown too.'),
            'calendars' => $schema->object()->description('By field id, from list-calendars; left out, a date keeps its calendar. Date shape as in create-life-event.'),
        ];
    }
}
