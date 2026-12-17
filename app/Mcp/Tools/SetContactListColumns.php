<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\ContactListColumnSourceEnum;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Set the columns the people screen of a vault shows beside the name.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class SetContactListColumns extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.contactListColumns.update';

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
            'columns' => $schema->array()->items($schema->object())->description('Columns after the name, in order, replacing the current set; [] restores defaults. Each: source (one of: '.implode(', ', array_column(ContactListColumnSourceEnum::cases(), 'value')).'), section (uuid) and field_key for source field, heading (null for default), is_visible. Email, phone and birthday use their own source.')->required(),
        ];
    }
}
