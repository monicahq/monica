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

#[Description('Mark a contact as deceased, optionally with a life event and a yearly anniversary reminder, all at once.')]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class MarkContactAsDeceased extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.contacts.deceased.create';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'vault' => ['required', 'string'],
            'contact' => ['required', 'string'],
        ]);

        $vault = $this->vault($request, $validated['vault']);
        $contact = $this->contact($vault, $validated['contact']);

        return $this->answerThroughApi($request, $vault->uuid, $contact->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'vault' => $schema->string()->description('The id from list-vaults.')->required(),
            'contact' => $schema->string()->description('The id from list-contacts.')->required(),
            'day' => $schema->integer()->nullable()->description('Day of death, 1 to 31, null when unknown.'),
            'month' => $schema->integer()->nullable()->description('Month of death, 1 to 12, null when unknown.'),
            'year' => $schema->integer()->nullable()->description('Year of death, four digits, null when unknown. A month needs a year.'),
            'reminders' => $schema->object()->description('keep or suspend per active reminder id from list-contact-reminders; others follow the default.'),
            'life_event' => $schema->object([
                'type' => $schema->string()->description('The id from list-life-event-types.'),
                'existing' => $schema->string()->description('Id of an existing life event of this contact; alone, uses that event.'),
                'type_name' => $schema->string()->description('New life event type to create when no type is given.'),
            ])->description('Records the death as a life event. Needs the year.'),
            'remembrance' => $schema->boolean()->description('True adds a yearly anniversary reminder; needs day and month.'),
        ];
    }
}
