<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Helpers\FlagState;
use App\Models\User;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Record a life event on a group, such as an outing, with the members who were there. It shows on the group page and on the timeline of each of them.')]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class CreateGroupLifeEvent extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.groups.lifeEvents.create';

    public function shouldRegister(Request $request): bool
    {
        $user = $request->user();

        return $user instanceof User && FlagState::isOn('groups', $user->account);
    }

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'vault' => ['required', 'string'],
            'group' => ['required', 'string'],
            'life_event_type' => ['required', 'string'],
            'participants' => ['required', 'array', 'min:1'],
            'participants.*' => ['string'],
        ]);

        $vault = $this->vault($request, $validated['vault']);
        $group = $this->group($vault, $validated['group']);
        $this->lifeEventType($request, $validated['life_event_type']);

        foreach ($validated['participants'] as $participant) {
            $this->contact($vault, $participant);
        }

        return $this->answerThroughApi($request, $vault->uuid, $group->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'vault' => $schema->string()->description('The id from list-vaults.')->required(),
            'group' => $schema->string()->description('The id from list-groups.')->required(),
            'life_event_type' => $schema->string()->description('The id from list-life-event-types. Not a type switched off.')->required(),
            'happened_on' => $schema->string()->description('YYYY-MM-DD.')->required(),
            'participants' => $schema->array()->items($schema->string())->description('The ids of the contacts who were there, from list-contacts. The first is the person it is recorded for.')->required(),
            'title' => $schema->string()->nullable()->description('Title; defaults to the type name.'),
            'narrative' => $schema->string()->nullable()->description('What happened.'),
            'location' => $schema->string()->nullable()->description('Where it happened.'),
            'duration_in_minutes' => $schema->integer()->nullable(),
            'is_in_person' => $schema->boolean()->nullable()->description('Met the participants in person; left out, the type suggests it. Unspecified is not remote.'),
            'fields' => $schema->object()->description('Custom values keyed by field id from get-life-event-type-fields; a select field takes its choice id.'),
            'year_is_unknown' => $schema->object()->description('As in create-life-event.'),
            'month_is_unknown' => $schema->object()->description('As in create-life-event.'),
            'calendars' => $schema->object()->description('As in create-life-event.'),
        ];
    }
}
