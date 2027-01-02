<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Http\Dav;

use App\Enums\CalendarSystemEnum;
use App\Http\Dav\CalendarBackend;
use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Sabre\DAV\Exception\Forbidden;
use Sabre\DAV\Exception\NotFound;
use Sabre\DAV\PropPatch;
use Tests\TestCase;

final class CalendarBackendTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_offers_a_dates_calendar_and_a_task_list_per_vault(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id, 'name' => 'Scranton']);

        $calendars = new CalendarBackend($user)->getCalendarsForUser('principals/'.$user->email);

        $this->assertCount(2, $calendars);
        $this->assertEquals($vault->uuid.'-dates', $calendars[0]['uri']);
        $this->assertEquals($vault->uuid.'-reminders', $calendars[1]['uri']);
        $this->assertStringContainsString('Scranton', $calendars[0]['{DAV:}displayname']);
    }

    #[Test]
    public function it_offers_nothing_of_another_account(): void
    {
        $user = User::factory()->create();
        Vault::factory()->create(['account_id' => User::factory()->create()->account_id]);

        $this->assertEmpty(new CalendarBackend($user)->getCalendarsForUser('principals/'.$user->email));
    }

    #[Test]
    public function it_hides_a_calendar_of_another_account(): void
    {
        $user = User::factory()->create();
        $theirs = Vault::factory()->create(['account_id' => User::factory()->create()->account_id]);

        $this->expectException(NotFound::class);

        new CalendarBackend($user)->getCalendarObjects($theirs->id.':dates');
    }

    #[Test]
    public function it_writes_nothing_a_device_asks_of_a_calendar(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id, 'name' => 'Scranton']);
        $propPatch = new PropPatch(['{DAV:}displayname' => 'Utica']);

        new CalendarBackend($user)->updateCalendar($vault->id.':dates', $propPatch);

        $this->assertFalse($propPatch->commit());
        $this->assertEquals('Scranton', $vault->refresh()->name);
    }

    #[Test]
    public function it_answers_that_an_entry_it_does_not_hold_is_not_there(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->assertNull(new CalendarBackend($user)->getCalendarObject($vault->id.':dates', 'nothing.ics'));
    }

    #[Test]
    public function it_holds_one_event_a_year_for_a_date_in_another_calendar(): void
    {
        CarbonImmutable::setTestNow('2026-12-17 10:00:00');
        [$user, $vault, $contact, $value] = $this->lunarBirthday();

        $uris = array_column(new CalendarBackend($user)->getCalendarObjects($vault->id.':dates'), 'uri');

        $this->assertCount(6, $uris);
        $this->assertContains("{$contact->uuid}-{$value->id}-chinese-2027.ics", $uris);
    }

    #[Test]
    public function it_sends_the_new_years_to_a_device_that_last_looked_last_year(): void
    {
        CarbonImmutable::setTestNow('2026-12-17 10:00:00');
        [$user, $vault, $contact, $value] = $this->lunarBirthday();
        $lastYear = new CalendarBackend($user)->getChangesForCalendar($vault->id.':dates', null, 1)['syncToken'];

        CarbonImmutable::setTestNow('2027-01-02 10:00:00');
        $changes = new CalendarBackend($user)->getChangesForCalendar($vault->id.':dates', $lastYear, 1);

        $this->assertSame((string) CarbonImmutable::parse('2027-01-01')->getTimestamp(), $changes['syncToken']);
        $this->assertContains("{$contact->uuid}-{$value->id}-chinese-2031.ics", [...$changes['added'], ...$changes['modified']]);
        $this->assertSame(["{$contact->uuid}-{$value->id}-chinese-2025.ics"], $changes['deleted']);
    }

    #[Test]
    public function it_keeps_the_events_of_a_date_in_another_calendar_whose_day_changed(): void
    {
        CarbonImmutable::setTestNow('2026-06-17 10:00:00');
        [$user, $vault, $contact, $value] = $this->lunarBirthday();
        CarbonImmutable::setTestNow('2026-06-18 10:00:00');
        $contact->touch();
        $token = new CalendarBackend($user)->getChangesForCalendar($vault->id.':dates', null, 1)['syncToken'];

        CarbonImmutable::setTestNow('2026-06-19 10:00:00');
        $value->update(['calendar_day' => 16]);
        $changes = new CalendarBackend($user)->getChangesForCalendar($vault->id.':dates', $token, 1);

        $this->assertContains("{$contact->uuid}-{$value->id}-chinese-2027.ics", $changes['modified']);
        $this->assertEmpty(array_intersect($changes['modified'], $changes['deleted']));
        $this->assertCount(6, $changes['modified']);
    }

    #[Test]
    public function it_reads_only_the_recurring_dates_of_the_vault(): void
    {
        [$user, $vault, $contact, $value] = $this->lunarBirthday();
        FieldValue::factory()->count(3)->create(['valuable_id' => $contact->id]);
        $pam = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $vault->account_id]);
        FieldValue::factory()->create(['valuable_id' => $pam->id]);
        $contacts = [];
        $values = [];
        Contact::retrieved(function (Contact $read) use (&$contacts): void {
            $contacts[] = $read->id;
        });
        FieldValue::retrieved(function (FieldValue $read) use (&$values): void {
            $values[] = $read->id;
        });

        $entries = new CalendarBackend($user)->getCalendarObjects($vault->id.':dates');

        $this->assertNotEmpty($entries);
        $this->assertSame([$contact->id], $contacts);
        $this->assertSame([$value->id], $values);
    }

    #[Test]
    public function it_asks_nothing_more_of_the_database_for_each_contact_that_changed(): void
    {
        CarbonImmutable::setTestNow('2026-06-17 10:00:00');
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $this->birthdaysIn($vault, 1);
        $since = (string) CarbonImmutable::now()->getTimestamp();

        $withOne = $this->queriesOfChanges($user, $vault, $since);
        $this->birthdaysIn($vault, 4);
        $withFive = $this->queriesOfChanges($user, $vault, $since);

        $this->assertSame($withOne, $withFive);
    }

    #[Test]
    public function it_reports_the_events_of_a_date_moved_to_another_calendar_as_gone(): void
    {
        CarbonImmutable::setTestNow('2026-06-17 10:00:00');
        [$user, $vault, $contact, $value] = $this->lunarBirthday();
        CarbonImmutable::setTestNow('2026-06-18 10:00:00');
        $contact->touch();
        $token = new CalendarBackend($user)->getChangesForCalendar($vault->id.':dates', null, 1)['syncToken'];

        CarbonImmutable::setTestNow('2026-06-19 10:00:00');
        $value->update(['calendar_system' => CalendarSystemEnum::Hebrew, 'calendar_month' => 1, 'calendar_day' => 1]);
        $changes = new CalendarBackend($user)->getChangesForCalendar($vault->id.':dates', $token, 1);

        $this->assertContains("{$contact->uuid}-{$value->id}-chinese-2027.ics", $changes['deleted']);
        $this->assertContains("{$contact->uuid}-{$value->id}-hebrew-5787.ics", $changes['modified']);
        $this->assertNotContains("{$contact->uuid}-{$value->id}-hebrew-5787.ics", $changes['deleted']);
    }

    #[Test]
    public function it_reports_the_events_of_a_date_moved_to_the_gregorian_calendar_as_gone(): void
    {
        CarbonImmutable::setTestNow('2026-06-17 10:00:00');
        [$user, $vault, $contact, $value] = $this->lunarBirthday();
        CarbonImmutable::setTestNow('2026-06-18 10:00:00');
        $contact->touch();
        $token = new CalendarBackend($user)->getChangesForCalendar($vault->id.':dates', null, 1)['syncToken'];

        CarbonImmutable::setTestNow('2026-06-19 10:00:00');
        $value->update([
            'calendar_system' => CalendarSystemEnum::Gregorian,
            'calendar_month' => null,
            'calendar_day' => null,
            'value_date' => '1900-03-04',
        ]);
        $changes = new CalendarBackend($user)->getChangesForCalendar($vault->id.':dates', $token, 1);

        $this->assertContains("{$contact->uuid}-{$value->id}-chinese-2025.ics", $changes['deleted']);
        $this->assertContains("{$contact->uuid}-{$value->id}-chinese-2030.ics", $changes['deleted']);
        $this->assertSame(["{$contact->uuid}-{$value->id}.ics"], $changes['modified']);
    }

    #[Test]
    #[DataProvider('writes')]
    public function it_refuses_every_write_a_device_asks_of_a_calendar(Closure $write): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->expectException(Forbidden::class);

        $write(new CalendarBackend($user), $user, "{$vault->id}:dates");
    }

    /** @return array<string, array{Closure}> */
    public static function writes(): array
    {
        return [
            'make a calendar' => [fn (CalendarBackend $backend, User $user, string $calendarId) => $backend->createCalendar("principals/{$user->email}", 'invented', [])],
            'delete a calendar' => [fn (CalendarBackend $backend, User $user, string $calendarId) => $backend->deleteCalendar($calendarId)],
            'write an entry' => [fn (CalendarBackend $backend, User $user, string $calendarId): ?string => $backend->createCalendarObject($calendarId, 'invented.ics', 'BEGIN:VCALENDAR')],
            'change an entry' => [fn (CalendarBackend $backend, User $user, string $calendarId): ?string => $backend->updateCalendarObject($calendarId, 'invented.ics', 'BEGIN:VCALENDAR')],
            'remove an entry' => [fn (CalendarBackend $backend, User $user, string $calendarId) => $backend->deleteCalendarObject($calendarId, 'invented.ics')],
        ];
    }

    private function birthdaysIn(Vault $vault, int $count): void
    {
        foreach (range(1, $count) as $ignored) {
            $contact = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $vault->account_id]);
            FieldValue::factory()->recurringDate()->create(['valuable_id' => $contact->id]);
        }
    }

    private function queriesOfChanges(User $user, Vault $vault, string $since): int
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        new CalendarBackend($user)->getChangesForCalendar($vault->id.':dates', $since, 1);

        return count(DB::getQueryLog());
    }

    /** @return array{0: User, 1: Vault, 2: Contact, 3: FieldValue} */
    private function lunarBirthday(): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $vault->account_id]);
        $field = Field::factory()->recurringDate()->create(['account_id' => $user->account_id]);
        $value = FieldValue::factory()->create([
            'valuable_type' => $contact->getMorphClass(),
            'valuable_id' => $contact->id,
            'account_id' => $contact->account_id,
            'vault_id' => $contact->vault_id,
            'field_id' => $field->id,
            'value_string' => null,
            'value_date' => null,
            'year_is_unknown' => true,
            'calendar_system' => CalendarSystemEnum::Chinese,
            'calendar_month' => 1,
            'calendar_day' => 15,
        ]);

        return [$user, $vault, $contact, $value];
    }
}
