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

#[Description('Read the months of one year of a calendar, in the order they come: number, whether it is the leap month, name and number of days. A leap month carries the number of the month it doubles.')]
#[IsReadOnly]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class GetCalendarYear extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.calendars.years.show';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'calendar' => ['required', 'string'],
            'year' => ['required', 'integer', 'between:1,9999'],
        ]);

        $calendar = CalendarSystemEnum::tryFrom($validated['calendar']) ?? throw $this->doesNotExist(__('That calendar does not exist.'));

        return $this->answerThroughApi($request, $calendar, (int) $validated['year']);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'calendar' => $schema->string()->description('The id of the calendar, as list-calendars gives it.')->required(),
            'year' => $schema->integer()->description('The year, in the calendar\'s own numbering.')->required(),
        ];
    }
}
