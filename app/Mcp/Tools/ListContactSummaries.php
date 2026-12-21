<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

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

#[Description('Every contact of a vault, a page at a time, with only id, name, partial, archived and deceased; archived ones only when asked. Use it to see everybody or check a person exists.')]
#[IsReadOnly]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class ListContactSummaries extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.contactSummaries';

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
        $default = (int) config('monica.api_default_contact_summaries_per_page');
        $maximum = (int) config('monica.api_maximum_contact_summaries_per_page');

        return [
            'vault' => $schema->string()->description('The id from list-vaults.')->required(),
            'filter' => $schema->string()->enum(['partial', 'full'])->description('partial or full only. Default both.'),
            'archived' => $schema->string()->enum(['excluded', 'included'])->description('included adds archived contacts.'),
            'deceased' => $schema->string()->enum([Contact::LIVING, Contact::DECEASED])->description('Living or deceased only.'),
            'page' => $schema->integer()->description('Page, from 1.'),
            'per_page' => $schema->integer()->description("Default {$default}, at most {$maximum}."),
        ];
    }
}
