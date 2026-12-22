<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Http\Dav;

use App\Enums\CalendarSystemEnum;
use App\Enums\FieldTypeEnum;
use App\Http\Dav\ICalendarWriter;
use App\Models\Contact;
use App\Models\FieldValue;
use App\Models\Reminder;
use App\Models\ReminderOccurrence;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Dav\Structure;
use Tests\TestCase;

final class ICalendarWriterTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_can_remove_events_even_when_the_window_extends_past_the_calendar_table(): void
    {
        [$contact, $value] = $this->recurringDate('1900-01-01', yearIsUnknown: true);
        $value->update([
            'value_date' => null,
            'calendar_system' => CalendarSystemEnum::Korean,
            'calendar_month' => 1,
            'calendar_day' => 15,
        ]);
        CarbonImmutable::setTestNow('2048-01-01');

        $writer = new ICalendarWriter;
        $events = array_keys($writer->datesOf($contact, $value));
        $this->assertNotEmpty($events);
        $this->assertSame([], array_diff($events, $writer->uidsInTheWindow($contact, $value)));
    }

    #[Test]
    public function it_writes_a_recurring_date_as_an_all_day_entry_that_comes_round_every_year(): void
    {
        [$contact, $value] = $this->recurringDate('1984-01-20');

        $written = $this->written($contact, $value);

        $this->assertStringContainsString('BEGIN:VEVENT', $written);
        $this->assertStringContainsString('DTSTART;VALUE=DATE:19840120', $written);
        $this->assertStringContainsString('DTEND;VALUE=DATE:19840121', $written);
        $this->assertStringContainsString('RRULE:FREQ=YEARLY', $written);
        $this->assertStringContainsString('UID:'.$contact->uuid.'-'.$value->id, $written);
        $this->assertStringContainsString('Birthday', $written);
    }

    #[Test]
    public function it_writes_a_date_whose_year_is_unknown_in_this_year(): void
    {
        [$contact, $value] = $this->recurringDate('1900-03-24', yearIsUnknown: true);

        $written = $this->written($contact, $value);

        $this->assertStringContainsString('DTSTART;VALUE=DATE:'.CarbonImmutable::now()->format('Y').'0324', $written);
    }

    #[Test]
    public function it_names_the_entry_after_the_person_and_the_field(): void
    {
        [$contact, $value] = $this->recurringDate('1984-01-20');

        $this->assertStringContainsString(
            $contact->name,
            $this->written($contact, $value),
        );
    }

    #[Test]
    public function it_brings_a_29_february_without_a_year_round_on_the_last_day_of_february(): void
    {
        CarbonImmutable::setTestNow('2027-01-10');
        [$contact, $value] = $this->recurringDate('2024-02-29', yearIsUnknown: true);

        $written = $this->written($contact, $value);

        $this->assertStringContainsString('DTSTART;VALUE=DATE:20270228', $written);
        $this->assertStringContainsString('RRULE:FREQ=YEARLY;BYMONTH=2;BYMONTHDAY=-1', $written);
    }

    #[Test]
    public function it_writes_a_date_in_another_calendar_as_one_event_a_year_on_the_day_it_falls(): void
    {
        CarbonImmutable::setTestNow('2026-12-17');
        [$contact, $value] = $this->recurringDate('1900-01-01', yearIsUnknown: true);
        $value->update([
            'value_date' => null,
            'calendar_system' => CalendarSystemEnum::Chinese,
            'calendar_month' => 1,
            'calendar_day' => 15,
        ]);

        $dates = new ICalendarWriter()->datesOf($contact, $value);
        $uid = "{$contact->uuid}-{$value->id}-chinese-2027";
        $written = new ICalendarWriter()->recurringDate($contact, $value, $uid, $dates[$uid]);

        $this->assertCount(6, $dates);
        $this->assertSame('2025-02-12', reset($dates)->toDateString());
        $this->assertStringContainsString('DTSTART;VALUE=DATE:20270220', $written);
        $this->assertStringNotContainsString('RRULE', $written);
        $this->assertStringContainsString('Day 15 of the first month (Chinese calendar)', $written);
    }

    #[Test]
    public function it_writes_a_deadline_as_a_task_due_at_the_moment_it_will_act(): void
    {
        $vault = Vault::factory()->create(['account_id' => User::factory()->create()->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $vault->account_id]);
        $reminder = Reminder::factory()->create([
            'account_id' => $vault->account_id,
            'vault_id' => $vault->id,
            'remindable_type' => $contact->getMorphClass(),
            'remindable_id' => $contact->id,
            'name' => 'Wish Dwight a happy birthday',
        ]);
        $at = CarbonImmutable::parse('2026-10-01 09:00:00');
        $occurrence = ReminderOccurrence::factory()->create([
            'account_id' => $vault->account_id,
            'vault_id' => $vault->id,
            'reminder_id' => $reminder->id,
            'scheduled_for' => $at,
            'local_date' => $at->toDateString(),
        ]);

        $written = new ICalendarWriter()->reminder($occurrence);

        $this->assertStringContainsString('BEGIN:VTODO', $written);
        $this->assertStringContainsString('UID:'.$occurrence->uuid, $written);
        $this->assertStringContainsString('DUE:'.$at->utc()->format('Ymd\THis\Z'), $written);
        $this->assertStringContainsString('Wish Dwight a happy birthday', $written);
        $this->assertStringContainsString($contact->name, $written);
    }

    #[Test]
    public function it_names_a_deadline_after_the_person_when_the_rule_has_no_name(): void
    {
        $vault = Vault::factory()->create(['account_id' => User::factory()->create()->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $vault->account_id]);
        $reminder = Reminder::factory()->create([
            'account_id' => $vault->account_id,
            'vault_id' => $vault->id,
            'remindable_type' => $contact->getMorphClass(),
            'remindable_id' => $contact->id,
            'name' => '',
        ]);
        $occurrence = ReminderOccurrence::factory()->create([
            'account_id' => $vault->account_id,
            'vault_id' => $vault->id,
            'reminder_id' => $reminder->id,
        ]);

        $this->assertStringContainsString(
            $contact->name,
            new ICalendarWriter()->reminder($occurrence),
        );
    }

    /** @return array{0: Contact, 1: FieldValue} */
    private function recurringDate(string $date, bool $yearIsUnknown = false): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = Structure::withFields($user, [
            ['type' => FieldTypeEnum::RecurringDate, 'key' => 'birthday', 'label' => 'Birthday'],
        ]);
        $contact = Contact::factory()->create([
            'vault_id' => $vault->id,
            'account_id' => $vault->account_id,
            'structure_version_id' => $version->id,
        ]);
        $field = $version->sectionVersions()->with('fields')->get()->flatMap(fn ($section) => $section->fields)->first();

        $value = FieldValue::factory()->create([
            'valuable_type' => $contact->getMorphClass(),
            'valuable_id' => $contact->id,
            'account_id' => $contact->account_id,
            'vault_id' => $contact->vault_id,
            'field_id' => $field->id,
            'field_key' => $field->key,
            'value_string' => null,
            'value_date' => $date,
            'year_is_unknown' => $yearIsUnknown,
        ]);

        return [$contact, $value];
    }

    private function written(Contact $contact, FieldValue $value): string
    {
        $writer = new ICalendarWriter;
        $dates = $writer->datesOf($contact, $value);

        return $writer->recurringDate($contact, $value, (string) array_key_first($dates), $dates[array_key_first($dates)]);
    }
}
