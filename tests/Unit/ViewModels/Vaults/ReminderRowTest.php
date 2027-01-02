<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Vaults;

use App\Enums\DateFormatEnum;
use App\Enums\NotificationChannelEnum;
use App\Enums\ReminderAnswerEnum;
use App\Enums\ReminderCadenceEnum;
use App\Enums\TimeFormatEnum;
use App\Models\Contact;
use App\Models\Entity;
use App\Models\EntityType;
use App\Models\Field;
use App\Models\Notification;
use App\Models\Reminder;
use App\Models\ReminderOccurrence;
use App\Models\Task;
use App\Models\User;
use App\Models\Vault;
use App\ViewModels\Vaults\ReminderRow;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ReminderRowTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_draws_the_date_the_cadence_and_the_person(): void
    {
        $user = User::factory()->create([
            'timezone' => 'Europe/Paris',
            'date_format' => DateFormatEnum::MonthSpelled,
            'time_format' => TimeFormatEnum::TwentyFourHour,
        ]);
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Pam', 'last_name' => 'Beesly']);
        $rule = $this->ruleAbout($user, $contact);

        $row = $this->rowFor($user, $rule, '2027-05-12 07:00:00');

        $this->assertSame('12', $row->day());
        $this->assertSame('2027', $row->year());
        $this->assertSame('calendar-repeat', $row->cadenceIcon());
        $this->assertSame($contact->name, $row->recordName());
        $this->assertSame(route('contacts.show', ['vault' => $vault, 'contact' => $contact]), $row->recordUrl());
        $this->assertNull($row->avatarUrl());
        $this->assertFalse($row->isLate());
    }

    #[Test]
    public function it_names_and_links_the_record_a_reminder_is_about(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $animals = EntityType::factory()->create(['account_id' => $user->account_id]);
        $goat = Entity::factory()->create(['vault_id' => $vault->id, 'entity_type_id' => $animals->id, 'name' => 'Mose Junior']);
        $rule = Reminder::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'remindable_type' => $goat->getMorphClass(),
            'remindable_id' => $goat->id,
        ]);

        $row = $this->rowFor($user, $rule, '2027-05-12 07:00:00');

        $this->assertSame('Mose Junior', $row->recordName());
        $this->assertSame(route('entities.show', ['vault' => $vault, 'entityType' => $animals, 'entity' => $goat]), $row->recordUrl());
        $this->assertSame(route('reminders.destroy', ['vault' => $vault, 'reminder' => $rule]), $row->deleteUrl());
        $this->assertNull($row->avatarUrl());
    }

    #[Test]
    public function it_says_a_rule_that_fires_once_fires_once(): void
    {
        $user = User::factory()->create();
        $rule = $this->ruleAbout($user);
        $rule->cadence = ReminderCadenceEnum::Once;
        $rule->save();

        $row = $this->rowFor($user, $rule, '2027-05-12 07:00:00');

        $this->assertSame('calendar', $row->cadenceIcon());
    }

    #[Test]
    public function it_names_the_instant_in_the_zone_frozen_on_the_rule(): void
    {
        $user = User::factory()->create([
            'timezone' => 'America/Toronto',
            'date_format' => DateFormatEnum::MonthSpelled,
            'time_format' => TimeFormatEnum::TwentyFourHour,
        ]);
        $rule = $this->ruleAbout($user);

        $row = $this->rowFor($user, $rule, '2027-05-12 07:00:00');

        $this->assertStringContainsString('09:00', $row->exact());
        $this->assertStringContainsString('Europe/Paris', $row->exact());
        $this->assertStringContainsString('UTC+02:00', $row->exact());
    }

    #[Test]
    public function it_words_a_deadline_nobody_dealt_with_as_already_gone(): void
    {
        $user = User::factory()->create();
        $rule = $this->ruleAbout($user);

        $row = $this->rowFor($user, $rule, CarbonImmutable::now()->subDays(4)->toDateTimeString());

        $this->assertTrue($row->isLate());
        $this->assertStringContainsString('ago', $row->relative());
    }

    #[Test]
    public function it_still_draws_a_row_whose_rule_has_been_taken_away(): void
    {
        $user = User::factory()->create();
        $rule = $this->ruleAbout($user);
        $occurrence = $this->occurrenceFor($rule, '2027-05-12 07:00:00');

        $rule->delete();

        $row = new ReminderRow(user: $user, occurrence: $occurrence->fresh());

        $this->assertSame('', $row->cadence());
        $this->assertSame('calendar', $row->icon());
        $this->assertNotSame('', $row->text());
    }

    #[Test]
    public function it_names_every_channel_that_carried_the_deadline(): void
    {
        $user = User::factory()->create(['timezone' => 'Europe/Paris']);
        $rule = $this->ruleAbout($user);
        $occurrence = $this->occurrenceFor($rule, '2027-03-01 09:00:00');

        foreach (NotificationChannelEnum::cases() as $channel) {
            Notification::factory()->create([
                'account_id' => $rule->account_id,
                'user_id' => $user->id,
                'channel' => $channel,
                'notifiable_type' => ReminderOccurrence::class,
                'notifiable_id' => $occurrence->id,
                'sent_at' => now(),
            ]);
        }

        $row = new ReminderRow(user: $user, occurrence: $occurrence->refresh());

        $this->assertCount(count(NotificationChannelEnum::cases()), $row->channels());
    }

    #[Test]
    public function it_offers_only_i_remembered_on_the_day_itself(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-09-26 15:00:00', 'UTC'));
        $user = User::factory()->create(['timezone' => 'UTC']);

        $row = $this->rowFor($user, $this->ruleAbout($user), '2026-09-26 09:00:00');

        $this->assertTrue($row->canRemember());
        $this->assertFalse($row->canForget());
        $this->assertFalse($row->isOverdue());
    }

    #[Test]
    public function it_offers_both_answers_from_the_day_after(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-09-27 08:00:00', 'UTC'));
        $user = User::factory()->create(['timezone' => 'UTC']);

        $row = $this->rowFor($user, $this->ruleAbout($user), '2026-09-26 09:00:00');

        $this->assertTrue($row->canRemember());
        $this->assertTrue($row->canForget());
        $this->assertTrue($row->isOverdue());
    }

    #[Test]
    public function it_offers_no_answer_before_the_day(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-09-25 22:00:00', 'UTC'));
        $user = User::factory()->create(['timezone' => 'UTC']);

        $row = $this->rowFor($user, $this->ruleAbout($user), '2026-09-26 09:00:00');

        $this->assertFalse($row->canRemember());
        $this->assertFalse($row->canForget());
    }

    #[Test]
    public function it_offers_nothing_once_a_date_is_answered(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-09-28 08:00:00', 'UTC'));
        $user = User::factory()->create(['timezone' => 'UTC']);
        $occurrence = $this->occurrenceFor($this->ruleAbout($user), '2026-09-26 09:00:00');
        $occurrence->update(['answer' => ReminderAnswerEnum::Forgotten, 'answered_at' => now()]);

        $row = new ReminderRow(user: $user, occurrence: $occurrence->refresh());

        $this->assertFalse($row->canRemember());
        $this->assertFalse($row->canForget());
        $this->assertFalse($row->isOverdue());
    }

    #[Test]
    public function it_says_what_became_of_a_date(): void
    {
        $user = User::factory()->create();
        $rule = $this->ruleAbout($user);

        $remembered = ReminderOccurrence::factory()->for($rule)->past()->remembered()->create();
        $forgotten = ReminderOccurrence::factory()->for($rule)->daysFromNow(-10)->forgotten()->create();
        $cancelled = ReminderOccurrence::factory()->for($rule)->daysFromNow(-20)->cancelled()->create();
        $open = ReminderOccurrence::factory()->for($rule)->daysFromNow(-30)->create();

        $toneOf = fn (ReminderOccurrence $occurrence): string => new ReminderRow(user: $user, occurrence: $occurrence)->tone();

        $this->assertSame('success', $toneOf($remembered));
        $this->assertSame('neutral', $toneOf($forgotten));
        $this->assertSame('neutral', $toneOf($cancelled));
        $this->assertSame('warning', $toneOf($open));
    }

    #[Test]
    public function it_names_the_day_relative_to_today(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-09-26 12:00:00', 'UTC'));
        $user = User::factory()->create(['timezone' => 'UTC', 'date_format' => DateFormatEnum::MonthSpelled]);
        $rule = $this->ruleAbout($user);

        $this->assertStringEndsWith('· 2 weeks from now', $this->rowFor($user, $rule, '2026-10-10 09:00:00')->whenLine());
    }

    #[Test]
    public function it_edits_a_written_reminder_on_its_own_form_and_offers_no_form_for_a_date_reminder(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id]);

        $manual = Reminder::factory()->manual($contact, now()->addDays(3)->toDateString())->create();
        $fromADate = $this->ruleAbout($user, $contact);

        $manualRow = new ReminderRow(user: $user, occurrence: ReminderOccurrence::factory()->for($manual)->create());
        $dateRow = new ReminderRow(user: $user, occurrence: ReminderOccurrence::factory()->for($fromADate)->create());

        $this->assertSame(route('contacts.reminders.edit', ['vault' => $vault, 'contact' => $contact, 'reminder' => $manual]), $manualRow->editUrl());
        $this->assertNull($dateRow->editUrl());
        $this->assertNull($manualRow->sourceLabel());
        $this->assertNotNull($dateRow->sourceLabel());
    }

    #[Test]
    public function it_offers_neither_edit_nor_delete_for_a_deleted_reminder(): void
    {
        $user = User::factory()->create();
        $rule = $this->ruleAbout($user);
        $occurrence = ReminderOccurrence::factory()->for($rule)->past()->remembered()->create();
        $rule->delete();

        $row = new ReminderRow(user: $user, occurrence: $occurrence->setRelation('reminder', Reminder::withTrashed()->find($rule->id)));

        $this->assertNull($row->editUrl());
        $this->assertNull($row->deleteUrl());
        $this->assertNull($row->reminderUrl());
    }

    #[Test]
    public function it_offers_no_test_for_a_date_not_generated_yet(): void
    {
        $user = User::factory()->create();
        $rule = $this->ruleAbout($user);

        $unsaved = new ReminderOccurrence([
            'account_id' => $rule->account_id,
            'vault_id' => $rule->vault_id,
            'reminder_id' => $rule->id,
            'local_date' => now()->addMonths(8)->toDateString(),
            'scheduled_for' => now()->addMonths(8),
        ]);

        $row = new ReminderRow(user: $user, occurrence: $unsaved->setRelation('reminder', $rule));

        $this->assertNull($row->testUrl());
        $this->assertFalse($row->canRemember());
    }

    #[Test]
    public function it_names_a_task_without_linking_to_it(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $task = Task::factory()->create(['vault_id' => $vault->id, 'title' => 'Renew the passports']);
        $rule = Reminder::factory()->manual($task, '2027-05-12')->create();

        $row = $this->rowFor($user, $rule, '2027-05-12 07:00:00');

        $this->assertSame('Renew the passports', $row->recordName());
        $this->assertTrue($row->isAboutATask());
        $this->assertNull($row->recordUrl());
        $this->assertNull($row->editUrl());
        $this->assertSame(route('reminders.destroy', ['vault' => $vault, 'reminder' => $rule]), $row->deleteUrl());
    }

    private function ruleAbout(User $user, ?Contact $contact = null, ?Field $field = null): Reminder
    {
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        return $this->reminderAbout(
            user: $user,
            contact: $contact ?? Contact::factory()->create(['vault_id' => $vault->id]),
            field: $field,
        );
    }

    private function occurrenceFor(Reminder $rule, string $instant): ReminderOccurrence
    {
        $due = CarbonImmutable::parse($instant, 'UTC');

        return ReminderOccurrence::factory()->for($rule)->create([
            'generation_key' => '1:'.$due->toDateString(),
            'scheduled_for' => $due,
            'local_date' => $due->toDateString(),
        ]);
    }

    private function rowFor(User $user, Reminder $rule, string $instant): ReminderRow
    {
        return new ReminderRow(
            user: $user,
            occurrence: $this->occurrenceFor($rule, $instant),
        );
    }
}
