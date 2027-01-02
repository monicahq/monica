<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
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

#[Description('Change a life event type. set-life-event-type-activation offers it or not.')]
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
            'life_event_type' => $schema->string()->description('From list-life-event-types.')->required(),
            'life_event_category_id' => $schema->string()->description('The new one, from list-life-event-categories.'),
            'name' => $schema->string(),
            'description' => $schema->string()->nullable()->description('What it is for, in a sentence.'),
            'icon' => $schema->string()->nullable()->enum(Section::ICONS),
            'colour' => $schema->string()->nullable()->enum(VaultColourEnum::values()),
            'updates_last_in_touch' => $schema->boolean()->description('Whether “I was there” starts ticked for its life events.'),
            'is_in_person' => $schema->boolean()->nullable()->description('Default for new life events; null when it depends.'),
        ];
    }
}
