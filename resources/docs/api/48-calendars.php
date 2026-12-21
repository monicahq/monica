<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

$limit = 'Sixty requests per minute, per user, shared by every key and device.';

$refusals = 'A date its calendar does not hold answers 422, with one of these sentences: This calendar covers :from to :to only. This calendar has no leap month. This year has no leap month :month. This day does not exist in that month.';

return [
    'name' => 'Calendars',
    'description' => 'A recurring date, such as a birthday, can be written in another calendar than the Gregorian one: Chinese, Korean, Hebrew, Islamic civil, Islamic Umm al-Qura or Persian. These endpoints say what each calendar holds, so a client can offer the right months and days and show when a date comes round. To write a date in another calendar, send calendars beside fields, as Update a section of a contact explains.',
    'sections' => [
        [
            'id' => 'calendars-index',
            'returnFields' => [
                ['name' => 'data', 'type' => 'array', 'description' => 'Every calendar a recurring date can be written in.'],
                ['name' => 'data[]', 'type' => 'object', 'description' => 'One calendar.'],
                ['name' => 'data[].id', 'type' => 'string', 'description' => 'What calendars takes: gregorian, chinese, dangi, hebrew, islamic-civil, islamic-umalqura or persian.'],
                ['name' => 'data[].name', 'type' => 'string', 'description' => 'Its name in the language of the request.'],
                ['name' => 'data[].supported_from', 'type' => 'integer', 'description' => 'The first year it covers, in its own numbering.'],
                ['name' => 'data[].supported_to', 'type' => 'integer', 'description' => 'The last year it covers, in its own numbering.'],
                ['name' => 'data[].has_leap_months', 'type' => 'boolean', 'description' => 'Whether some of its years have a month twice.'],
            ],
            'title' => 'List calendars',
            'label' => 'List calendars',
            'method' => 'GET',
            'path' => '/calendars',
            'description' => 'List the calendars a recurring date can be written in, Gregorian first.',
            'body' => [
                'Years are given in the calendar\'s own numbering. A date outside the years a calendar covers is refused rather than guessed.',
            ],
            'rateLimit' => $limit,
            'returns' => 'Every calendar, not paged, the same for every account.',
            'response' => [
                'data' => [
                    ['id' => 'gregorian', 'name' => 'Gregorian calendar', 'supported_from' => 1, 'supported_to' => 9999, 'has_leap_months' => false],
                    ['id' => 'chinese', 'name' => 'Chinese calendar', 'supported_from' => 1901, 'supported_to' => 2099, 'has_leap_months' => true],
                ],
            ],
        ],
        [
            'id' => 'calendars-years-show',
            'returnFields' => [
                ['name' => 'data', 'type' => 'object', 'description' => 'The year.'],
                ['name' => 'data.calendar', 'type' => 'string', 'description' => 'The calendar asked for.'],
                ['name' => 'data.year', 'type' => 'integer', 'description' => 'The year asked for.'],
                ['name' => 'data.months', 'type' => 'array', 'description' => 'Its months, in the order they come.'],
                ['name' => 'data.months[]', 'type' => 'object', 'description' => 'One month.'],
                ['name' => 'data.months[].month', 'type' => 'integer', 'description' => 'Its number, from 1 to 12. A leap month carries the number of the month it doubles.'],
                ['name' => 'data.months[].is_leap_month', 'type' => 'boolean', 'description' => 'Whether it is the leap month.'],
                ['name' => 'data.months[].name', 'type' => 'string', 'description' => 'Its name in the language of the request.'],
                ['name' => 'data.months[].days', 'type' => 'integer', 'description' => 'How many days it has that year.'],
            ],
            'title' => 'Get the months of a year',
            'label' => 'Get a year',
            'method' => 'GET',
            'path' => '/calendars/{calendar}/years/{year}',
            'examplePath' => '/calendars/hebrew/years/5784',
            'description' => 'Get the months of one year of a calendar, with the number of days of each.',
            'body' => [
                'A year with a leap month lists it beside the month it doubles: in the Hebrew year 5784, Adar I comes before Adar II.',
            ],
            'rateLimit' => $limit,
            'pathParams' => [
                ['name' => 'calendar', 'type' => 'string', 'required' => true, 'description' => 'The calendar, as List calendars names it. Another value answers 404.'],
                ['name' => 'year', 'type' => 'integer', 'required' => true, 'description' => 'The year, in the calendar\'s own numbering.'],
            ],
            'returns' => 'The months of the year. A year the calendar does not cover answers 422 with This calendar covers :from to :to only.',
            'response' => [
                'data' => [
                    'calendar' => 'hebrew',
                    'year' => 5784,
                    'months' => [
                        ['month' => 5, 'is_leap_month' => false, 'name' => 'Shevat', 'days' => 30],
                        ['month' => 6, 'is_leap_month' => true, 'name' => 'Adar I', 'days' => 30],
                        ['month' => 6, 'is_leap_month' => false, 'name' => 'Adar II', 'days' => 29],
                    ],
                ],
            ],
        ],
        [
            'id' => 'calendars-occurrences-index',
            'returnFields' => [
                ['name' => 'data', 'type' => 'object', 'description' => 'The days the date falls on.'],
                ['name' => 'data.calendar', 'type' => 'string', 'description' => 'The calendar asked for.'],
                ['name' => 'data.gregorian_equivalent', 'type' => 'string', 'description' => 'The Gregorian day of the date itself, as Y-m-d, or null when the year is not given.'],
                ['name' => 'data.occurrences', 'type' => 'array', 'description' => 'The next Gregorian days it comes round on, as Y-m-d, from the day given.'],
                ['name' => 'data.occurrences[]', 'type' => 'string', 'description' => 'One day, as Y-m-d, the earliest first.'],
            ],
            'title' => 'List the days a date comes round',
            'label' => 'List occurrences',
            'method' => 'GET',
            'path' => '/calendars/{calendar}/occurrences',
            'examplePath' => '/calendars/chinese/occurrences?month=1&day=15&count=3',
            'description' => 'List the next Gregorian days a date written in a calendar comes round on, following that calendar\'s customs.',
            'body' => [
                'A day a year does not have moves as the calendar does: the 30th of a short lunar month falls on the 29th, a leap month falls in its ordinary month in a year without one.',
                $refusals,
            ],
            'rateLimit' => $limit,
            'pathParams' => [
                ['name' => 'calendar', 'type' => 'string', 'required' => true, 'description' => 'The calendar, as List calendars names it. Another value answers 404.'],
            ],
            'queryParams' => [
                ['name' => 'month', 'type' => 'integer', 'required' => true, 'description' => 'The month, from 1 to 12.'],
                ['name' => 'day', 'type' => 'integer', 'required' => true, 'description' => 'The day, from 1 to 31.'],
                ['name' => 'is_leap_month', 'type' => 'boolean', 'required' => false, 'description' => 'Whether the month is the leap month.', 'default' => 'false'],
                ['name' => 'year', 'type' => 'integer', 'required' => false, 'description' => 'The year, in the calendar\'s own numbering, from 1 to 9999, to get the Gregorian equivalent of the date itself.'],
                ['name' => 'from', 'type' => 'string', 'required' => false, 'description' => 'The first day to look from, as Y-m-d. Today in the user\'s time zone when left out.'],
                ['name' => 'count', 'type' => 'integer', 'required' => false, 'description' => 'How many days to give, from 1 to 10.', 'default' => '1'],
            ],
            'returns' => 'The Gregorian equivalent and the days the date comes round on.',
            'response' => [
                'data' => [
                    'calendar' => 'chinese',
                    'gregorian_equivalent' => null,
                    'occurrences' => ['2027-02-20', '2028-02-09', '2029-02-27'],
                ],
            ],
        ],
    ],
];
