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

#[Description('List the people a smart list gathers, a page at a time, or the problem holding it back.')]
#[IsReadOnly]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class ListSmartListContacts extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.smartLists.contacts';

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
        $default = (int) config('monica.api_default_items_per_page');
        $maximum = (int) config('monica.api_maximum_items_per_page');

        return [
            'vault' => $schema->string()->description('The id from list-vaults.')->required(),
            'smart_list' => $schema->string()->description('The id from list-smart-lists.')->required(),
            'query' => $schema->string()->description('Name or nickname contains.'),
            'sort' => $schema->string()->enum(ContactSortEnum::values())->description('Order, as set-smart-list-view takes it.'),
            'direction' => $schema->string()->enum(['asc', 'desc'])->description('Sort direction.'),
            'page' => $schema->integer()->description('Page, from 1.'),
            'per_page' => $schema->integer()->description("Default {$default}, at most {$maximum}."),
        ];
    }
}
