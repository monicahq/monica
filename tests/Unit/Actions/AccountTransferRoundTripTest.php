<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\AddGroupFile;
use App\Actions\AddSectionToStructureVersion;
use App\Actions\ArchiveContact;
use App\Actions\CreateContact;
use App\Actions\CreateDefaultValueLists;
use App\Actions\CreateFieldValueRow;
use App\Actions\CreateLifeEvent;
use App\Actions\CreateManualReminder;
use App\Actions\CreateStructureVersionDraft;
use App\Actions\DeactivateReminders;
use App\Actions\DemoteFullContact;
use App\Actions\MarkContactAsDeceased;
use App\Actions\PublishStructureVersion;
use App\Actions\ReadMonicaFile;
use App\Actions\ReadMonicaFourFile;
use App\Actions\SetFieldValue;
use App\Actions\SetReminderTaskGeneration;
use App\Actions\StartAccountImport;
use App\Actions\WriteAccountExport;
use App\Enums\AccountImportReasonEnum;
use App\Enums\AccountImportStatusEnum;
use App\Enums\CalendarSystemEnum;
use App\Enums\DatePrecisionEnum;
use App\Enums\DefaultTemplateEnum;
use App\Enums\FieldTypeEnum;
use App\Enums\ReminderCadenceEnum;
use App\Enums\ReminderInactiveReasonEnum;
use App\Enums\TaskRelationshipTypeEnum;
use App\Enums\TaskStatusEnum;
use App\Helpers\CalendarDate;
use App\Helpers\DeathDate;
use App\Jobs\CreateDefaultLifeEventTypes;
use App\Jobs\CreateDefaultTemplate;
use App\Jobs\GenerateTasksFromReminders;
use App\Jobs\SeedLifeEventCategories;
use App\Jobs\SeedRelationshipTypes;
use App\Models\AccountExport;
use App\Models\AccountImport;
use App\Models\Contact;
use App\Models\ContactNameRepresentation;
use App\Models\ContactRhythm;
use App\Models\Entity;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\Group;
use App\Models\GroupFile;
use App\Models\GroupMember;
use App\Models\GroupNote;
use App\Models\LifeEvent;
use App\Models\LifeEventParticipant;
use App\Models\LifeEventType;
use App\Models\Possession;
use App\Models\Relationship;
use App\Models\Reminder;
use App\Models\Section;
use App\Models\SectionVersion;
use App\Models\Task;
use App\Models\TaskAssignment;
use App\Models\TaskGeneration;
use App\Models\TaskLink;
use App\Models\TaskRelationship;
use App\Models\User;
use App\Models\ValueListItem;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Database\Factories\ContactRhythmFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class AccountTransferRoundTripTest extends TestCase
{
    use RefreshDatabase;

    private User $michael;

    private Vault $dunderMifflin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Notification::fake();

        $this->michael = $this->accountHolder('Michael', 'Scott');
        $this->dunderMifflin = $this->vaultImportedFromMonicaFour();
        $this->recordTheChannelOfTheCall();
    }

    #[Test]
    public function it_brings_a_vault_into_another_account_without_a_difference_on_any_record(): void
    {
        $import = $this->importedByPam();

        $this->assertSame(AccountImportStatusEnum::Completed, $import->status);
        $this->assertSame([], $import->items()->whereNotNull('reason')->pluck('reason', 'kind')->all());
        $this->assertNotEmpty(Entity::query()->where('vault_id', $this->dunderMifflin->id)->get());
        $this->assertNotEmpty(Reminder::query()->where('vault_id', $this->dunderMifflin->id)->get());
        $this->assertSame($this->described($this->dunderMifflin), $this->described(Vault::query()->findOrFail($import->vault_id)));
    }

    #[Test]
    public function it_brings_keep_in_touch_even_when_it_is_paused_for_the_contact(): void
    {
        $zeke = $this->contactKeptInTouchWith('Zeke', ContactRhythm::factory()->everyDays(30));
        $jeb = $this->contactKeptInTouchWith('Jeb', ContactRhythm::factory());
        $mose = $this->contactKeptInTouchWith('Mose', ContactRhythm::factory());
        $fannie = $this->contactKeptInTouchWith('Fannie', ContactRhythm::factory()->snoozedUntil('2030-05-16'));

        new ArchiveContact(user: $this->michael, contact: $jeb)->execute();
        new DemoteFullContact(user: $this->michael, contact: $mose)->execute();
        new MarkContactAsDeceased(user: $this->michael, contact: $fannie, date: new DeathDate(day: 4, month: 3, year: 2024))->execute();

        $import = $this->importedByPam();

        $this->assertSame([], $import->items()->whereNotNull('reason')->pluck('reason', 'kind')->all());

        foreach ([$zeke, $jeb, $mose, $fannie] as $contact) {
            $copy = Contact::query()->where('vault_id', $import->vault_id)->where('first_name', $contact->first_name)->where('last_name', 'Schrute')->sole();

            $this->assertEquals(
                $contact->rhythm()->sole()->only(['interval_count', 'interval_unit', 'started_on', 'snoozed_until']),
                $copy->rhythm()->sole()->only(['interval_count', 'interval_unit', 'started_on', 'snoozed_until']),
            );
        }
    }

    #[Test]
    public function it_keeps_a_note_as_written_through_a_native_transfer(): void
    {
        $contact = Contact::query()->where('vault_id', $this->dunderMifflin->id)->where('is_me', false)->orderBy('id')->firstOrFail();
        $field = Field::query()
            ->whereIn('section_version_id', $contact->structureVersion->assembly()->select('section_version_id'))
            ->where('key', 'note')
            ->firstOrFail();
        $row = new CreateFieldValueRow(user: $this->michael, valuable: $contact, field: $field->parent)->execute();
        $body = "    \$award = 'Hottest';\n\nsecond line\n\n";

        new SetFieldValue(user: $this->michael, valuable: $contact, field: $field, row: $row, value: $body, keepAsWritten: true)->execute();

        $import = $this->importedByPam();

        $this->assertSame(AccountImportStatusEnum::Completed, $import->status);
        $this->assertSame([], $import->items()->whereNotNull('reason')->pluck('reason', 'kind')->all());
        $copy = Contact::query()->where('vault_id', $import->vault_id)->get()
            ->firstOrFail(fn (Contact $candidate): bool => $this->nameOf($candidate) === $this->nameOf($contact));
        $this->assertContains($body, FieldValue::query()
            ->where('valuable_type', $copy->getMorphClass())
            ->where('valuable_id', $copy->id)
            ->where('field_key', 'note')
            ->pluck('value_text')
            ->all());
    }

    #[Test]
    public function it_brings_the_value_of_a_field_somebody_added_to_a_built_in_life_event_type(): void
    {
        $call = LifeEventType::query()->where('account_id', $this->michael->account_id)->where('key', 'call')->firstOrFail();
        $topic = $this->fieldAddedTo($call, 'Topic');
        $this->lifeEventWith($call, 'The Dundies call', $topic, 'Who wins a Dundie');

        $import = $this->importedByPam();

        $this->assertSame(AccountImportStatusEnum::Completed, $import->status);
        $this->assertSame([], $import->items()->whereNotNull('reason')->pluck('reason', 'kind')->all());
        $this->assertSame($this->described($this->dunderMifflin), $this->described(Vault::query()->findOrFail($import->vault_id)));
    }

    #[Test]
    public function it_brings_the_values_of_a_life_event_written_on_an_earlier_version_of_its_type(): void
    {
        $harvest = $this->lifeEventTypeAsking($this->michael, 'Beet harvest', ['Variety' => FieldTypeEnum::Text]);
        $this->lifeEventWith($harvest, 'The first harvest', $harvest->structure->publishedVersion->inputFields()->firstOrFail(), 'Detroit Dark Red');

        $weight = $this->fieldAddedTo($harvest, 'Weight');
        $this->lifeEventWith($harvest, 'The second harvest', $weight, 'Forty pounds');

        $import = $this->importedByPam();

        $this->assertSame(AccountImportStatusEnum::Completed, $import->status);
        $this->assertSame([], $import->items()->whereNotNull('reason')->pluck('reason', 'kind')->all());
        $this->assertSame($this->described($this->dunderMifflin), $this->described(Vault::query()->findOrFail($import->vault_id)));
    }

    #[Test]
    public function it_brings_the_groups_with_their_members_and_the_periods_they_belonged(): void
    {
        $contacts = Contact::query()->where('vault_id', $this->dunderMifflin->id)->where('is_me', false)->orderBy('id')->take(2)->get();
        $branch = Group::factory()->create([
            'vault_id' => $this->dunderMifflin->id,
            'name' => 'Scranton branch',
            'description' => 'Dunder Mifflin paper company',
            'started_on' => '1998-01-01',
            'started_precision' => DatePrecisionEnum::Year,
        ]);
        GroupMember::factory()->create([
            'group_id' => $branch->id,
            'contact_id' => $contacts[0]->id,
            'role' => 'Salesman',
            'joined_on' => '2001-04-01',
            'joined_precision' => DatePrecisionEnum::Month,
        ]);
        GroupMember::factory()->former()->create(['group_id' => $branch->id, 'contact_id' => $contacts[1]->id]);
        GroupMember::factory()->create(['group_id' => $branch->id, 'contact_id' => $contacts[1]->id]);

        $import = $this->importedByPam();

        $this->assertSame(AccountImportStatusEnum::Completed, $import->status);
        $this->assertSame([], $import->items()->whereNotNull('reason')->pluck('reason', 'kind')->all());
        $this->assertSame($this->described($this->dunderMifflin), $this->described(Vault::query()->findOrFail($import->vault_id)));
        $this->assertSame(3, GroupMember::query()->whereHas('group', fn ($query) => $query->where('vault_id', $import->vault_id))->count());
    }

    #[Test]
    public function it_brings_what_a_group_holds_with_it(): void
    {
        CarbonImmutable::setTestNow('2027-05-01 06:00:00');
        $contact = Contact::query()->where('vault_id', $this->dunderMifflin->id)->where('is_me', false)->orderBy('id')->firstOrFail();
        $committee = Group::factory()->create(['vault_id' => $this->dunderMifflin->id, 'name' => 'Party planning committee']);
        GroupMember::factory()->create(['group_id' => $committee->id, 'contact_id' => $contact->id]);
        GroupNote::factory()->create(['group_id' => $committee->id, 'body' => 'Angela keeps the budget.', 'created_at' => '2026-11-02 10:00:00']);
        $party = new CreateLifeEvent(
            user: $this->michael,
            vault: $this->dunderMifflin,
            contact: $contact,
            lifeEventType: $this->lifeEventTypeAsking($this->michael, 'Party'),
            happenedOn: CarbonImmutable::parse('2026-10-31'),
            title: 'Halloween party',
            group: $committee,
        )->execute();
        new CreateManualReminder(
            user: $this->michael,
            record: $committee,
            name: 'Plan the Christmas party',
            startsOn: '2027-05-20',
            cadence: ReminderCadenceEnum::Yearly,
            timeOfDay: '09:00',
        )->execute();
        new AddGroupFile(user: $this->michael, vault: $this->dunderMifflin, group: $committee, upload: UploadedFile::fake()->createWithContent('budget.pdf', 'Party budget: 400 dollars'))->execute();

        $import = $this->importedByPam();

        $this->assertSame(AccountImportStatusEnum::Completed, $import->status);
        $this->assertSame([], $import->items()->whereNotNull('reason')->pluck('reason', 'kind')->all());
        $copy = Group::query()->where('vault_id', $import->vault_id)->where('name', 'Party planning committee')->firstOrFail();
        $this->assertSame(['Angela keeps the budget.'], $copy->notes()->pluck('body')->all());
        $this->assertSame('2026-11-02', $copy->notes()->firstOrFail()->created_at->toDateString());
        $this->assertSame(['Halloween party'], $copy->lifeEvents()->pluck('title')->all());
        $this->assertSame(['Plan the Christmas party'], $copy->reminders()->pluck('name')->all());
        $this->assertSame(['budget.pdf'], $copy->files()->with('file')->get()->map(fn (GroupFile $attachment): string => $attachment->file->original_name)->all());
        $this->assertNotSame($party->id, $copy->lifeEvents()->firstOrFail()->id);
    }

    #[Test]
    public function it_keeps_the_day_of_a_monthly_group_reminder_on_the_last_days_of_a_month(): void
    {
        CarbonImmutable::setTestNow('2026-12-18 06:00:00');
        $committee = Group::factory()->create(['vault_id' => $this->dunderMifflin->id, 'name' => 'Party planning committee']);
        new CreateManualReminder(
            user: $this->michael,
            record: $committee,
            name: 'Pay the party budget',
            startsOn: '2025-01-31',
            cadence: ReminderCadenceEnum::Monthly,
            timeOfDay: '09:00',
            allowPastStart: true,
        )->execute();

        $import = $this->importedByPam();

        $copy = Group::query()->where('vault_id', $import->vault_id)->where('name', 'Party planning committee')->firstOrFail();
        $reminder = $copy->reminders()->sole();
        $this->assertSame(['2026-12-31', '2027-01-31', '2027-02-28'], $reminder->occurrences()->orderBy('local_date')->get()->map(fn ($occurrence): string => $occurrence->local_date->format('Y-m-d'))->all());
    }

    #[Test]
    public function it_brings_a_deceased_contact_with_the_date_and_the_reminders_the_death_suspended(): void
    {
        CarbonImmutable::setTestNow('2026-12-11 06:00:00');
        $contact = Contact::query()->where('vault_id', $this->dunderMifflin->id)->where('is_me', false)->orderBy('id')->firstOrFail();
        $call = Reminder::factory()->manual($contact, '2027-01-09')->create(['name' => 'Call about the paper order']);
        $remembrance = Reminder::factory()->manual($contact, '2027-03-04')->create(['name' => 'Remember him', 'cadence' => ReminderCadenceEnum::Yearly]);
        new DeactivateReminders(user: $this->michael, subject: $call, reason: ReminderInactiveReasonEnum::ContactDeceased)->execute();
        $contact->update([
            'is_deceased' => true,
            'deceased_on' => '2024-03-04',
            'deceased_date_precision' => DatePrecisionEnum::Day,
            'remembrance_reminder_id' => $remembrance->id,
        ]);

        $import = $this->importedByPam();

        $copy = Contact::query()->where('vault_id', $import->vault_id)->where('is_deceased', true)->sole();
        $this->assertSame('2024-03-04', $copy->deceased_on->toDateString());
        $this->assertSame(DatePrecisionEnum::Day, $copy->deceased_date_precision);
        $this->assertSame('Remember him', $copy->remembranceReminder->name);
        $this->assertSame(ReminderInactiveReasonEnum::ContactDeceased, $copy->reminders()->where('name', 'Call about the paper order')->sole()->inactive_reason);
        $this->assertSame([], $import->items()->whereNotNull('reason')->pluck('reason', 'kind')->all());
    }

    #[Test]
    public function it_brings_a_date_written_in_every_other_calendar_with_its_reminder(): void
    {
        CarbonImmutable::setTestNow('2026-12-17 06:00:00');
        $dates = [
            new CalendarDate(calendar: CalendarSystemEnum::Chinese, year: null, month: 1, day: 15),
            new CalendarDate(calendar: CalendarSystemEnum::Korean, year: null, month: 4, day: 8, isLeapMonth: true),
            new CalendarDate(calendar: CalendarSystemEnum::Hebrew, year: 5744, month: 4, day: 10),
            new CalendarDate(calendar: CalendarSystemEnum::IslamicCivil, year: null, month: 9, day: 1),
            new CalendarDate(calendar: CalendarSystemEnum::IslamicUmmAlQura, year: 1414, month: 6, day: 15),
            new CalendarDate(calendar: CalendarSystemEnum::Persian, year: null, month: 1, day: 1),
        ];
        $contacts = Contact::query()->where('vault_id', $this->dunderMifflin->id)->where('is_me', false)->orderBy('id')->take(count($dates))->get();

        foreach ($contacts as $index => $contact) {
            $field = Field::query()
                ->where('key', 'birthday')
                ->whereIn('section_version_id', $contact->structureVersion->sectionVersions()->pluck('section_versions.id'))
                ->firstOrFail();
            $value = new SetFieldValue(user: $this->michael, valuable: $contact, field: $field, calendarDate: $dates[$index])->execute();

            if ($index === 0) {
                Reminder::factory()->create(['field_value_id' => $value->id, 'cadence' => ReminderCadenceEnum::Yearly, 'name' => 'Lantern festival']);
            }
        }

        $import = $this->importedByPam();

        $this->assertSame($this->described($this->dunderMifflin), $this->described(Vault::query()->findOrFail($import->vault_id)));
        $this->assertSame(CalendarSystemEnum::Chinese, Reminder::query()->where('vault_id', $import->vault_id)->where('name', 'Lantern festival')->sole()->fieldValue->calendar_system);
        $this->assertSame([], $import->items()->whereNotNull('reason')->pluck('reason', 'kind')->all());
    }

    #[Test]
    public function it_brings_a_group_reminder_still_due_today_in_its_time_zone(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-18 01:00'));
        $committee = Group::factory()->create(['vault_id' => $this->dunderMifflin->id, 'name' => 'Party planning committee']);
        $this->remindOnceInNewYork(record: $committee, startsOn: '2026-12-17');

        $import = $this->importedByPam();

        $copy = Group::query()->where('vault_id', $import->vault_id)->where('name', 'Party planning committee')->firstOrFail();
        $this->assertSame(['Order the cake'], $copy->reminders()->pluck('name')->all());
        $this->assertNull($import->items()->where('kind', 'group')->sole()->reason);
    }

    #[Test]
    public function it_brings_a_contact_reminder_still_due_today_in_its_time_zone(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-18 01:00'));
        $kevin = Contact::factory()->create(['vault_id' => $this->dunderMifflin->id]);
        $this->remindOnceInNewYork(record: $kevin, startsOn: '2026-12-17');

        $import = $this->importedByPam();

        $this->assertSame(1, Reminder::query()->where('vault_id', $import->vault_id)->where('name', 'Order the cake')->count());
    }

    #[Test]
    public function it_marks_a_group_as_partly_written_when_one_of_its_reminders_has_passed(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-18 01:00'));
        $committee = Group::factory()->create(['vault_id' => $this->dunderMifflin->id, 'name' => 'Party planning committee']);
        $this->remindOnceInNewYork(record: $committee, startsOn: '2026-12-17');
        $this->travelTo(CarbonImmutable::parse('2026-12-20 01:00'));

        $import = $this->importedByPam();

        $copy = Group::query()->where('vault_id', $import->vault_id)->where('name', 'Party planning committee')->firstOrFail();
        $this->assertSame(0, $copy->reminders()->count());
        $this->assertSame(AccountImportReasonEnum::PartlyWritten->value, $import->items()->where('kind', 'group')->sole()->reason);
    }

    #[Test]
    public function it_brings_the_tasks_with_their_history_what_they_are_about_and_their_order(): void
    {
        $contact = Contact::query()->where('vault_id', $this->dunderMifflin->id)->where('is_me', false)->orderBy('id')->firstOrFail();
        $me = Contact::query()->where('vault_id', $this->dunderMifflin->id)->where('is_me', true)->sole();
        $entity = Entity::query()->where('vault_id', $this->dunderMifflin->id)->orderBy('id')->firstOrFail();
        $lifeEvent = LifeEvent::query()->where('vault_id', $this->dunderMifflin->id)->orderBy('id')->firstOrFail();
        $committee = Group::factory()->create(['vault_id' => $this->dunderMifflin->id, 'name' => 'Party planning committee']);
        $by = ['vault_id' => $this->dunderMifflin->id, 'created_by_user_id' => $this->michael->id, 'created_at' => '2026-03-01 08:00:00', 'updated_at' => '2026-03-04 09:30:00'];
        $venue = Task::factory()->create([...$by, 'title' => 'Book Chili’s', 'description' => "    the back room\n", 'due_date' => '2026-03-12']);
        $trophies = Task::factory()->create([...$by, 'title' => 'Order the trophies', 'status' => TaskStatusEnum::Completed, 'completed_by_user_id' => $this->michael->id, 'completed_at' => '2026-03-03 10:00:00']);
        $speech = Task::factory()->create([...$by, 'title' => 'Write the speech', 'status' => TaskStatusEnum::Cancelled, 'cancelled_by_user_id' => $this->michael->id, 'cancelled_at' => '2026-03-02 11:00:00', 'created_by_user_id' => null, 'is_sensitive' => true]);

        TaskAssignment::factory()->create(['task_id' => $venue->id, 'user_id' => $this->michael->id, 'assigned_by_user_id' => $this->michael->id, 'created_at' => '2026-03-01 08:05:00']);
        TaskAssignment::factory()->create(['task_id' => $trophies->id, 'user_id' => $this->michael->id, 'assigned_by_user_id' => null]);
        TaskRelationship::factory()->create(['task_id' => $venue->id, 'related_task_id' => $trophies->id, 'type' => TaskRelationshipTypeEnum::Blocks, 'created_by_user_id' => $this->michael->id]);
        TaskRelationship::factory()->create(['task_id' => $venue->id, 'related_task_id' => $speech->id, 'type' => TaskRelationshipTypeEnum::RelatesTo, 'created_by_user_id' => null]);

        foreach ([$contact, $me, $entity, $lifeEvent, $committee] as $record) {
            TaskLink::factory()->create(['task_id' => $venue->id, 'linkable_type' => $record->getMorphClass(), 'linkable_id' => $record->id, 'created_by_user_id' => $this->michael->id]);
        }

        $nextMonth = CarbonImmutable::now()->addMonth()->toDateString();
        Reminder::factory()->manual($venue, '2026-03-02')->create(['name' => 'Call them again', 'cadence' => ReminderCadenceEnum::Weekly, 'frequency_interval' => 2, 'notifies_assignees' => true]);
        Reminder::factory()->manual($venue, $nextMonth)->once()->create(['name' => 'Confirm the room'])->recipients()->attach($this->michael);
        Reminder::factory()->manual($trophies, '2026-03-02')->once()->inactive(ReminderInactiveReasonEnum::TaskClosed)->create(['name' => 'Check the spelling'])->recipients()->attach($this->michael);

        $import = $this->importedByPam();

        $this->assertSame([], $import->items()->whereNotNull('reason')->pluck('reason', 'kind')->all());
        $this->assertCount(3, $this->described($this->dunderMifflin)['tasks']);
        $this->assertSame($this->described($this->dunderMifflin), $this->described(Vault::query()->findOrFail($import->vault_id)));
    }

    #[Test]
    public function it_reports_every_link_and_assignee_of_a_task_that_cannot_come_over(): void
    {
        $task = Task::factory()->create(['vault_id' => $this->dunderMifflin->id, 'title' => 'Return the grill']);
        $grill = Possession::factory()->create(['vault_id' => $this->dunderMifflin->id]);
        TaskLink::factory()->create(['task_id' => $task->id, 'linkable_type' => $grill->getMorphClass(), 'linkable_id' => $grill->id]);
        TaskAssignment::factory()->create(['task_id' => $task->id, 'user_id' => User::factory()->create()->id]);

        $import = $this->importedByPam();

        $copy = Task::query()->where('vault_id', $import->vault_id)->sole();
        $this->assertSame(0, $copy->assignments()->count());
        $this->assertSame(0, $copy->links()->count());
        $this->assertSame(
            ['task' => AccountImportReasonEnum::PartlyWritten->value, 'task_link' => AccountImportReasonEnum::RecordNotImported->value],
            $import->items()->whereNotNull('reason')->pluck('reason', 'kind')->sortKeys()->all(),
        );
    }

    #[Test]
    public function it_leaves_out_what_would_make_two_imported_tasks_wait_for_one_another(): void
    {
        [$first, $second] = Task::factory()->count(2)->create(['vault_id' => $this->dunderMifflin->id])->all();
        TaskRelationship::factory()->create(['task_id' => $first->id, 'related_task_id' => $second->id, 'type' => TaskRelationshipTypeEnum::Blocks]);
        TaskRelationship::factory()->create(['task_id' => $second->id, 'related_task_id' => $first->id, 'type' => TaskRelationshipTypeEnum::Blocks]);

        $import = $this->importedByPam();

        $this->assertSame(1, TaskRelationship::query()->whereHas('task', fn ($query) => $query->where('vault_id', $import->vault_id))->count());
        $this->assertSame(['task_relationship' => AccountImportReasonEnum::TaskLoop->value], $import->items()->whereNotNull('reason')->pluck('reason', 'kind')->all());
    }

    #[Test]
    public function it_reports_the_reminders_of_a_task_that_change_or_stay_behind(): void
    {
        $task = Task::factory()->create(['vault_id' => $this->dunderMifflin->id]);
        Reminder::factory()->manual($task, '2026-03-02')->once()->create();
        Reminder::factory()->manual($task, CarbonImmutable::now()->addMonth()->toDateString())->once()->create()->recipients()->attach(User::factory()->create());

        $import = $this->importedByPam();

        $this->assertSame(
            [AccountImportReasonEnum::OneTimeReminderInThePast->value, AccountImportReasonEnum::PartlyWritten->value],
            $import->items()->where('kind', 'task_reminder')->orderBy('position')->pluck('reason')->all(),
        );
        $copy = Task::query()->where('vault_id', $import->vault_id)->sole();
        $this->assertSame([$import->user_id], $copy->reminders()->sole()->recipients()->pluck('users.id')->all());
    }

    #[Test]
    public function it_brings_what_reminders_create_and_adds_no_task_the_same_day(): void
    {
        $this->travelTo(CarbonImmutable::parse('2027-03-01 06:00:00'));
        $contact = Contact::query()->where('vault_id', $this->dunderMifflin->id)->where('is_me', false)->orderBy('id')->firstOrFail();
        $committee = Group::factory()->create(['vault_id' => $this->dunderMifflin->id, 'name' => 'Party planning committee']);

        foreach ([[$contact, 'Call them'], [$committee, 'Order the cake'], [$committee, 'Order the cake']] as [$record, $name]) {
            $reminder = new CreateManualReminder(
                user: $this->michael,
                record: $record,
                name: $name,
                startsOn: '2027-03-01',
                cadence: ReminderCadenceEnum::Monthly,
                timeOfDay: '09:00',
                timezone: 'UTC',
            )->execute();
            new SetReminderTaskGeneration(user: $this->michael, reminder: $reminder, requiresAction: true, assignees: $record instanceof Group ? [$this->michael->id] : [])->execute();
        }

        $this->travelTo(CarbonImmutable::parse('2027-03-01 09:00:00'));
        new GenerateTasksFromReminders()->handle();
        Task::query()->where('title', 'Call them')->sole()->delete();
        Reminder::query()->where('vault_id', $this->dunderMifflin->id)->update(['time_of_day' => '18:00:00']);

        $import = $this->importedByPam();

        $this->assertSame([], $import->items()->whereNotNull('reason')->pluck('reason', 'kind')->all());
        $this->assertCount(2, $this->described($this->dunderMifflin)['tasks']);
        $this->assertSame($this->described($this->dunderMifflin), $this->described(Vault::query()->findOrFail($import->vault_id)));
        $this->assertSame(2, TaskGeneration::query()->whereHas('task', fn ($query) => $query->where('vault_id', $import->vault_id))->distinct()->count('reminder_id'));

        $this->travelTo(CarbonImmutable::parse('2027-03-01 18:05:00'));
        new GenerateTasksFromReminders()->handle();
        $this->assertSame(2, Task::query()->where('vault_id', $import->vault_id)->count());

        $this->travelTo(CarbonImmutable::parse('2027-04-01 18:05:00'));
        new GenerateTasksFromReminders()->handle();
        $this->assertSame(5, Task::query()->where('vault_id', $import->vault_id)->count());
    }

    #[Test]
    public function it_says_when_the_reminder_a_task_comes_from_stays_behind(): void
    {
        $contact = Contact::query()->where('vault_id', $this->dunderMifflin->id)->where('is_me', false)->orderBy('id')->firstOrFail();
        $field = Field::factory()->recurringDate()->sensitive()->create(['account_id' => $this->dunderMifflin->account_id]);
        $value = FieldValue::factory()->recurringDate('2010-04-17')->create(['valuable_id' => $contact->id, 'field_id' => $field->id]);
        $reminder = Reminder::factory()->create(['field_value_id' => $value->id]);
        TaskGeneration::factory()->create(['reminder_id' => $reminder->id]);
        $reminder->delete();
        $value->delete();

        $import = $this->importedByPam();

        $copy = Task::query()->where('vault_id', $import->vault_id)->sole();
        $this->assertSame(AccountImportReasonEnum::PartlyWritten->value, $import->items()->where('kind', 'task')->sole()->reason);
        $this->assertNull($copy->generation);
        $this->assertTrue($copy->is_sensitive);
    }

    private function remindOnceInNewYork(Contact|Group $record, string $startsOn): void
    {
        new CreateManualReminder(
            user: $this->michael,
            record: $record,
            name: 'Order the cake',
            startsOn: $startsOn,
            cadence: ReminderCadenceEnum::Once,
            timeOfDay: '23:30',
            timezone: 'America/New_York',
        )->execute();
    }

    private function importedByPam(): AccountImport
    {
        $pam = $this->accountHolder('Pam', 'Beesly');

        $import = AccountImport::factory()->create(['user_id' => $pam->id]);
        Storage::disk('local')->put($import->path, $this->exported());

        new ReadMonicaFile(import: $import)->execute();
        $import->refresh()->update(['status' => AccountImportStatusEnum::Read]);

        new StartAccountImport(user: $pam, import: $import, vaultName: 'Dunder Mifflin', meSourceUuid: $import->me_source_uuid)->execute();

        return $import->refresh();
    }

    private function contactKeptInTouchWith(string $firstName, ContactRhythmFactory $rhythm): Contact
    {
        $contact = new CreateContact(user: $this->michael, vault: $this->dunderMifflin, firstName: $firstName, lastName: 'Schrute')->execute();
        $rhythm->create(['contact_id' => $contact->id, 'started_on' => '2026-03-02']);

        return $contact;
    }

    private function fieldAddedTo(LifeEventType $lifeEventType, string $label): Field
    {
        $draft = new CreateStructureVersionDraft(
            user: $this->michael,
            structureVersion: $lifeEventType->refresh()->structure->publishedVersion,
        )->execute();

        $sectionVersion = SectionVersion::factory()->create([
            'account_id' => $this->michael->account_id,
            'section_id' => Section::factory()->create(['account_id' => $this->michael->account_id])->id,
        ]);

        $field = Field::factory()->create(['section_version_id' => $sectionVersion->id, 'label' => $label]);

        new AddSectionToStructureVersion(user: $this->michael, structureVersion: $draft, sectionVersion: $sectionVersion)->execute();
        new PublishStructureVersion(user: $this->michael, structureVersion: $draft, changeNote: "{$label} added.")->execute();

        return $field;
    }

    private function lifeEventWith(LifeEventType $lifeEventType, string $title, Field $field, string $value): void
    {
        $lifeEvent = new CreateLifeEvent(
            user: $this->michael,
            vault: $this->dunderMifflin,
            contact: Contact::query()->where('vault_id', $this->dunderMifflin->id)->where('is_me', false)->orderBy('id')->firstOrFail(),
            lifeEventType: $lifeEventType->refresh(),
            happenedOn: CarbonImmutable::parse('2007-05-10'),
            title: $title,
        )->execute();

        new SetFieldValue(user: $this->michael, valuable: $lifeEvent, field: $field, value: $value)->execute();
    }

    /** @return array<string, mixed> */
    private function described(Vault $vault): array
    {
        return [
            'contacts' => Contact::query()
                ->where('vault_id', $vault->id)
                ->with(['nameRepresentations', 'rhythm'])
                ->get()
                ->mapWithKeys(fn (Contact $contact): array => [$this->nameOf($contact) => [
                    'names' => $contact->is_me ? [] : $contact->nameRepresentations
                        ->map(fn (ContactNameRepresentation $name): array => [$name->kind->value, $name->given_name, $name->family_name, $name->id === $contact->display_name_representation_id])
                        ->all(),
                    'nickname' => $contact->is_me ? null : $contact->nickname,
                    'flags' => [$contact->is_favourite, $contact->is_partial, $contact->is_archived],
                    'created_at' => $contact->is_me ? null : $contact->created_at->format('Y-m-d H:i:s'),
                    'avatar' => $contact->avatar_file_id !== null,
                    'keep_in_touch' => [
                        $contact->rhythm?->interval_count,
                        $contact->rhythm?->interval_unit->value,
                        $contact->rhythm?->started_on->format('Y-m-d'),
                        $contact->rhythm?->snoozed_until?->format('Y-m-d'),
                    ],
                    'values' => $this->valuesOf($contact),
                ]])
                ->sortKeys()
                ->all(),
            'entities' => Entity::query()
                ->where('vault_id', $vault->id)
                ->get()
                ->mapWithKeys(fn (Entity $entity): array => [$entity->name => [$entity->entityType->slug, $entity->is_archived, $this->valuesOf($entity)]])
                ->sortKeys()
                ->all(),
            'relationships' => Relationship::query()
                ->where('vault_id', $vault->id)
                ->get()
                ->map(fn (Relationship $relationship): array => [
                    $relationship->relationshipType->key ?? $relationship->relationshipType->name,
                    $this->nameOf($relationship->contactA),
                    $this->nameOf($relationship->contactB),
                    $relationship->status->value,
                ])
                ->sort()
                ->values()
                ->all(),
            'life_events' => LifeEvent::query()
                ->where('vault_id', $vault->id)
                ->get()
                ->map(fn (LifeEvent $lifeEvent): array => [
                    $lifeEvent->lifeEventType->name,
                    $lifeEvent->happened_on->format('Y-m-d'),
                    $lifeEvent->date_precision->value,
                    $lifeEvent->title,
                    $lifeEvent->narrative,
                    $lifeEvent->participants->map(fn (LifeEventParticipant $participant): string => $this->nameOf($participant->participant))->sort()->values()->all(),
                    $this->valuesOf($lifeEvent),
                    $lifeEvent->structureVersion->inputFields()->pluck('key')->sort()->values()->all(),
                ])
                ->sort()
                ->values()
                ->all(),
            'groups' => Group::query()
                ->where('vault_id', $vault->id)
                ->with('members.contact')
                ->get()
                ->map(fn (Group $group): array => [
                    $group->name,
                    $group->description,
                    $group->started_on?->format('Y-m-d'),
                    $group->started_precision->value,
                    $group->ended_on?->format('Y-m-d'),
                    $group->ended_precision->value,
                    $group->members
                        ->map(fn (GroupMember $membership): array => [
                            $this->nameOf($membership->contact),
                            $membership->role,
                            $membership->joined_on?->format('Y-m-d'),
                            $membership->joined_precision->value,
                            $membership->left_on?->format('Y-m-d'),
                            $membership->left_precision->value,
                        ])
                        ->sort()
                        ->values()
                        ->all(),
                ])
                ->sort()
                ->values()
                ->all(),
            'tasks' => Task::query()
                ->where('vault_id', $vault->id)
                ->orderBy('title')
                ->get()
                ->map(fn (Task $task): array => [
                    $task->title,
                    $task->description,
                    $task->status->value,
                    $task->due_date?->format('Y-m-d'),
                    $this->isOwnerOf($vault, $task->created_by_user_id),
                    $this->isOwnerOf($vault, $task->completed_by_user_id),
                    $task->completed_at?->format('Y-m-d H:i:s'),
                    $this->isOwnerOf($vault, $task->cancelled_by_user_id),
                    $task->cancelled_at?->format('Y-m-d H:i:s'),
                    $task->is_sensitive,
                    [$task->generation?->reminder->name, $task->generation?->local_date->format('Y-m-d')],
                    $task->created_at->format('Y-m-d H:i:s'),
                    $task->updated_at?->format('Y-m-d H:i:s'),
                    $task->assignments->map(fn (TaskAssignment $assignment): array => [
                        $this->isOwnerOf($vault, $assignment->user_id),
                        $this->isOwnerOf($vault, $assignment->assigned_by_user_id),
                        $assignment->created_at->format('Y-m-d H:i:s'),
                    ])->all(),
                    $task->links->map(fn (TaskLink $link): array => [
                        $link->kind()?->value,
                        $link->linkable instanceof Group ? $link->linkable->name : $this->nameOf($link->linkable),
                        $this->isOwnerOf($vault, $link->created_by_user_id),
                        $link->created_at->format('Y-m-d H:i:s'),
                    ])->sort()->values()->all(),
                    $task->reminders->map(fn (Reminder $reminder): array => [
                        $reminder->name,
                        $reminder->starts_on?->format('Y-m-d'),
                        $reminder->cadence->value,
                        $reminder->frequency_interval,
                        $reminder->time_of_day,
                        $reminder->timezone,
                        $reminder->is_active,
                        $reminder->inactive_reason?->value,
                        $reminder->notifies_assignees,
                        $reminder->recipients->map(fn (User $person): ?bool => $this->isOwnerOf($vault, $person->id))->all(),
                    ])->all(),
                    $task->outgoingRelationships->map(fn (TaskRelationship $relationship): array => [
                        $relationship->type->value,
                        $relationship->relatedTask->title,
                        $this->isOwnerOf($vault, $relationship->created_by_user_id),
                    ])->sort()->values()->all(),
                ])
                ->all(),
            'reminders' => Reminder::query()
                ->where('vault_id', $vault->id)
                ->get()
                ->map(fn (Reminder $reminder): array => [
                    $this->nameOf($reminder->remindable),
                    $reminder->name,
                    $reminder->source->value,
                    $reminder->cadence->value,
                    $reminder->frequency_interval,
                    $reminder->starts_on?->format('Y-m-d'),
                    $reminder->fieldValue?->field_key,
                    $reminder->is_active,
                    $reminder->requires_action_from !== null,
                    $reminder->taskAssignees->map(fn (User $person): ?bool => $this->isOwnerOf($vault, $person->id))->all(),
                    $reminder->taskGenerations->map(fn (TaskGeneration $generation): string => $generation->local_date->format('Y-m-d'))->all(),
                ])
                ->sort()
                ->values()
                ->all(),
        ];
    }

    /** @return list<array<int, mixed>> */
    private function valuesOf(Contact|Entity|LifeEvent $record): array
    {
        return FieldValue::query()
            ->where('valuable_type', $record->getMorphClass())
            ->where('valuable_id', $record->id)
            ->where('is_detached', false)
            ->with(['field.parent', 'row', 'valueListItem', 'file', 'relatedContact', 'relatedEntity'])
            ->get()
            ->map(fn (FieldValue $value): array => [
                ($value->field->parent->key ?? '').'/'.$value->field_key,
                $value->row?->position,
                $value->value_string ?? $value->value_text ?? $value->value_number ?? $value->value_date?->format('Y-m-d') ?? $value->value_json ?? $value->value_boolean,
                $value->valueListItem->key ?? $value->valueListItem?->getRawOriginal('label'),
                ValueListItem::query()->whereIn('id', $value->value_list_item_ids ?? [])->pluck('key')->sort()->values()->all(),
                $value->label_wording,
                $value->year_is_unknown,
                $value->calendar_system->value,
                [$value->calendar_year, $value->calendar_month, $value->calendar_day, $value->calendar_is_leap_month],
                $value->file?->checksum,
                $this->nameOf($value->relatedContact ?? $value->relatedEntity),
            ])
            ->sort()
            ->values()
            ->all();
    }

    private function isOwnerOf(Vault $vault, ?int $userId): ?bool
    {
        return $userId === null ? null : User::query()->where('account_id', $vault->account_id)->whereKey($userId)->exists();
    }

    private function nameOf(mixed $record): string
    {
        return match (true) {
            $record instanceof Contact && $record->is_me => 'Me',
            $record instanceof Contact, $record instanceof Entity => (string) $record->name,
            $record instanceof LifeEvent => (string) $record->title,
            default => '',
        };
    }

    private function recordTheChannelOfTheCall(): void
    {
        $call = LifeEvent::query()
            ->where('vault_id', $this->dunderMifflin->id)
            ->whereHas('lifeEventType', fn ($query) => $query->where('key', 'call'))
            ->firstOrFail();

        $channel = Field::query()
            ->whereIn('section_version_id', $call->structureVersion->assembly()->select('section_version_id'))
            ->where('key', 'channel')
            ->firstOrFail();

        new SetFieldValue(
            user: $this->michael,
            valuable: $call,
            field: $channel,
            valueListItem: ValueListItem::query()->where('value_list_id', $channel->value_list_id)->where('key', 'video')->firstOrFail(),
        )->execute();
    }

    private function exported(): string
    {
        $export = AccountExport::factory()->create(['user_id' => $this->michael->id, 'vault_ids' => [$this->dunderMifflin->id]]);

        new WriteAccountExport(export: $export, path: $export->path)->execute();

        return (string) Storage::disk('local')->get($export->path);
    }

    private function vaultImportedFromMonicaFour(): Vault
    {
        $import = AccountImport::factory()->create(['user_id' => $this->michael->id]);
        Storage::disk('local')->put($import->path, (string) file_get_contents(base_path('tests/Fixtures/Imports/monica-4-small.json')));

        new ReadMonicaFourFile(import: $import)->execute();
        $import->refresh()->update(['status' => AccountImportStatusEnum::Read]);

        new StartAccountImport(
            user: $this->michael,
            import: $import,
            vaultName: 'Dunder Mifflin',
            meSourceUuid: '10000000-0000-4000-8000-000000000001',
        )->execute();

        return Vault::query()->findOrFail($import->refresh()->vault_id);
    }

    private function accountHolder(string $firstName, string $lastName): User
    {
        $user = User::factory()->create(['first_name' => $firstName, 'last_name' => $lastName]);

        new CreateDefaultValueLists(user: $user)->execute();
        new SeedLifeEventCategories(user: $user)->handle();
        new CreateDefaultTemplate(user: $user)->handle();
        new CreateDefaultTemplate(user: $user, supplied: DefaultTemplateEnum::BasicAnimal)->handle();
        new CreateDefaultLifeEventTypes(user: $user)->handle();
        new SeedRelationshipTypes(user: $user)->handle();

        return $user;
    }
}
