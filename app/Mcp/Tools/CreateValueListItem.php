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

#[Description('Add a value at the end of a value list. A list taking no choices of its own refuses it.')]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class CreateValueListItem extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.valueLists.items.create';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'value_list' => ['required'],
        ]);

        $valueList = $this->valueList($request, (string) $validated['value_list']);

        return $this->answerThroughApi($request, (string) $valueList->id);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'value_list' => $schema->integer()->description('The id from list-value-lists.')->required(),
            'label' => $schema->string()->description('Up to 255 characters. Required unless country_code or currency_code is given on those lists.'),
            'country_code' => $schema->string()->description('Countries list only: code from list-countries.'),
            'currency_code' => $schema->string()->description('Currencies list only: ISO 4217 code such as IDR; required there for a new value, refused if already listed.'),
        ];
    }
}
