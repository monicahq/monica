<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Components;

use App\Enums\CalendarSystemEnum;
use App\Helpers\CalendarDate;
use App\Models\User;
use App\ViewModels\CalendarDateControlViewModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class FieldCalendarDateTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_keeps_the_gregorian_control_and_offers_another_calendar_behind_a_button(): void
    {
        $rendered = (string) $this->render(new CalendarDate(calendar: CalendarSystemEnum::Gregorian, year: null, month: null, day: null));

        $this->assertStringContainsString('x-data="calendarDate(', $rendered);
        $this->assertStringContainsString('Use another calendar', $rendered);
        $this->assertStringContainsString('role="group" aria-label="Birthday"', $rendered);
        $this->assertStringContainsString('name="calendars[1]"', $rendered);
        $this->assertStringContainsString('value="gregorian"', $rendered);
        $this->assertStringContainsString('Gregorian control', $rendered);
        $this->assertStringContainsString('aria-controls="field-1-calendar-choice"', $rendered);
        $this->assertStringContainsString('aria-expanded="false"', $rendered);
        $this->assertStringContainsString('id="field-1-calendar-choice"', $rendered);
    }

    #[Test]
    public function it_shows_the_other_calendar_opened_and_says_so_when_the_date_cannot_be_worked_out(): void
    {
        $rendered = (string) $this->render(new CalendarDate(calendar: CalendarSystemEnum::Hebrew, year: 5784, month: 6, day: 14));

        $this->assertStringContainsString('aria-expanded="true"', $rendered);
        $this->assertStringContainsString('This date could not be worked out. Check it, or try again.', $rendered);
    }

    #[Test]
    public function it_posts_the_parts_of_a_date_written_in_another_calendar(): void
    {
        $rendered = (string) $this->render(new CalendarDate(calendar: CalendarSystemEnum::Hebrew, year: 5784, month: 6, day: 14));

        $this->assertStringContainsString('name="fields[1][year]"', $rendered);
        $this->assertStringContainsString('name="fields[1][month]"', $rendered);
        $this->assertStringContainsString('name="fields[1][is_leap_month]"', $rendered);
        $this->assertStringContainsString('name="fields[1][day]"', $rendered);
        $this->assertStringContainsString('aria-live="polite"', $rendered);
        $this->assertStringContainsString('value="hebrew"', $rendered);
    }

    #[Test]
    public function it_ties_the_help_and_the_error_of_the_field_to_the_calendar_controls(): void
    {
        $rendered = (string) $this->render(new CalendarDate(calendar: CalendarSystemEnum::Hebrew, year: 5784, month: 6, day: 14), help: 'The day Dwight was born', error: 'This day does not exist in that month.');

        $this->assertStringContainsString('id="field-1-calendar-help"', $rendered);
        $this->assertStringContainsString('The day Dwight was born', $rendered);
        $this->assertSame(2, substr_count($rendered, 'aria-describedby="field-1-calendar-help field-1-calendar-error"'));
        $this->assertStringContainsString("'field-1-calendar-help field-1-calendar-error field-1-calendar-next'", $rendered);
    }

    private function render(CalendarDate $date, ?string $help = null, ?string $error = null): mixed
    {
        $this->actingAs($user = User::factory()->create());

        return $this->blade(
            '<x-field-calendar-date id="field-1" name="fields[1]" calendar-name="calendars[1]" label="Birthday" date-id="field-1" :state="$state" :calendars="$calendars" :help="$help" :error="$error">Gregorian control</x-field-calendar-date>',
            [
                'state' => new CalendarDateControlViewModel(user: $user, date: $date)->toArray(),
                'calendars' => CalendarDateControlViewModel::calendars(),
                'help' => $help,
                'error' => $error,
            ],
        );
    }
}
