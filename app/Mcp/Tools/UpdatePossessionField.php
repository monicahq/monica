<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\PossessionFieldKindEnum;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description("Rename a possession type's field, change its kind or set its choices. No longer a choice field, it loses its choices. A removed choice also leaves every possession holding it, for good.")]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class UpdatePossessionField extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.possessionFields.update';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'possession_type' => ['required', 'string'],
            'field' => ['required', 'string'],
        ]);

        $possessionType = $this->possessionType($request, $validated['possession_type']);
        $field = $this->possessionField($possessionType, $validated['field']);

        return $this->answerThroughApi($request, $possessionType->uuid, $field->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'possession_type' => $schema->string()->description('From list-possession-types.')->required(),
            'field' => $schema->string()->description('From get-possession-type.')->required(),
            'name' => $schema->string(),
            'kind' => $schema->string()->enum(array_column(PossessionFieldKindEnum::cases(), 'value')),
            'options' => $schema->array()->items($schema->string())->nullable()->description('Choices of a choice field, in order, replacing the current ones.'),
        ];
    }
}
