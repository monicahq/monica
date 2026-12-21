<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\ContactSortEnum;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Set the order, direction and hidden columns of a smart list.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class SetSmartListView extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.smartLists.view.update';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'vault' => ['required', 'string'],
            'smart_list' => ['required', 'string'],
        ]);

        $vault = $this->vault($request, $validated['vault']);
        $smartList = $this->smartList($vault, $validated['smart_list']);

        return $this->answerThroughApi($request, $vault->uuid, $smartList->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'vault' => $schema->string()->description('The id from list-vaults.')->required(),
            'smart_list' => $schema->string()->description('The id from list-smart-lists.')->required(),
            'sort' => $schema->string()->nullable()->enum(ContactSortEnum::values())->description('People list order.'),
            'direction' => $schema->string()->nullable()->enum(['asc', 'desc'])->description('Sort direction.'),
            'hidden_column_ids' => $schema->array()->items($schema->integer())->description('The ids from get-contact-list-columns to hide.'),
        ];
    }
}
