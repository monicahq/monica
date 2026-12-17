<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\VaultColourEnum;
use App\Models\Section;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Rename a kind of life event, change its description, icon or colour, or move it to another category. Whether it is offered changes with set-life-event-type-activation. The change is written to the account log.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class UpdateLifeEventType extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.lifeEventTypes.update';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'life_event_type' => ['required', 'string'],
            'life_event_category_id' => ['nullable', 'string'],
        ]);

        if (isset($validated['life_event_category_id'])) {
            $this->lifeEventCategory($request, $validated['life_event_category_id']);
        }

        $lifeEventType = $this->lifeEventType($request, $validated['life_event_type']);

        return $this->answerThroughApi($request, $lifeEventType->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'life_event_type' => $schema->string()->description('The id of the life event type, as list-life-event-types gives it.')->required(),
            'life_event_category_id' => $schema->string()->description('The id of the category to move it to, as list-life-event-categories gives it.'),
            'name' => $schema->string()->description('The new name.'),
            'description' => $schema->string()->nullable()->description('A sentence saying what it is for.'),
            'icon' => $schema->string()->nullable()->enum(Section::ICONS)->description('The icon shown next to it.'),
            'colour' => $schema->string()->nullable()->enum(VaultColourEnum::values())->description('The colour it is drawn in.'),
            'updates_last_in_touch' => $schema->boolean()->description('Whether the interface starts “I was there” on when one of its life events is recorded. Only the answer on each life event moves Last in touch, so changing it never changes a life event already recorded.'),
            'is_in_person' => $schema->boolean()->nullable()->description('Whether its life events usually happen in person: true, false for remotely, null when it depends on the event. It only suggests the answer when a life event is recorded and never changes the ones already recorded.'),
        ];
    }
}
