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

#[Description('The next Gregorian days a date in a calendar comes round on, by that calendar\'s customs, and its Gregorian equivalent when the year is given.')]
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
            'calendar' => $schema->string()->description('The id from list-calendars.')->required(),
            'month' => $schema->integer()->description('1 to 12.')->required(),
            'day' => $schema->integer()->description('1 to 31.')->required(),
            'is_leap_month' => $schema->boolean()->description('The leap month; default false.'),
            'year' => $schema->integer()->description('Year in the calendar\'s own numbering, for the Gregorian equivalent of the date itself.'),
            'from' => $schema->string()->description('YYYY-MM-DD to look from; default today in the user\'s time zone.'),
            'count' => $schema->integer()->description('1 to 10; default 1.'),
        ];
    }
}
