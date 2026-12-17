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

#[Description('List the contacts of a vault, a page at a time, with the columns the vault shows.')]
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
            'vault' => $schema->string()->description('The id from list-vaults.')->required(),
            'query' => $schema->string()->description('Search words.'),
            'filter' => $schema->string()->enum(ContactGroupingEnum::values())->description('all (default) omits archived and partial people; names-only keeps partial ones.'),
            'sort' => $schema->string()->enum(ContactSortEnum::values())->description('Sort order.'),
            'direction' => $schema->string()->enum(SortDirectionEnum::values())->description('Sort direction.'),
            'categories' => $schema->array()->items($schema->integer())->description('The ids from list-contact-categories; people holding any.'),
            'groups' => $schema->array()->items($schema->string())->description('The ids from list-groups; current members of any.'),
            'deceased' => $schema->string()->enum([Contact::LIVING, Contact::DECEASED])->description('Living or deceased only.'),
            'page' => $schema->integer()->description('Page, from 1.'),
            'per_page' => $schema->integer()->description("Default {$default}, at most {$maximum}."),
        ];
    }
}
