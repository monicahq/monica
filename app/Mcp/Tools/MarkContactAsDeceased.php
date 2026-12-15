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

#[Description('Mark a contact as deceased. Nothing about them is deleted or archived. Keep in touch is paused, the birthday reminder is suspended unless kept, and every other reminder is kept unless suspended. A life event and a yearly reminder on the anniversary are optional, and everything is applied at once.')]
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
            'vault' => $schema->string()->description('The id of the vault, as list-vaults gives it.')->required(),
            'contact' => $schema->string()->description('The id of the contact, as list-contacts gives it.')->required(),
            'day' => $schema->integer()->nullable()->description('The day of death, 1 to 31, or null when unknown.'),
            'month' => $schema->integer()->nullable()->description('The month of death, 1 to 12, or null when unknown.'),
            'year' => $schema->integer()->nullable()->description('The year of death, four digits, or null when unknown. A month alone needs a year.'),
            'reminders' => $schema->object()->description('What happens to each active reminder, keyed by the reminder id list-contact-reminders gives, each keep or suspend. A reminder left out follows the default.'),
            'life_event' => $schema->object([
                'type' => $schema->string()->description('The id of a life event type, as list-life-event-types gives it.'),
                'existing' => $schema->string()->description('The id of an existing life event involving this contact. Choose this alone to keep the existing event.'),
                'type_name' => $schema->string()->description('The name of a new life event type to create, when no type is given.'),
            ])->description('Record the death as a life event on the date of death. Needs at least the year. Last in touch does not move.'),
            'remembrance' => $schema->boolean()->description('True to add a reminder every year on the anniversary. Needs the day and the month.'),
        ];
    }
}
