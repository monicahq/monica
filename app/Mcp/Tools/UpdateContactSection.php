<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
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

#[Description("Write one section of a contact and its dates' reminders.")]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class UpdateContactSection extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.contacts.sections.update';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'vault' => ['required', 'string'],
            'contact' => ['required', 'string'],
            'section' => ['required'],
        ]);

        $vault = $this->vault($request, $validated['vault']);
        $contact = $this->contact($vault, $validated['contact']);
        $section = $this->section($contact->structureVersion, (string) $validated['section']);

        return $this->answerThroughApi($request, $vault->uuid, $contact->uuid, (string) $section->id);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'vault' => $schema->string()->description('From list-vaults.')->required(),
            'contact' => $schema->string()->description('From list-contacts.')->required(),
            'section' => $schema->integer()->description('From get-template-version.')->required(),
            'fields' => $schema->object()->description('Values keyed by field id. Address: {po_box, extended, street, city, region, postal_code, country}; country is a list-countries code, a favourite country id, "keep", or "" for none; country_name is for an unlisted place. Repeating field: rows {id (omit for new), values, labels, label_wordings, unknown_year, keyed by child field id}: [{"values": {"13": "+1 570 555 0100"}, "labels": {"13": 4}}]. Unknown keys and fields are refused.'),
            'calendars' => $schema->object()->description('By field id, from list-calendars; left out, a date keeps its calendar. In another calendar, fields takes {year or null, month, day, is_leap_month}, months from get-calendar-year.'),
            'labels' => $schema->object()->description('Label id from list-value-lists, keyed by field id.'),
            'label_wordings' => $schema->object()->description('Open label wording, keyed by field id.'),
            'year_is_unknown' => $schema->object()->description('By field id, true when its year is unknown.'),
            'month_is_unknown' => $schema->object()->description('By field id, true when its month is unknown too.'),
            'new_choices' => $schema->object()->description('Multiple choice wordings to add and pick, keyed by field id.'),
            'reminders' => $schema->object()->description('Date reminders keyed by field id, null removes one: {cadence (once, weekly, monthly, yearly; default yearly), interval, time (HH:MM, default 09:00), timezone, name}; {} is yearly. One left out stays; it need not be in fields.'),
        ];
    }
}
