<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\FieldTypeEnum;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Replace the field groups, ungrouped fields, or both, of a life event type; a list left out is kept. A field sent with its key keeps its identity; one missing from a sent list is removed.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class ReplaceLifeEventTypeFields extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.lifeEventTypes.fields.update';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'life_event_type' => ['required', 'string'],
        ]);

        $lifeEventType = $this->lifeEventType($request, $validated['life_event_type']);

        return $this->answerThroughApi($request, $lifeEventType->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        $field = 'Each field: key (from get-life-event-type-fields; omit if new), label, type (one of: '.implode(', ', array_column(FieldTypeEnum::cases(), 'value')).'), is_required, help_text, settings (object of strings; max_length, min, max, decimals, max_choices, repeat_min, repeat_max are whole numbers; relation_target is contact or entity:{entity type id}), choices (strings).';

        return [
            'life_event_type' => $schema->string()->description('The id from list-life-event-types.')->required(),
            'groups' => $schema->array()->items($schema->object())->nullable()->description("Each group: placement_id (from get-life-event-type-fields; omit if new), name, fields. {$field}"),
            'fields' => $schema->array()->items($schema->object())->nullable()->description('Ungrouped fields, shown first, each shaped as in groups.'),
        ];
    }
}
