<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\CalendarSystemEnum;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('List the next Gregorian days a date written in a calendar comes round on, following that calendar\'s customs, and its Gregorian equivalent when the year is given.')]
#[IsReadOnly]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class ListCalendarOccurrences extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.calendars.occurrences';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'calendar' => ['required', 'string'],
        ]);

        $calendar = CalendarSystemEnum::tryFrom($validated['calendar']) ?? throw $this->doesNotExist(__('That calendar does not exist.'));

        return $this->answerThroughApi($request, $calendar);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'calendar' => $schema->string()->description('The id of the calendar, as list-calendars gives it.')->required(),
            'month' => $schema->integer()->description('The month, from 1 to 12.')->required(),
            'day' => $schema->integer()->description('The day, from 1 to 31.')->required(),
            'is_leap_month' => $schema->boolean()->description('Whether the month is the leap month. False when left out.'),
            'year' => $schema->integer()->description('The year, in the calendar\'s own numbering, to get the Gregorian equivalent of the date itself.'),
            'from' => $schema->string()->description('The first day to look from, as Y-m-d. Today in the user\'s time zone when left out.'),
            'count' => $schema->integer()->description('How many days to give, from 1 to 10. One when left out.'),
        ];
    }
}
