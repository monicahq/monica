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

#[Description('A contact page by page as its template shapes it. Each field gives value (as shown) and input as update-contact-section takes it, keyed by field id: input.value in fields, input.label_id in labels, input.label_wording in label_wordings, input.year_is_unknown and input.month_is_unknown. A recurring date adds input.calendar (for calendars), input.calendar_date ({year, month, day, is_leap_month}, null when Gregorian) and input.next_occurrence_on; for another calendar send input.calendar_date in fields, never input.value (null when the year is unknown; null clears the date). offer says what a field accepts, such as items, whose ids labels takes; reminder_input is the active reminder of a date as reminders takes it. Fields with stores_value false (dividers, headings, help texts) hold no value. Sensitive values need the sensitive fields scope; a hidden sensitive field gives neither offer nor reminder_input. Section ids are those update-contact-section takes.')]
#[IsReadOnly]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class GetContactPages extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.contacts.pages.show';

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
        ];
    }
}
