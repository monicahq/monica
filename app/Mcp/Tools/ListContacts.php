<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\ContactGroupingEnum;
use App\Enums\ContactSortEnum;
use App\Enums\SortDirectionEnum;
use App\Models\Contact;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('List the contacts of one vault, a page at a time, optionally narrowed by a search, a grouping, contact categories or groups of the vault. Each contact comes with the columns the vault shows in its list.')]
#[IsReadOnly]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class ListContacts extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.contacts';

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
        $default = (int) config('monica.api_default_items_per_page');
        $maximum = (int) config('monica.api_maximum_items_per_page');

        return [
            'vault' => $schema->string()->description('The id of the vault, as list-vaults gives it.')->required(),
            'query' => $schema->string()->description('Words to search the contacts of the vault for.'),
            'filter' => $schema->string()->enum(ContactGroupingEnum::values())->description('Only the contacts of one grouping. all, the default, leaves out archived contacts and people without a record of their own; names-only lists only the people without a record of their own; favourites lists only the favourites.'),
            'sort' => $schema->string()->enum(ContactSortEnum::values())->description('What the list is ordered by.'),
            'direction' => $schema->string()->enum(SortDirectionEnum::values())->description('The direction of the order.'),
            'categories' => $schema->array()->items($schema->integer())->description('The ids of contact categories, as list-contact-categories gives them; only the people holding any of them.'),
            'groups' => $schema->array()->items($schema->string())->description('The ids of groups of the vault, as list-groups gives them; only the people who are current members of any of them.'),
            'deceased' => $schema->string()->enum([Contact::LIVING, Contact::DECEASED])->description('Limit the list to living or deceased contacts.'),
            'page' => $schema->integer()->description('The page to read, starting at 1.'),
            'per_page' => $schema->integer()->description("How many contacts a page holds: {$default} unless asked, {$maximum} at most."),
        ];
    }
}
