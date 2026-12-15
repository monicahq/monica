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

#[Description('Rename a value of a value list. Everything that already has it shows the new wording. The change is written to the account log.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class UpdateValueListItem extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.valueLists.items.update';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'value_list' => ['required'],
            'value_list_item' => ['required'],
        ]);

        $valueList = $this->valueList($request, (string) $validated['value_list']);
        $item = $this->valueListItem($valueList, (string) $validated['value_list_item']);

        return $this->answerThroughApi($request, (string) $valueList->id, (string) $item->id);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'value_list' => $schema->integer()->description('The id of the value list, as list-value-lists gives it.')->required(),
            'value_list_item' => $schema->integer()->description('The id of the value, as list-value-lists gives it among the items of its list.')->required(),
            'label' => $schema->string()->description('The wording of the value, up to 255 characters. Required, except on the countries list, where country_code may stand in its place, and on the currencies list, where currency_code may.'),
            'country_code' => $schema->string()->description('On the countries list only: a two letter country code, as list-countries gives it. Refused on any other list.'),
            'currency_code' => $schema->string()->description('On the currencies list only: a three letter ISO 4217 currency code, such as IDR. Required there for a new value; refused on any other list and when the code is already on the list.'),
        ];
    }
}
