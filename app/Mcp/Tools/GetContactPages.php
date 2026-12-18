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

#[Description('Read the pages of one contact as its template shapes them: every page, its sections, and each field with its value. A field gives value, the wording the contact page shows, and input, the value as update-contact-section takes it back (input.value in fields, input.label_id in labels, input.label_wording in label_wordings, input.year_is_unknown and input.month_is_unknown under the same keys, all keyed by the id of the field). A recurring date adds input.calendar (sent in calendars), input.calendar_date (its year, month, day and is_leap_month in that calendar, sent in fields in place of a date, null for a Gregorian date) and input.next_occurrence_on, the next Gregorian day it comes round on. For a date in another calendar, send input.calendar_date in fields and input.calendar in calendars, never input.value: it is null when the year is unknown, and null clears the date. A repeating field lists its rows, each with the values of its own fields. To draw a field without reading its wording, a multiple choice gives the labels picked in choices, an address its lines in address_lines, a date the sentence of the active reminder that follows it in reminder, a relation the contact or record it points to in record (type, id, name, initials, avatar_colour, is_partial, entity_type), and a file, image or avatar its mime_type, size in bytes and content, the API address its bytes are read from. A divider, a heading and a help text are listed in their place with stores_value false and no value; help_text holds the words of a help text. To build the input of a field, offer says what it takes: items (id, label, is_active, takes_wording) for a choice or the labels of an email, phone or address, takes_new_choices for a multiple choice, min and max for a number, accepted_mime_types, max_file_size in bytes and uploads_available for a file or image, relation (contact, or entity with its entity_type, null for any kind), rows_min, rows_max and fields, the fields of a row, for a repeating field, takes_reminder and year_may_be_unknown for a date. reminder_input gives the active reminder of a date (cadence, interval, time, timezone, name) as update-contact-section takes it in reminders, name null for the default one. The values of sensitive fields are given only to a key holding the sensitive fields scope. A sensitive field hidden from the key gives neither offer nor reminder_input. The id of a section is the one update-contact-section takes.')]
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
            'vault' => $schema->string()->description('The id of the vault, as list-vaults gives it.')->required(),
            'contact' => $schema->string()->description('The id of the contact, as list-contacts gives it.')->required(),
        ];
    }
}
