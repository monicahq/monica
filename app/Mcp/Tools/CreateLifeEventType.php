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

#[Description('Create a life event type in a category. Give it fields with replace-life-event-type-fields.')]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class CreateLifeEventType extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.lifeEventTypes.create';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'life_event_category_id' => ['required', 'string'],
        ]);

        $this->lifeEventCategory($request, $validated['life_event_category_id']);

        return $this->answerThroughApi($request);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'life_event_category_id' => $schema->string()->description('The id from list-life-event-categories.')->required(),
            'name' => $schema->string()->description('Name, such as Ran a marathon.')->required(),
            'description' => $schema->string()->nullable()->description('What it is for, in a sentence.'),
            'icon' => $schema->string()->nullable()->enum(Section::ICONS)->description('Icon.'),
            'colour' => $schema->string()->nullable()->enum(VaultColourEnum::values())->description('Colour.'),
            'updates_last_in_touch' => $schema->boolean()->description('Whether the interface ticks “I was there” by default for its life events. Default true.'),
            'is_in_person' => $schema->boolean()->nullable()->description('Whether its life events usually happen in person; null when it depends. Only a default for new ones.'),
        ];
    }
}
