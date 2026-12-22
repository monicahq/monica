<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Actions\GenerateReminderOccurrences;
use App\Actions\ImportVCard;
use App\Actions\SetFieldValue;
use App\Enums\CalendarSystemEnum;
use App\Enums\FieldTypeEnum;
use App\Enums\ReminderCadenceEnum;
use App\Helpers\Birthday;
use App\Http\Dav\ICalendarWriter;
use App\Http\Dav\VCardMerger;
use App\Models\Contact;
use App\Models\FieldValue;
use App\Models\Reminder;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Dav\Structure;
use Tests\TestCase;

final class EveryCalendarSystemTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{CalendarSystemEnum}> */
    public static function calendars(): array
    {
        return collect(CalendarSystemEnum::cases())
            ->reject(fn (CalendarSystemEnum $calendar): bool => $calendar->isGregorian())
            ->mapWithKeys(fn (CalendarSystemEnum $calendar): array => [$calendar->value => [$calendar]])
            ->all();
    }

    #[Test]
    #[DataProvider('calendars')]
    public function it_brings_a_birthday_round_on_the_same_day_everywhere_it_is_read(CalendarSystemEnum $calendar): void
    {
        Queue::fake();
        CarbonImmutable::setTestNow('2026-12-17 08:00:00');
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = Structure::asTheDefaultOf($user, $vault, [
            ['type' => FieldTypeEnum::RecurringDate, 'key' => 'birthday', 'label' => 'Birthday'],
        ]);
        $contact = new ImportVCard(user: $user, vault: $vault, card: "BEGIN:VCARD\r\nVERSION:4.0\r\nUID:oscar\r\nN:Martinez;Oscar;;;\r\nFN:Oscar Martinez\r\nEND:VCARD\r\n")->execute();
        $field = $version->inputFields()->firstOrFail();
        $date = $calendar->system()->fromGregorian(CarbonImmutable::parse('1990-06-15'));
        $value = new SetFieldValue(user: $user, valuable: $contact, field: $field, calendarDate: $date)->execute();

        $next = $date->nextOccurrence(CarbonImmutable::today());

        $this->assertSame('1990-06-15', $value->value_date->toDateString());
        $this->assertSame($next->toDateString(), new Birthday(value: $value, today: CarbonImmutable::today())->next()?->toDateString());
        $this->assertDatabaseHas('recurring_date_occurrences', ['field_value_id' => $value->id, 'occurs_on' => $next->toDateString()]);
        $this->assertContains($next->toDateString(), array_map(fn (CarbonImmutable $day): string => $day->toDateString(), new ICalendarWriter()->datesOf($contact, $value)));

        config(['monica.reminder_generation_window_in_days' => 400]);
        $rule = Reminder::factory()->create(['field_value_id' => $value->id, 'cadence' => ReminderCadenceEnum::Yearly, 'timezone' => 'UTC']);
        new GenerateReminderOccurrences(reminder: $rule)->execute();
        $this->assertSame($next->toDateString(), $rule->occurrences()->orderBy('local_date')->firstOrFail()->local_date->toDateString());

        new ImportVCard(user: $user, vault: $vault, card: new VCardMerger()->merge(Contact::query()->findOrFail($contact->id)), contact: $contact)->execute();
        $kept = FieldValue::query()->findOrFail($value->id);
        $this->assertSame($calendar, $kept->calendar_system);
        $this->assertEquals($date, $kept->calendarDate());
    }
}
