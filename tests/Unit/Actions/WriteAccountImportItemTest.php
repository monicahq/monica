<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\CreateContact;
use App\Actions\CreateDefaultValueLists;
use App\Actions\CreateFieldValueRow;
use App\Actions\CreateLifeEvent;
use App\Actions\CreateRelationship;
use App\Actions\CreateStructureVersionDraft;
use App\Actions\CreateVault;
use App\Actions\PublishStructureVersion;
use App\Actions\ReadMonicaFile;
use App\Actions\ReadMonicaFourFile;
use App\Actions\ReadVCardFile;
use App\Actions\RemoveSectionFromStructureVersion;
use App\Actions\SetFieldValue;
use App\Actions\StartAccountImport;
use App\Actions\WriteAccountExport;
use App\Actions\WriteAccountImportItem;
use App\Enums\AccountImportOutcomeEnum;
use App\Enums\AccountImportReasonEnum;
use App\Enums\AccountImportStatusEnum;
use App\Enums\DatePrecisionEnum;
use App\Enums\DefaultTemplateEnum;
use App\Enums\FieldTypeEnum;
use App\Enums\KeepInTouchStatusEnum;
use App\Enums\KeepInTouchViewEnum;
use App\Enums\LogSourceEnum;
use App\Enums\RelationshipTypeEnum;
use App\Enums\ReminderCadenceEnum;
use App\Enums\ReminderSourceEnum;
use App\Enums\RhythmFrequencyEnum;
use App\Enums\ValueListEnum;
use App\Enums\VersionStatusEnum;
use App\Helpers\KeepInTouchList;
use App\Helpers\KeepInTouchSchedule;
use App\Http\Dav\CollectionChanges;
use App\Jobs\CreateDefaultLifeEventTypes;
use App\Jobs\CreateDefaultTemplate;
use App\Jobs\DetectDuplicateContacts;
use App\Jobs\SeedLifeEventCategories;
use App\Jobs\SeedRelationshipTypes;
use App\Models\AccountExport;
use App\Models\AccountImport;
use App\Models\AccountImportItem;
use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\Entity;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\FieldValueRow;
use App\Models\File;
use App\Models\LifeEvent;
use App\Models\LifeEventType;
use App\Models\Log;
use App\Models\Relationship;
use App\Models\RelationshipType;
use App\Models\Reminder;
use App\Models\StructureVersion;
use App\Models\Template;
use App\Models\User;
use App\Models\ValueList;
use App\Models\ValueListItem;
use App\Models\Vault;
use App\Notifications\AccountImportEnded;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\Connection;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Log as LogFacade;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Laravel\Pennant\Feature;
use Mockery;
use PDOException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Dav\Structure;
use Tests\TestCase;

final class WriteAccountImportItemTest extends TestCase
{
    use RefreshDatabase;

    private User $michael;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Notification::fake();

        $this->michael = $this->accountHolder('Michael', 'Scott');
    }

    #[Test]
    public function it_writes_every_item_of_a_monica_4_file_into_a_new_vault(): void
    {
        new CreateDefaultLifeEventTypes(user: $this->michael)->handle();
        $import = $this->imported();
        $me = $this->me($import);
        $dwight = $this->contactCalled($import, 'Dwight');
        $jim = $this->contactCalled($import, 'Jim');
        $cece = $this->contactCalled($import, 'Cece');
        $notesOfMe = implode("\n", $this->notesOf($me));

        $this->assertSame(AccountImportStatusEnum::Completed, $import->status);
        $this->assertSame(['Cece', 'Dwight', 'Jim', 'Pam'], Contact::query()->where('vault_id', $import->vault_id)->where('is_me', false)->orderBy('first_name')->pluck('first_name')->all());
        $this->assertSame(0, $import->items()->whereNull('outcome')->count());
        Storage::disk('local')->assertMissing($import->directory());
        Notification::assertSentTo($this->michael, AccountImportEnded::class, fn (AccountImportEnded $notification): bool => ! $notification->rolledBack);

        $this->assertNull($me->middle_name);
        $this->assertDatabaseHas('field_values', ['valuable_id' => $me->id, 'field_key' => 'email', 'value_string' => 'michael@dundermifflin.test']);
        $this->assertSame(AccountImportOutcomeEnum::MergedIntoMe, $import->items()->where('kind', 'contact')->where('source_uuid', '10000000-0000-4000-8000-000000000001')->first()->outcome);
        $this->assertSame(4, Contact::withTrashed()->where('vault_id', $import->vault_id)->where('is_me', false)->count());

        $this->assertDatabaseHas('field_values', ['valuable_id' => $dwight->id, 'field_key' => 'birthday', 'year_is_unknown' => true]);
        $this->assertDatabaseMissing('field_values', ['valuable_id' => $jim->id, 'field_key' => 'birthday']);
        $this->assertContains('Born around 1978', $this->notesOf($jim));

        $this->assertStringContainsString('Job: Regional Manager', $notesOfMe);
        $this->assertStringNotContainsString('Tags:', $notesOfMe);
        $this->assertStringContainsString('Gift: Oven mitt', $notesOfMe);
        $this->assertStringContainsString('You owe 20.00 USD', $notesOfMe);
        $this->assertStringContainsString('Task: Plan the fun run', $notesOfMe);
        $this->assertStringContainsString('Hosts the Dundies every year.', $notesOfMe);
        $this->assertStringContainsString('rated 2 out of 3', $notesOfMe);

        $categories = ValueList::query()
            ->where('account_id', $this->michael->account_id)
            ->where('key', ValueListEnum::ContactCategories->value)
            ->sole();
        $held = FieldValue::query()
            ->where('valuable_type', $me->getMorphClass())
            ->where('valuable_id', $me->id)
            ->whereIn('field_id', Field::query()->where('value_list_id', $categories->id)->select('id'))
            ->sole();
        $added = $import->items()->get()->flatMap(fn (AccountImportItem $item): array => $item->payload['value_list_items'] ?? []);

        $this->assertEqualsCanonicalizing(['boss', 'improv'], ValueListItem::query()->whereIn('id', $held->value_list_item_ids)->pluck('label')->all());
        $this->assertEqualsCanonicalizing($held->value_list_item_ids, $added->all());

        $this->assertDatabaseHas('field_values', ['valuable_id' => $dwight->id, 'field_key' => 'website', 'value_string' => 'https://facebook.example.test/schrutefarms']);
        $this->assertContains('Telegram: beetfarmer', $this->notesOf($dwight));

        $this->assertDatabaseHas('reminders', ['name' => 'Wish happy birthday to Michael', 'cadence' => ReminderCadenceEnum::Yearly->value]);
        $this->assertNotNull(Reminder::query()->where('name', 'Wish happy birthday to Michael')->value('field_value_id'));
        $this->assertDatabaseHas('contact_rhythms', ['contact_id' => $dwight->id, 'interval_count' => 30, 'interval_unit' => 'day']);
        $this->assertSame(AccountImportOutcomeEnum::Imported, $import->items()->where('kind', 'reminder')->where('source_uuid', '60000000-0000-4000-8000-000000000007')->sole()->outcome);
        $this->assertContains('Reminder: Book the Dundies venue. Due 2020-01-10', $this->notesOf($me));

        $natures = LifeEvent::query()->where('vault_id', $import->vault_id)->with('lifeEventType')->get()->map(fn (LifeEvent $lifeEvent): string => $lifeEvent->lifeEventType->key ?? $lifeEvent->lifeEventType->name)->sort()->values()->all();

        $this->assertSame(['First kiss', 'call', 'message', 'reflection', 'time_together'], $natures);
        $this->assertSame(5, LifeEvent::query()->where('vault_id', $import->vault_id)->where('created_from', 'import')->count());
        $this->assertStringContainsString('Bears, beets, Battlestar Galactica.', (string) LifeEvent::query()->where('vault_id', $import->vault_id)->whereHas('lifeEventType', fn ($query) => $query->where('key', 'message'))->value('narrative'));
        $this->assertDatabaseHas('life_events', ['vault_id' => $import->vault_id, 'title' => 'Dinner party']);

        $cruise = LifeEvent::query()->where('vault_id', $import->vault_id)->where('title', 'Booze cruise')->firstOrFail();

        $this->assertSame(['Jim', 'Michael', 'Pam'], $cruise->participants()->with('participant')->get()->map(fn ($participant): string => $participant->participant->first_name)->sort()->values()->all());

        $goat = Entity::query()->where('vault_id', $import->vault_id)->where('name', "Mose's goat")->firstOrFail();

        $this->assertDatabaseHas('field_values', ['valuable_id' => $goat->id, 'field_key' => 'caregiver_person', 'related_contact_id' => $dwight->id]);

        $godparent = RelationshipType::query()->where('account_id', $this->michael->account_id)->where('name', 'Godparent')->firstOrFail();

        $this->assertSame(2, Relationship::query()->where('vault_id', $import->vault_id)->count());
        $this->assertDatabaseHas('relationships', ['contact_a_id' => $jim->id, 'contact_b_id' => $cece->id]);
        $this->assertDatabaseHas('relationships', ['relationship_type_id' => $godparent->id, 'contact_a_id' => $me->id, 'contact_b_id' => $cece->id]);
        $this->assertSame('Godchild', $godparent->role_b);

        $this->assertTrue($this->contactCalled($import, 'Pam')->is_archived);
        $this->assertSame('2017-04-01', $dwight->created_at->format('Y-m-d'));
        $this->assertTrue($cece->is_partial);

        $this->assertTrue(Log::query()->where('source', LogSourceEnum::Import->value)->where('source_detail', $import->uuid)->exists());
        $this->assertNull(request()->attributes->get('log_source'));
    }

    #[Test]
    public function it_writes_into_me_only_what_me_does_not_hold_yet(): void
    {
        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $me = Contact::query()->where('vault_id', $scranton->id)->where('is_me', true)->firstOrFail();
        $this->setTheBirthday($me, '1965-03-15');
        $this->addAnEmail($me, 'michael@dundermifflin.test');

        $this->imported(vault: $scranton);

        $this->assertSame('1965-03-15', $this->birthdayOf($me));
        $this->assertSame(1, FieldValue::query()->where('valuable_id', $me->id)->where('valuable_type', $me->getMorphClass())->where('value_string', 'michael@dundermifflin.test')->count());
        $this->assertContains('Job: Regional Manager', $this->notesOf($me));
        $this->assertFalse(Contact::withTrashed()->where('vault_id', $scranton->id)->where('first_name', 'Michael')->where('is_me', false)->exists());
    }

    #[Test]
    public function it_keeps_the_day_a_stay_in_touch_would_have_reminded(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-21 10:00'));
        $import = $this->startedWithNoInteractions();
        $item = $this->stayInTouchItemOf($import, '2027-02-15T00:00:00.000000Z');

        $this->writeEveryItem($import);

        $rhythm = $this->rhythmOfDwight($import);

        $this->assertSame(AccountImportOutcomeEnum::Imported, $item->refresh()->outcome);
        $this->assertSame('2027-01-16', $rhythm->started_on->toDateString());
        $this->assertNull($rhythm->snoozed_until);
        $this->assertSame('2027-02-15', KeepInTouchSchedule::for(rhythm: $rhythm, user: $this->michael)->nextOn()->toDateString());
    }

    #[Test]
    public function it_keeps_a_past_stay_in_touch_as_overdue(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-21 10:00'));
        $import = $this->startedWithNoInteractions();
        $item = $this->stayInTouchItemOf($import, '2026-11-01T00:00:00.000000Z');

        $this->writeEveryItem($import);

        $rhythm = $this->rhythmOfDwight($import);
        $schedule = KeepInTouchSchedule::for(rhythm: $rhythm, user: $this->michael);

        $this->assertSame(AccountImportOutcomeEnum::Imported, $item->refresh()->outcome);
        $this->assertNull($rhythm->snoozed_until);
        $this->assertSame('2026-11-01', $schedule->effectiveOn()->toDateString());
        $this->assertSame(KeepInTouchStatusEnum::Overdue, $schedule->status());
        $this->assertSame(50, $schedule->overdueDays());
    }

    #[Test]
    public function it_keeps_the_utc_day_monica_four_reminded_on(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-21 10:00'));
        $this->michael->update(['timezone' => 'Pacific/Auckland']);
        $import = $this->startedWithNoInteractions();
        $this->stayInTouchItemOf($import, '2027-02-14T23:00:00.000000Z');

        $this->writeEveryItem($import);

        $rhythm = $this->rhythmOfDwight($import);

        $this->assertSame('2027-01-15', $rhythm->started_on->toDateString());
        $this->assertSame('2027-02-14', KeepInTouchSchedule::for(rhythm: $rhythm, user: $this->michael)->nextOn()->toDateString());
    }

    #[Test]
    public function it_snoozes_to_the_day_of_monica_four_when_last_in_touch_would_suggest_an_earlier_day(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-21 10:00'));
        $import = $this->started();
        $this->stayInTouchItemOf($import, '2027-02-15T00:00:00.000000Z');
        $this->writtenContactOfDwight($import)->update(['last_interaction_at' => CarbonImmutable::parse('2026-12-01')]);

        $this->writeEveryItem($import);

        $rhythm = $this->rhythmOfDwight($import);

        $this->assertSame('2027-01-16', $rhythm->started_on->toDateString());
        $this->assertSame('2027-02-15', $rhythm->snoozed_until?->toDateString());
        $this->assertSame('2027-02-15', KeepInTouchSchedule::for(rhythm: $rhythm, user: $this->michael)->effectiveOn()->toDateString());
    }

    #[Test]
    public function it_does_not_snooze_to_a_day_that_is_already_the_next_one(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-21 10:00'));
        $this->michael->update(['timezone' => 'America/Los_Angeles']);
        $import = $this->startedWithNoInteractions();
        $this->stayInTouchItemOf($import, '2027-02-15T00:00:00.000000Z');

        $this->writeEveryItem($import);

        $rhythm = $this->rhythmOfDwight($import);

        $this->assertNull($rhythm->snoozed_until);
        $this->assertSame('2027-02-15', KeepInTouchSchedule::for(rhythm: $rhythm, user: $this->michael)->nextOn()->toDateString());
    }

    #[Test]
    public function it_does_not_snooze_to_today_in_a_timezone_ahead_of_utc(): void
    {
        $this->travelTo(CarbonImmutable::parse('2027-02-15 10:00'));
        $this->michael->update(['timezone' => 'Pacific/Auckland']);
        $import = $this->startedWithNoInteractions();
        $item = $this->stayInTouchItemOf($import, '2027-02-15T00:00:00.000000Z');
        $this->writtenContactOfDwight($import)->update(['last_interaction_at' => CarbonImmutable::parse('2027-01-01')]);

        $this->writeEveryItem($import);

        $rhythm = $this->rhythmOfDwight($import);

        $this->assertSame(AccountImportOutcomeEnum::Imported, $item->refresh()->outcome);
        $this->assertNull($rhythm->snoozed_until);
    }

    #[Test]
    public function it_keeps_a_past_stay_in_touch_overdue_when_the_call_was_old(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-21 10:00'));
        $import = $this->started();
        $item = $this->stayInTouchItemOf($import, '2026-11-01T00:00:00.000000Z');
        $this->writtenContactOfDwight($import)->update(['last_interaction_at' => CarbonImmutable::parse('2026-09-01')]);

        $this->writeEveryItem($import);

        $rhythm = $this->rhythmOfDwight($import);
        $schedule = KeepInTouchSchedule::for(rhythm: $rhythm, user: $this->michael);

        $this->assertSame(AccountImportOutcomeEnum::Imported, $item->refresh()->outcome);
        $this->assertNull($rhythm->snoozed_until);
        $this->assertSame('2026-10-01', $schedule->nextOn()->toDateString());
        $this->assertSame(KeepInTouchStatusEnum::Overdue, $schedule->status());
    }

    #[Test]
    public function it_leaves_a_day_monica_four_would_have_reminded_later_than_last_in_touch_alone(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-21 10:00'));
        $import = $this->started();
        $this->stayInTouchItemOf($import, '2027-02-15T00:00:00.000000Z');
        $this->writtenContactOfDwight($import)->update(['last_interaction_at' => CarbonImmutable::parse('2027-02-01')]);

        $this->writeEveryItem($import);

        $rhythm = $this->rhythmOfDwight($import);

        $this->assertNull($rhythm->snoozed_until);
        $this->assertSame('2027-03-03', KeepInTouchSchedule::for(rhythm: $rhythm, user: $this->michael)->nextOn()->toDateString());
    }

    #[Test]
    #[DataProvider('frequenciesTheBoardHasAColumnFor')]
    public function it_turns_a_stay_in_touch_of_whole_weeks_into_the_rhythm_of_the_board(int $days, RhythmFrequencyEnum $frequency): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-21 10:00'));
        $import = $this->startedWithNoInteractions();
        $item = $this->stayInTouchItemOf($import, '2027-01-08T00:00:00.000000Z');
        $item->update(['payload' => [...$item->payload, 'stay_in_touch_days' => $days]]);

        $this->writeEveryItem($import);

        $rhythm = $this->rhythmOfDwight($import);

        $this->assertSame($frequency, $rhythm->frequency);
        $this->assertSame('2027-01-08', KeepInTouchSchedule::for(rhythm: $rhythm, user: $this->michael)->nextOn()->toDateString());
    }

    /** @return array<string, array{int, RhythmFrequencyEnum}> */
    public static function frequenciesTheBoardHasAColumnFor(): array
    {
        return [
            'a week' => [7, RhythmFrequencyEnum::Weekly],
            'two weeks' => [14, RhythmFrequencyEnum::Fortnightly],
            'another number of days' => [21, RhythmFrequencyEnum::Days],
        ];
    }

    #[Test]
    public function it_keeps_at_most_ten_years_of_a_stay_in_touch(): void
    {
        $import = $this->started();
        $item = $import->items()->where('kind', 'reminder')->get()->firstOrFail(fn (AccountImportItem $item): bool => isset($item->payload['stay_in_touch_days']));
        $item->update(['payload' => [...$item->payload, 'stay_in_touch_days' => 4000]]);

        $this->writeEveryItem($import);

        $this->assertDatabaseHas('contact_rhythms', ['contact_id' => $this->contactCalled($import, 'Dwight')->id, 'interval_count' => 3650, 'interval_unit' => 'day']);
    }

    #[Test]
    public function it_leaves_out_a_stay_in_touch_of_a_contact_keep_in_touch_cannot_be_on_for(): void
    {
        $import = $this->started();
        $this->itemOfDwight($import)->update(['payload' => [...$this->itemOfDwight($import)->payload, 'properties' => [...$this->itemOfDwight($import)->payload['properties'], 'is_partial' => true]]]);
        $item = $this->stayInTouchItemOf($import);

        $this->writeEveryItem($import);

        $this->assertSame(AccountImportOutcomeEnum::LeftOut, $item->refresh()->outcome);
        $this->assertSame(AccountImportReasonEnum::KeepInTouchNotPossible->value, $item->reason);
    }

    #[Test]
    public function it_leaves_out_a_stay_in_touch_on_me(): void
    {
        $import = $this->started();
        $item = $this->stayInTouchItemOf($import);

        $item->update(['payload' => [...$item->payload, 'contact' => '10000000-0000-4000-8000-000000000001']]);

        $this->writeEveryItem($import);

        $this->assertSame(AccountImportOutcomeEnum::LeftOut, $item->refresh()->outcome);
        $this->assertSame(AccountImportReasonEnum::KeepInTouchNotPossible->value, $item->reason);
    }

    #[Test]
    public function it_keeps_the_stay_in_touch_of_an_archived_contact_out_of_sight(): void
    {
        $import = $this->started();
        $item = $this->stayInTouchItemOf($import);
        $item->update(['payload' => [...$item->payload, 'contact' => '10000000-0000-4000-8000-000000000004']]);

        $this->writeEveryItem($import);

        $vault = Vault::query()->findOrFail($import->vault_id);
        $pam = Contact::query()->where('vault_id', $vault->id)->where('first_name', 'Pam')->firstOrFail();

        $this->assertTrue($pam->is_archived);
        $this->assertSame(AccountImportOutcomeEnum::Imported, $item->refresh()->outcome);
        $this->assertDatabaseHas('contact_rhythms', ['contact_id' => $pam->id, 'interval_count' => 30]);
        $this->assertFalse($this->keptInTouchIds($vault)->contains($pam->id));
    }

    #[Test]
    public function it_falls_back_to_today_when_a_stay_in_touch_trigger_date_is_malformed(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-21 10:00'));
        $import = $this->startedWithNoInteractions();
        $item = $this->stayInTouchItemOf($import, 'not-a-date');

        $this->writeEveryItem($import);

        $rhythm = $this->rhythmOfDwight($import);

        $this->assertSame(AccountImportOutcomeEnum::Imported, $item->refresh()->outcome);
        $this->assertSame('2026-12-21', $rhythm->started_on->toDateString());
        $this->assertNull($rhythm->snoozed_until);
    }

    #[Test]
    public function it_falls_back_to_today_when_a_stay_in_touch_trigger_date_is_empty(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-21 10:00'));
        $import = $this->startedWithNoInteractions();
        $item = $this->stayInTouchItemOf($import, '');

        $this->writeEveryItem($import);

        $rhythm = $this->rhythmOfDwight($import);

        $this->assertSame(AccountImportOutcomeEnum::Imported, $item->refresh()->outcome);
        $this->assertSame('2026-12-21', $rhythm->started_on->toDateString());
        $this->assertNull($rhythm->snoozed_until);
    }

    #[Test]
    public function it_keeps_the_stay_in_touch_of_a_deceased_contact_out_of_sight(): void
    {
        Queue::fake();
        $file = json_decode((string) file_get_contents(base_path('tests/Fixtures/Imports/monica-4-small.json')), true, flags: JSON_THROW_ON_ERROR);

        foreach ($file['account']['data'][1]['values'] as &$contact) {
            if (($contact['properties']['first_name'] ?? null) === 'Dwight') {
                $contact['properties']['is_dead'] = true;
            }
        }

        unset($contact);

        $import = AccountImport::factory()->create(['user_id' => $this->michael->id]);
        Storage::disk('local')->put($import->path, json_encode($file, JSON_THROW_ON_ERROR));
        new ReadMonicaFourFile(import: $import)->execute();
        $import->refresh()->update(['status' => AccountImportStatusEnum::Read]);
        new StartAccountImport(
            user: $this->michael,
            import: $import,
            vaultName: 'Dunder Mifflin',
            meSourceUuid: '10000000-0000-4000-8000-000000000001',
        )->execute();

        $this->writeEveryItem($import);

        $vault = Vault::query()->findOrFail($import->vault_id);
        $dwight = Contact::query()->where('vault_id', $vault->id)->where('first_name', 'Dwight')->firstOrFail();

        $this->assertTrue($dwight->is_deceased);
        $this->assertDatabaseHas('contact_rhythms', ['contact_id' => $dwight->id, 'interval_count' => 30]);
        $this->assertFalse($this->keptInTouchIds($vault)->contains($dwight->id));
    }

    #[Test]
    public function it_leaves_out_a_second_reminder_on_the_same_birthday(): void
    {
        $import = $this->started();
        $item = $import->items()->where('kind', 'reminder')->get()->firstOrFail(fn ($item): bool => ($item->payload['reminder']['title'] ?? null) === 'Wish happy birthday to Michael');
        $duplicate = $item->replicate();
        $duplicate->position = $import->items()->max('position') + 1;
        $duplicate->save();

        $this->writeEveryItem($import);

        $this->assertSame(AccountImportOutcomeEnum::Imported, $item->refresh()->outcome);
        $this->assertSame(AccountImportOutcomeEnum::LeftOut, $duplicate->refresh()->outcome);
        $this->assertSame(AccountImportReasonEnum::BirthdayAlreadyHasAReminder->value, $duplicate->reason);
        $this->assertSame(1, Reminder::query()->where('name', 'Wish happy birthday to Michael')->count());
    }

    #[Test]
    public function it_writes_a_reminder_switched_off_in_monica_four_and_switches_it_off(): void
    {
        $import = $this->started();
        $item = $import->items()->where('kind', 'reminder')->get()->firstOrFail(fn ($item): bool => ($item->payload['reminder']['title'] ?? null) === 'Wish happy birthday to Michael');
        $item->update(['payload' => [...$item->payload, 'reminder' => [...$item->payload['reminder'], 'inactive' => true]]]);

        $this->writeEveryItem($import);

        $reminder = Reminder::query()->where('name', 'Wish happy birthday to Michael')->firstOrFail();

        $this->assertSame(AccountImportOutcomeEnum::Imported, $item->refresh()->outcome);
        $this->assertFalse($reminder->is_active);
        $this->assertInstanceOf(CarbonImmutable::class, $reminder->deactivated_at);
        $this->assertFalse($reminder->occurrences()->whereNull('cancelled_at')->exists());
    }

    #[Test]
    public function it_keeps_the_day_of_a_monthly_reminder_from_monica_four_on_the_last_days_of_a_month(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-18 10:00'));
        $import = $this->started();
        $item = $import->items()->where('kind', 'reminder')->get()->firstOrFail(fn ($item): bool => ($item->payload['reminder']['title'] ?? null) === 'Book the Dundies venue');
        $item->update(['payload' => [...$item->payload, 'reminder' => [...$item->payload['reminder'], 'initial_date' => '2025-01-31T00:00:00.000000Z', 'frequency_type' => 'month']]]);

        $this->writeEveryItem($import);

        $reminder = Reminder::query()->where('name', 'Book the Dundies venue')->firstOrFail();

        $this->assertSame(AccountImportOutcomeEnum::Imported, $item->refresh()->outcome);
        $this->assertSame(['2026-12-31', '2027-01-31', '2027-02-28'], $reminder->occurrences()->orderBy('local_date')->get()->map(fn ($occurrence): string => $occurrence->local_date->format('Y-m-d'))->all());
    }

    #[Test]
    public function it_keeps_a_past_one_time_reminder_as_a_dated_note_instead_of_leaving_it_out(): void
    {
        $import = $this->started();
        $item = $import->items()->where('kind', 'reminder')->get()->firstOrFail(fn ($item): bool => ($item->payload['reminder']['title'] ?? null) === 'Book the Dundies venue');
        $item->update(['payload' => [...$item->payload, 'reminder' => [...$item->payload['reminder'], 'initial_date' => '2020-01-10T00:00:00.000000Z', 'description' => 'Ask for the big room']]]);

        $this->writeEveryItem($import);

        $me = $this->me($import);
        $note = FieldValue::query()->where('field_key', 'note')->where('value_text', 'like', 'Reminder: Book the Dundies venue%')->sole();

        $this->assertSame('Reminder: Book the Dundies venue. Due 2020-01-10. Ask for the big room', $note->value_text);
        $this->assertSame('2020-01-10', $note->created_at->format('Y-m-d'));
        $this->assertSame('2020-01-10', FieldValueRow::query()->findOrFail($note->field_value_row_id)->created_at->format('Y-m-d'));
        $this->assertSame(AccountImportOutcomeEnum::Imported, $item->refresh()->outcome);
        $this->assertSame($note->field_value_row_id, $item->record_id);
        $this->assertSame(0, Reminder::query()->where('name', 'Book the Dundies venue')->count());
        $this->assertContains($note->value_text, $this->notesOf($me));
    }

    #[Test]
    public function it_keeps_the_description_of_a_reminder_as_a_note_beside_it(): void
    {
        $import = $this->started();
        $item = $import->items()->where('kind', 'reminder')->get()->firstOrFail(fn ($item): bool => ($item->payload['reminder']['title'] ?? null) === 'Wish happy birthday to Michael');
        $item->update(['payload' => [...$item->payload, 'reminder' => [...$item->payload['reminder'], 'description' => 'Call him, he likes that']]]);

        $this->writeEveryItem($import);

        $this->assertDatabaseHas('reminders', ['name' => 'Wish happy birthday to Michael']);
        $this->assertContains('Reminder: Wish happy birthday to Michael. Call him, he likes that', $this->notesOf($this->me($import)));
        $this->assertSame(AccountImportOutcomeEnum::Imported, $item->refresh()->outcome);
    }

    #[Test]
    public function it_judges_a_past_one_time_reminder_in_the_timezone_of_its_user(): void
    {
        $this->michael->update(['timezone' => 'Pacific/Auckland']);
        $this->travelTo(CarbonImmutable::parse('2026-12-17 21:00'));
        $import = $this->started();
        $item = $import->items()->where('kind', 'reminder')->get()->firstOrFail(fn ($item): bool => ($item->payload['reminder']['title'] ?? null) === 'Book the Dundies venue');
        $item->update(['payload' => [...$item->payload, 'reminder' => [...$item->payload['reminder'], 'initial_date' => '2026-12-18T00:00:00.000000Z']]]);

        $this->writeEveryItem($import);

        $this->assertSame(0, Reminder::query()->where('name', 'Book the Dundies venue')->count());
        $this->assertContains('Reminder: Book the Dundies venue. Due 2026-12-18', $this->notesOf($this->me($import)));
    }

    #[Test]
    public function it_marks_a_reminder_written_without_its_description_as_partly_written(): void
    {
        Field::query()->where('account_id', $this->michael->account_id)->where('key', 'note')->update(['key' => 'note_elsewhere']);
        $import = $this->started();
        $item = $import->items()->where('kind', 'reminder')->get()->firstOrFail(fn ($item): bool => ($item->payload['reminder']['title'] ?? null) === 'Wish happy birthday to Michael');
        $item->update(['payload' => [...$item->payload, 'reminder' => [...$item->payload['reminder'], 'description' => 'Call him, he likes that']]]);

        $this->writeEveryItem($import);

        $this->assertDatabaseHas('reminders', ['name' => 'Wish happy birthday to Michael']);
        $this->assertSame(AccountImportOutcomeEnum::Imported, $item->refresh()->outcome);
        $this->assertSame(AccountImportReasonEnum::PartlyWritten->value, $item->reason);
    }

    #[Test]
    public function it_leaves_out_a_past_one_time_reminder_when_its_note_cannot_be_written(): void
    {
        Field::query()->where('account_id', $this->michael->account_id)->where('key', 'note')->update(['key' => 'note_elsewhere']);
        $import = $this->started();
        $item = $import->items()->where('kind', 'reminder')->get()->firstOrFail(fn ($item): bool => ($item->payload['reminder']['title'] ?? null) === 'Book the Dundies venue');

        $this->writeEveryItem($import);

        $this->assertSame(AccountImportOutcomeEnum::LeftOut, $item->refresh()->outcome);
        $this->assertSame(AccountImportReasonEnum::RefusedWhileWriting->value, $item->reason);
    }

    #[Test]
    public function it_keeps_a_one_time_reminder_due_today_before_its_send_time(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-18 08:00'));
        $import = $this->started();
        $item = $import->items()->where('kind', 'reminder')->get()->firstOrFail(fn ($item): bool => ($item->payload['reminder']['title'] ?? null) === 'Book the Dundies venue');
        $item->update(['payload' => [...$item->payload, 'reminder' => [...$item->payload['reminder'], 'initial_date' => '2026-12-18T00:00:00.000000Z']]]);

        $this->writeEveryItem($import);

        $this->assertDatabaseHas('reminders', ['name' => 'Book the Dundies venue']);
        $this->assertSame(0, FieldValue::query()->where('field_key', 'note')->where('value_text', 'like', 'Reminder: Book the Dundies venue%')->count());
        $this->assertSame(AccountImportOutcomeEnum::Imported, $item->refresh()->outcome);
    }

    #[Test]
    public function it_keeps_a_one_time_reminder_due_today_as_a_note_once_its_send_time_has_passed(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-18 09:01'));
        $import = $this->started();
        $item = $import->items()->where('kind', 'reminder')->get()->firstOrFail(fn ($item): bool => ($item->payload['reminder']['title'] ?? null) === 'Book the Dundies venue');
        $item->update(['payload' => [...$item->payload, 'reminder' => [...$item->payload['reminder'], 'initial_date' => '2026-12-18T00:00:00.000000Z']]]);

        $this->writeEveryItem($import);

        $this->assertSame(0, Reminder::query()->where('name', 'Book the Dundies venue')->count());
        $this->assertContains('Reminder: Book the Dundies venue. Due 2026-12-18', $this->notesOf($this->me($import)));
        $this->assertSame(AccountImportOutcomeEnum::Imported, $item->refresh()->outcome);
    }

    #[Test]
    public function it_keeps_an_inactive_one_time_reminder_due_today_as_a_note_once_its_send_time_has_passed(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-18 09:01'));
        $import = $this->started();
        $item = $import->items()->where('kind', 'reminder')->get()->firstOrFail(fn ($item): bool => ($item->payload['reminder']['title'] ?? null) === 'Book the Dundies venue');
        $item->update(['payload' => [...$item->payload, 'reminder' => [...$item->payload['reminder'], 'initial_date' => '2026-12-18T00:00:00.000000Z', 'inactive' => true]]]);

        $this->writeEveryItem($import);

        $this->assertSame(0, Reminder::query()->where('name', 'Book the Dundies venue')->count());
        $this->assertContains('Reminder: Book the Dundies venue. Due 2026-12-18', $this->notesOf($this->me($import)));
        $this->assertSame(AccountImportOutcomeEnum::Imported, $item->refresh()->outcome);
    }

    #[Test]
    public function it_leaves_no_dangling_label_in_the_note_of_a_reminder_description_without_a_title(): void
    {
        $import = $this->started();
        $item = $import->items()->where('kind', 'reminder')->get()->firstOrFail(fn ($item): bool => ($item->payload['reminder']['title'] ?? null) === 'Wish happy birthday to Michael');
        $item->update(['payload' => [...$item->payload, 'reminder' => [...$item->payload['reminder'], 'title' => '', 'description' => 'Call him, he likes that']]]);

        $this->writeEveryItem($import);

        $notes = $this->notesOf($this->me($import));

        $this->assertContains('Reminder: Call him, he likes that', $notes);
        $this->assertNotContains('Reminder: . Call him, he likes that', $notes);
    }

    #[Test]
    public function it_keeps_no_description_of_a_second_reminder_on_a_birthday_already_covered(): void
    {
        $import = $this->started();
        $item = $import->items()->where('kind', 'reminder')->get()->firstOrFail(fn ($item): bool => ($item->payload['reminder']['title'] ?? null) === 'Wish happy birthday to Michael');
        $duplicate = $item->replicate();
        $duplicate->position = $import->items()->max('position') + 1;
        $duplicate->payload = [...$duplicate->payload, 'reminder' => [...$duplicate->payload['reminder'], 'description' => 'Call him, he likes that']];
        $duplicate->save();

        $this->writeEveryItem($import);

        $this->assertSame(AccountImportReasonEnum::BirthdayAlreadyHasAReminder->value, $duplicate->refresh()->reason);
        $this->assertSame(0, FieldValue::query()->where('field_key', 'note')->where('value_text', 'like', '%Call him, he likes that%')->count());
    }

    #[Test]
    public function it_does_not_link_a_past_one_time_reminder_note_as_a_remembrance_reminder(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-19 10:00'));
        $import = $this->started();
        $reminderItem = $import->items()->where('kind', 'reminder')->get()->firstOrFail(fn ($item): bool => ($item->payload['reminder']['title'] ?? null) === 'Book the Dundies venue');
        $dwightSourceUuid = $this->itemOfDwight($import)->source_uuid;

        $this->writeEveryItem($import);

        $reminderItem->refresh();
        $this->assertSame(new FieldValueRow()->getMorphClass(), $reminderItem->record_type);

        $dwight = $this->contactCalled($import, 'Dwight');
        $unrelated = Reminder::factory()->create([
            'id' => $reminderItem->record_id,
            'vault_id' => $import->vault_id,
            'account_id' => $this->michael->account_id,
            'remindable_type' => $dwight->getMorphClass(),
            'remindable_id' => $dwight->id,
            'source' => ReminderSourceEnum::Manual,
            'name' => 'Unrelated reminder',
        ]);
        $dwight->update(['is_deceased' => false, 'remembrance_reminder_id' => null]);

        $deceasedItem = AccountImportItem::factory()->create([
            'account_import_id' => $import->id,
            'kind' => 'deceased',
            'source_uuid' => 'deceased-dwight-past-reminder',
            'position' => $import->items()->max('position') + 1,
            'outcome' => null,
            'payload' => [
                'contact' => $dwightSourceUuid,
                'is_deceased' => true,
                'remembrance_reminder' => $reminderItem->source_uuid,
            ],
        ]);

        new WriteAccountImportItem(user: $this->michael, import: $import, item: $deceasedItem)->execute();

        $this->assertNull($dwight->refresh()->remembrance_reminder_id);
        $this->assertNotSame($unrelated->id, $dwight->remembrance_reminder_id);
    }

    #[Test]
    public function it_writes_a_gender_and_a_birthday_with_no_field_to_hold_them_as_notes_naming_them(): void
    {
        Field::query()->where('account_id', $this->michael->account_id)->where('key', 'gender')->update(['key' => 'gender_elsewhere']);
        Field::query()->where('account_id', $this->michael->account_id)->where('key', 'birthday')->update(['key' => 'birthday_elsewhere']);

        $import = $this->imported();
        $notes = $this->notesOf($this->contactCalled($import, 'Dwight'));

        $this->assertContains('Gender: Man', $notes);
        $this->assertContains('Birthday: 01-20', $notes);
    }

    #[Test]
    public function it_counts_the_values_it_writes_inside_a_contact(): void
    {
        $import = $this->started();
        $dwight = $this->itemOfDwight($import);
        $dwight->update(['payload' => [...$dwight->payload, 'notes' => [['body' => 'Bears.'], ['body' => 'Beets.']], 'gifts' => [['name' => 'A bobblehead']]]]);

        $this->writeEveryItem($import);

        $this->assertSame(2, $dwight->refresh()->payload['written']['notes']);
        $this->assertSame(1, $dwight->payload['written']['gifts']);
    }

    #[Test]
    public function it_keeps_a_note_body_as_written_through_an_import(): void
    {
        $import = $this->started();
        $dwight = $this->itemOfDwight($import);
        $body = "    \$award = 'Hottest';\n\nsecond line\n\n";
        $dwight->update(['payload' => [...$dwight->payload, 'notes' => [['body' => $body], ['body' => "  \n\t "]]]]);

        $this->writeEveryItem($import);

        $this->assertContains($body, $this->notesOf($this->contactCalled($import, 'Dwight')));
        $this->assertSame(1, $dwight->refresh()->payload['written']['notes']);
    }

    #[Test]
    public function it_still_trims_a_note_fallback_for_an_address_while_keeping_a_note_body_as_written(): void
    {
        Field::query()->where('account_id', $this->michael->account_id)->where('key', 'address')->update(['key' => 'address_elsewhere']);

        $import = $this->started();
        $item = $import->items()->where('kind', 'contact')->get()->firstOrFail(fn (AccountImportItem $candidate): bool => ! empty($candidate->payload['addresses'] ?? []));
        $payload = $item->payload;
        $payload['addresses'][0]['street'] = ' '.$payload['addresses'][0]['street'];
        $payload['addresses'][0]['country'] = ($payload['addresses'][0]['country'] ?? '').' ';
        $body = "  first line\n\nsecond line\n";
        $payload['notes'] = [...($payload['notes'] ?? []), ['body' => $body]];
        $item->update(['payload' => $payload]);

        $this->writeEveryItem($import);

        $notes = $this->notesOf($this->me($import));
        $addressNote = array_values(array_filter($notes, fn (string $note): bool => str_contains($note, 'Kellum Court')));
        $this->assertCount(1, $addressNote);
        $this->assertSame('126 Kellum Court, Scranton, PA, 18510, US', $addressNote[0]);
        $this->assertContains($body, $notes);
    }

    #[Test]
    public function it_does_not_count_a_value_it_could_not_write_inside_a_contact(): void
    {
        Field::query()->where('account_id', $this->michael->account_id)->where('key', 'note')->update(['key' => 'note_elsewhere']);
        $import = $this->started();
        $dwight = $this->itemOfDwight($import);
        $dwight->update(['payload' => [...$dwight->payload, 'notes' => [['body' => 'Bears.']], 'gifts' => [['name' => 'A bobblehead']]]]);

        $this->writeEveryItem($import);

        $this->assertArrayNotHasKey('notes', $dwight->refresh()->payload['written'] ?? []);
        $this->assertArrayNotHasKey('gifts', $dwight->payload['written'] ?? []);
    }

    #[Test]
    public function it_goes_on_past_a_value_of_the_wrong_type(): void
    {
        $import = $this->started();
        $pet = $import->items()->where('kind', 'pet')->firstOrFail();
        $pet->update(['payload' => [...$pet->payload, 'category' => 7]]);
        $lifeEvent = $import->items()->where('kind', 'life_event')->firstOrFail();
        $lifeEvent->update(['payload' => [...$lifeEvent->payload, 'nature' => null, 'type' => ['first_kiss']]]);

        $this->writeEveryItem($import);

        $this->assertSame(AccountImportOutcomeEnum::Imported, $pet->refresh()->outcome);
        $this->assertTrue(Entity::query()->where('vault_id', $import->vault_id)->where('name', "Mose's goat")->exists());
        $this->assertSame(AccountImportOutcomeEnum::LeftOut, $lifeEvent->refresh()->outcome);
        $this->assertSame(AccountImportReasonEnum::RefusedWhileWriting->value, $lifeEvent->reason);
        $this->assertSame(0, $import->items()->whereNull('outcome')->count());
    }

    #[Test]
    public function it_logs_a_value_it_leaves_out_and_goes_on(): void
    {
        LogFacade::spy();
        $import = $this->started();
        $stamfordFile = File::factory()->create();
        $import->items()->where('kind', 'file')->where('source_uuid', '30000000-0000-4000-8000-000000000001')->firstOrFail()->update([
            'outcome' => AccountImportOutcomeEnum::Imported,
            'record_type' => $stamfordFile->getMorphClass(),
            'record_id' => $stamfordFile->id,
        ]);
        $dwight = $import->items()->where('kind', 'contact')->get()->firstOrFail(fn (AccountImportItem $item): bool => ($item->payload['properties']['first_name'] ?? null) === 'Dwight');
        $dwight->update(['payload' => [...$dwight->payload, 'photos' => ['30000000-0000-4000-8000-000000000001']]]);

        $this->writeEveryItem($import);

        $this->assertSame(AccountImportOutcomeEnum::Imported, $dwight->refresh()->outcome);
        LogFacade::shouldHaveReceived('warning')->with('Left out a value an import could not write.', Mockery::on(fn (array $context): bool => $context['item'] === $dwight->id && $context['field'] === 'photo/image'));
    }

    #[Test]
    public function it_reads_the_type_of_a_monica_4_relationship_as_what_the_other_person_is(): void
    {
        $import = $this->started();
        $items = $import->items()->where('kind', 'relationship');
        // Classic writes each relationship once from either side: keep one side, so that nothing hides a wrong direction.
        (clone $items)->whereIn('source_uuid', ['a0000000-0000-4000-8000-000000000002', 'a0000000-0000-4000-8000-000000000004'])->delete();
        $child = (clone $items)->where('source_uuid', 'a0000000-0000-4000-8000-000000000001')->firstOrFail();
        $godson = (clone $items)->where('source_uuid', 'a0000000-0000-4000-8000-000000000003')->firstOrFail();
        $child->update(['payload' => [...$child->payload, 'type' => 'child']]);
        $godson->update(['payload' => [...$godson->payload, 'type' => 'godson']]);

        $this->writeEveryItem($import);

        $michael = $this->contactCalled($import, 'Michael');
        $jim = $this->contactCalled($import, 'Jim');
        $cece = $this->contactCalled($import, 'Cece');
        $types = RelationshipType::query()->where('account_id', $this->michael->account_id);
        $parentChild = (clone $types)->where('key', RelationshipTypeEnum::ParentChild->value)->firstOrFail();
        $godparent = (clone $types)->where('name', 'Godparent')->firstOrFail();

        $this->assertSame(AccountImportOutcomeEnum::Imported, $child->refresh()->outcome);
        $this->assertSame(AccountImportOutcomeEnum::Imported, $godson->refresh()->outcome);
        $this->assertSame(2, Relationship::query()->where('vault_id', $import->vault_id)->count());
        $this->assertDatabaseHas('relationships', ['relationship_type_id' => $parentChild->id, 'contact_a_id' => $cece->id, 'contact_b_id' => $jim->id]);
        $this->assertDatabaseHas('relationships', ['relationship_type_id' => $godparent->id, 'contact_a_id' => $cece->id, 'contact_b_id' => $michael->id]);
    }

    #[Test]
    public function it_leaves_out_a_monica_4_relationship_that_would_make_somebody_their_own_ancestor(): void
    {
        Exceptions::fake();
        $import = $this->started();
        $godfather = $import->items()->where('kind', 'relationship')->where('source_uuid', 'a0000000-0000-4000-8000-000000000003')->firstOrFail();
        $godfather->update(['payload' => [
            ...$godfather->payload,
            'type' => 'child',
            'contact_is' => '10000000-0000-4000-8000-000000000005',
            'of_contact' => '10000000-0000-4000-8000-000000000003',
        ]]);

        $this->writeEveryItem($import);

        $godfather->refresh();

        $this->assertSame(AccountImportOutcomeEnum::LeftOut, $godfather->outcome);
        $this->assertSame(AccountImportReasonEnum::ParentageLoop->value, $godfather->reason);
        $this->assertSame(1, Relationship::query()->where('vault_id', $import->vault_id)->count());
        Exceptions::assertNothingReported();
    }

    #[Test]
    public function it_leaves_out_a_relationship_the_vault_already_holds(): void
    {
        Queue::fake();
        Exceptions::fake();

        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $jim = new CreateContact(user: $this->michael, vault: $scranton, firstName: 'Jim', lastName: 'Halpert')->execute();
        $pam = new CreateContact(user: $this->michael, vault: $scranton, firstName: 'Pam', lastName: 'Beesly')->execute();
        new CreateRelationship(
            user: $this->michael,
            vault: $scranton,
            contact: $jim,
            relationshipType: RelationshipType::query()->where('account_id', $this->michael->account_id)->where('key', RelationshipTypeEnum::Spouse->value)->firstOrFail(),
            otherContact: $pam,
        )->execute();

        $holder = $this->accountHolder('Pam', 'Beesly');
        $import = $this->readMonicaImport($holder, $this->exported($scranton));
        $marriage = $import->items()->where('kind', 'relationship')->sole();
        $repeated = $marriage->replicate();
        $repeated->source_uuid = '50000000-0000-4000-8000-000000000002';
        $repeated->payload = [
            ...$marriage->payload,
            'uuid' => '50000000-0000-4000-8000-000000000002',
            'contact' => $marriage->payload['other_contact'],
            'other_contact' => $marriage->payload['contact'],
        ];
        $repeated->save();
        new StartAccountImport(user: $holder, import: $import, vaultName: 'Scranton')->execute();

        $this->writeEveryItem($import);

        $repeated->refresh();

        $this->assertSame(AccountImportOutcomeEnum::LeftOut, $repeated->outcome);
        $this->assertSame(AccountImportReasonEnum::RelationshipAlreadyRecorded->value, $repeated->reason);
        $this->assertSame(1, Relationship::query()->where('vault_id', $import->refresh()->vault_id)->count());
        Exceptions::assertNothingReported();
    }

    #[Test]
    public function it_leaves_out_a_relationship_that_would_make_somebody_their_own_ancestor(): void
    {
        Queue::fake();
        Exceptions::fake();

        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $jim = new CreateContact(user: $this->michael, vault: $scranton, firstName: 'Jim', lastName: 'Halpert')->execute();
        $cece = new CreateContact(user: $this->michael, vault: $scranton, firstName: 'Cece', lastName: 'Halpert')->execute();
        new CreateRelationship(
            user: $this->michael,
            vault: $scranton,
            contact: $jim,
            relationshipType: RelationshipType::query()->where('account_id', $this->michael->account_id)->where('key', RelationshipTypeEnum::ParentChild->value)->firstOrFail(),
            otherContact: $cece,
        )->execute();

        $pam = $this->accountHolder('Pam', 'Beesly');
        $import = $this->readMonicaImport($pam, $this->exported($scranton));
        $parentage = $import->items()->where('kind', 'relationship')->sole();
        $reversed = $parentage->replicate();
        $reversed->source_uuid = '50000000-0000-4000-8000-000000000001';
        $reversed->payload = [
            ...$parentage->payload,
            'uuid' => '50000000-0000-4000-8000-000000000001',
            'contact' => $parentage->payload['other_contact'],
            'other_contact' => $parentage->payload['contact'],
        ];
        $reversed->save();
        new StartAccountImport(user: $pam, import: $import, vaultName: 'Scranton')->execute();

        $this->writeEveryItem($import);

        $reversed->refresh();

        $this->assertSame(AccountImportOutcomeEnum::LeftOut, $reversed->outcome);
        $this->assertSame(AccountImportReasonEnum::ParentageLoop->value, $reversed->reason);
        $this->assertSame(1, Relationship::query()->where('vault_id', $import->refresh()->vault_id)->count());
        Exceptions::assertNothingReported();
    }

    #[Test]
    public function it_keeps_when_you_last_talked_to_a_contact_from_what_monica_4_recorded(): void
    {
        new CreateDefaultLifeEventTypes(user: $this->michael)->handle();
        $import = $this->started();

        $this->writeEveryItem($import);

        $events = LifeEvent::query()
            ->where('vault_id', $import->vault_id)
            ->with('lifeEventType')
            ->get()
            ->keyBy(fn (LifeEvent $lifeEvent): string => $lifeEvent->lifeEventType->key ?? $lifeEvent->lifeEventType->name);

        foreach (['call', 'message', 'time_together'] as $nature) {
            $this->assertTrue($events[$nature]->user_was_there, $nature);
            $this->assertNull($events[$nature]->is_in_person, $nature);
        }

        $dwight = $this->contactCalled($import, 'Dwight');

        $this->assertSame('2019-06-01', $dwight->last_interaction_at?->toDateString());
        $this->assertNull($dwight->last_seen_from);
        $this->assertNull($dwight->last_seen_to);
        $this->assertNull($dwight->last_seen_life_event_id);
        $this->assertSame('2018-07-25', $this->contactCalled($import, 'Jim')->last_interaction_at?->toDateString());
        $this->assertSame('2018-07-25', $this->contactCalled($import, 'Pam')->last_interaction_at?->toDateString());
    }

    #[Test]
    public function it_does_not_take_a_life_event_a_death_or_a_first_meeting_as_an_interaction(): void
    {
        new CreateDefaultLifeEventTypes(user: $this->michael)->handle();
        $import = $this->started([
            'version' => ReadMonicaFourFile::VERSION,
            'account' => [
                'data' => [['type' => 'contact', 'values' => [[
                    'uuid' => '10000000-0000-4000-8000-000000000009',
                    'created_at' => '2005-03-24T09:00:00Z',
                    'properties' => [
                        'first_name' => 'Creed',
                        'is_dead' => true,
                        'deceased_date' => ['is_age_based' => false, 'is_year_unknown' => false, 'date' => '2022-01-01T00:00:00Z'],
                        'first_met_date' => ['is_age_based' => false, 'is_year_unknown' => false, 'date' => '2022-06-01T00:00:00Z'],
                    ],
                    'data' => [
                        ['type' => 'call', 'values' => [['uuid' => '60000000-0000-4000-8000-000000000015', 'properties' => ['called_at' => '2020-05-01T10:00:00Z', 'content' => 'Still here.']]]],
                        ['type' => 'life_event', 'values' => [['uuid' => '60000000-0000-4000-8000-000000000014', 'properties' => ['name' => 'New job', 'happened_at' => '2021-05-01T00:00:00Z', 'type' => '80000000-0000-4000-8000-000000000001']]]],
                    ],
                ]]]],
                'instance' => ['life_event_types' => [['uuid' => '80000000-0000-4000-8000-000000000001', 'properties' => ['translation_key' => 'new_job']]]],
            ],
        ]);

        $this->writeEveryItem($import);

        $creed = $this->contactCalled($import, 'Creed');
        $lifeEvents = LifeEvent::query()->where('vault_id', $import->vault_id)->orderBy('happened_on')->get();

        $this->assertSame(['2020-05-01', '2021-05-01', '2022-01-01', '2022-06-01'], $lifeEvents->map(fn (LifeEvent $lifeEvent): string => $lifeEvent->happened_on->toDateString())->all());

        foreach ($lifeEvents->skip(1) as $lifeEvent) {
            $this->assertFalse($lifeEvent->user_was_there, $lifeEvent->happened_on->toDateString());
        }

        $this->assertSame('2020-05-01', $creed->last_interaction_at?->toDateString());
    }

    #[Test]
    public function it_does_not_count_a_first_meeting_with_your_own_contact_as_an_interaction(): void
    {
        new CreateDefaultLifeEventTypes(user: $this->michael)->handle();

        $file = json_decode((string) file_get_contents(base_path('tests/Fixtures/Imports/monica-4-small.json')), true, flags: JSON_THROW_ON_ERROR);
        $contacts = &$file['account']['data'][1]['values'];

        foreach ($contacts as &$contact) {
            if (($contact['uuid'] ?? null) === '10000000-0000-4000-8000-000000000005') {
                $contact['properties']['first_met_date'] = ['is_age_based' => false, 'is_year_unknown' => false, 'date' => '2022-01-01T00:00:00Z'];
                $contact['properties']['first_met_through'] = '10000000-0000-4000-8000-000000000001';
            }
        }

        unset($contact, $contacts);

        $import = $this->started($file);
        $me = $this->me($import);

        $this->writeEveryItem($import);

        $firstMeeting = LifeEvent::query()->where('vault_id', $import->vault_id)->whereDate('happened_on', '2022-01-01')->sole();

        $this->assertFalse($firstMeeting->user_was_there);
        $this->assertNotContains($me->id, $firstMeeting->participants()->pluck('participant_id')->all());
        $this->assertSame('2021-05-01', $me->refresh()->last_interaction_at?->toDateString());
        $this->assertNull($this->contactCalled($import, 'Cece')->last_interaction_at);
    }

    #[Test]
    public function it_writes_a_life_event_a_death_and_a_first_meeting_of_the_contact_that_is_you(): void
    {
        new CreateDefaultLifeEventTypes(user: $this->michael)->handle();

        $file = json_decode((string) file_get_contents(base_path('tests/Fixtures/Imports/monica-4-small.json')), true, flags: JSON_THROW_ON_ERROR);
        $contacts = &$file['account']['data'][1]['values'];

        foreach ($contacts as &$contact) {
            if (($contact['uuid'] ?? null) === '10000000-0000-4000-8000-000000000001') {
                $contact['properties']['is_dead'] = true;
                $contact['properties']['deceased_date'] = ['is_age_based' => false, 'is_year_unknown' => false, 'date' => '2022-01-01T00:00:00Z'];
                $contact['properties']['first_met_date'] = ['is_age_based' => false, 'is_year_unknown' => false, 'date' => '2022-06-01T00:00:00Z'];
                $contact['properties']['first_met_through'] = '10000000-0000-4000-8000-000000000005';
                $contact['data'][] = ['count' => 1, 'type' => 'life_event', 'values' => [[
                    'uuid' => '60000000-0000-4000-8000-000000000099',
                    'properties' => ['name' => 'A kiss', 'happened_at' => '2021-05-01T00:00:00Z', 'type' => '80000000-0000-4000-8000-000000000002'],
                ]]];
            }
        }

        unset($contact, $contacts);

        $import = $this->started($file);

        $this->writeEveryItem($import);

        $me = $this->me($import);

        $this->assertSame(0, $import->items()->where('reason', AccountImportReasonEnum::RefusedWhileWriting->value)->count());
        $written = LifeEvent::query()
            ->where('vault_id', $import->vault_id)
            ->get()
            ->map(fn (LifeEvent $lifeEvent): string => $lifeEvent->happened_on->toDateString())
            ->sort()
            ->values()
            ->all();

        $this->assertContains('2021-05-01', $written);
        $this->assertContains('2022-01-01', $written);
        $this->assertContains('2022-06-01', $written);
        $this->assertTrue($me->refresh()->is_me);

        $cece = $this->contactCalled($import, 'Cece');
        $firstMeeting = LifeEvent::query()->where('vault_id', $import->vault_id)->whereDate('happened_on', '2022-06-01')->sole();
        $this->assertNotContains($cece->id, $firstMeeting->participants()->pluck('participant_id')->all());
        $this->assertNull($cece->refresh()->last_interaction_at);
    }

    #[Test]
    public function it_keeps_whether_the_user_was_there_through_an_export_and_back(): void
    {
        Queue::fake();

        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $jim = new CreateContact(user: $this->michael, vault: $scranton, firstName: 'Jim', lastName: 'Halpert')->execute();
        $lunch = $this->lifeEventTypeAsking($this->michael, 'Lunch');

        foreach (['Attended' => true, 'Heard about' => false] as $title => $userWasThere) {
            new CreateLifeEvent(user: $this->michael, vault: $scranton, contact: $jim, lifeEventType: $lunch, happenedOn: CarbonImmutable::parse('2026-06-01'), title: $title, userWasThere: $userWasThere)->execute();
        }

        $pam = $this->accountHolder('Pam', 'Beesly');
        $import = $this->readMonicaImport($pam, $this->exported($scranton));
        new StartAccountImport(user: $pam, import: $import, vaultName: 'Scranton')->execute();

        $this->writeEveryItem($import);

        $vaultId = $import->refresh()->vault_id;
        $this->assertTrue(LifeEvent::query()->where('vault_id', $vaultId)->where('title', 'Attended')->sole()->user_was_there);
        $this->assertFalse(LifeEvent::query()->where('vault_id', $vaultId)->where('title', 'Heard about')->sole()->user_was_there);
    }

    #[Test]
    public function it_keeps_the_answer_the_precision_and_the_end_day_and_works_last_seen_out_at_once(): void
    {
        Queue::fake();
        $this->travelTo(CarbonImmutable::parse('2026-12-14 10:00'));

        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $jim = new CreateContact(user: $this->michael, vault: $scranton, firstName: 'Jim', lastName: 'Halpert')->execute();
        $dwight = new CreateContact(user: $this->michael, vault: $scranton, firstName: 'Dwight', lastName: 'Schrute')->execute();
        $lunch = $this->lifeEventTypeAsking($this->michael, 'Lunch');

        new CreateLifeEvent(user: $this->michael, vault: $scranton, contact: $jim, lifeEventType: $lunch, happenedOn: CarbonImmutable::parse('2026-04-15'), title: 'April', userWasThere: true, datePrecision: DatePrecisionEnum::Month, inPerson: true)->execute();
        new CreateLifeEvent(user: $this->michael, vault: $scranton, contact: $dwight, lifeEventType: $lunch, happenedOn: CarbonImmutable::parse('2026-05-04'), title: 'Trip', userWasThere: true, inPerson: true, endedOn: CarbonImmutable::parse('2026-05-07'))->execute();
        new CreateLifeEvent(user: $this->michael, vault: $scranton, contact: $dwight, lifeEventType: $lunch, happenedOn: CarbonImmutable::parse('2026-06-01'), title: 'Remote', userWasThere: true, inPerson: false)->execute();
        new CreateLifeEvent(user: $this->michael, vault: $scranton, contact: $dwight, lifeEventType: $lunch, happenedOn: CarbonImmutable::parse('2026-06-02'), title: 'Unsaid', userWasThere: true)->execute();

        $pam = $this->accountHolder('Pam', 'Beesly');
        $import = $this->readMonicaImport($pam, $this->exported($scranton));
        new StartAccountImport(user: $pam, import: $import, vaultName: 'Scranton')->execute();

        $this->writeEveryItem($import);

        $vaultId = $import->refresh()->vault_id;
        $event = fn (string $title): LifeEvent => LifeEvent::query()->where('vault_id', $vaultId)->where('title', $title)->sole();

        $this->assertTrue($event('April')->is_in_person);
        $this->assertSame(DatePrecisionEnum::Month, $event('April')->date_precision);
        $this->assertTrue($event('Trip')->is_in_person);
        $this->assertSame('2026-05-07', $event('Trip')->ended_on?->toDateString());
        $this->assertFalse($event('Remote')->is_in_person);
        $this->assertNull($event('Unsaid')->is_in_person);

        $importedJim = Contact::query()->where('vault_id', $vaultId)->where('first_name', 'Jim')->sole();
        $importedDwight = Contact::query()->where('vault_id', $vaultId)->where('first_name', 'Dwight')->sole();
        $this->assertSame('2026-04-01', $importedJim->last_seen_from?->toDateString());
        $this->assertSame('2026-04-30', $importedJim->last_seen_to?->toDateString());
        $this->assertSame($event('April')->id, $importedJim->last_seen_life_event_id);
        $this->assertSame('2026-05-07', $importedDwight->last_seen_to?->toDateString());
        $this->assertSame($event('Trip')->id, $importedDwight->last_seen_life_event_id);
    }

    #[Test]
    public function it_does_not_reuse_a_type_that_suggests_another_mode_than_the_file_says(): void
    {
        Queue::fake();

        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $jim = new CreateContact(user: $this->michael, vault: $scranton, firstName: 'Jim', lastName: 'Halpert')->execute();
        $theirs = LifeEventType::query()->where('account_id', $this->michael->account_id)->where('key', 'meal')->firstOr(fn (): LifeEventType => tap($this->lifeEventTypeAsking($this->michael, 'Meal'))->update(['key' => 'meal', 'is_system' => true]));
        $theirs->update(['is_in_person' => false]);
        new CreateLifeEvent(user: $this->michael, vault: $scranton, contact: $jim, lifeEventType: $theirs, happenedOn: CarbonImmutable::parse('2026-06-01'), title: 'Lunch')->execute();

        $importing = fn (?bool $ownMode): array => (function () use ($scranton, $ownMode): array {
            $pam = $this->accountHolder('Pam'.random_int(1, 9999), 'Beesly');
            $own = LifeEventType::query()->where('account_id', $pam->account_id)->where('key', 'meal')->firstOr(fn (): LifeEventType => tap($this->lifeEventTypeAsking($pam, 'Meal'))->update(['key' => 'meal', 'is_system' => true]));
            $own->update(['is_in_person' => $ownMode]);

            $import = $this->readMonicaImport($pam, $this->exported($scranton));
            new StartAccountImport(user: $pam, import: $import, vaultName: 'Scranton')->execute();
            $this->writeEveryItem($import);

            return [$own->refresh()->is_in_person, LifeEventType::query()->where('account_id', $pam->account_id)->count()];
        })();

        [$differentMode, $differentTypes] = $importing(true);
        [$sameMode, $sameTypes] = $importing(false);

        $this->assertTrue($differentMode);
        $this->assertSame($sameTypes + 1, $differentTypes);
        $this->assertFalse($sameMode);
    }

    #[Test]
    public function it_takes_the_user_as_absent_from_a_life_event_of_an_older_export_that_does_not_list_them(): void
    {
        Queue::fake();

        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $jim = new CreateContact(user: $this->michael, vault: $scranton, firstName: 'Jim', lastName: 'Halpert')->execute();
        new CreateLifeEvent(user: $this->michael, vault: $scranton, contact: $jim, lifeEventType: $this->lifeEventTypeAsking($this->michael, 'Lunch'), happenedOn: CarbonImmutable::parse('2026-06-01'), title: 'Lunch', userWasThere: true)->execute();

        $pam = $this->accountHolder('Pam', 'Beesly');
        $import = $this->readMonicaImport($pam, $this->exported($scranton));
        $item = $import->items()->where('kind', 'life_event')->sole();
        $payload = $item->payload;
        unset($payload['user_was_there']);
        $payload['participants'] = array_slice($payload['participants'], 0, 1);
        $item->update(['payload' => $payload]);
        new StartAccountImport(user: $pam, import: $import, vaultName: 'Scranton')->execute();

        $this->writeEveryItem($import);

        $this->assertFalse(LifeEvent::query()->where('vault_id', $import->refresh()->vault_id)->sole()->user_was_there);
    }

    #[Test]
    public function it_brings_a_contact_of_an_older_export_that_does_not_hold_keep_in_touch(): void
    {
        $item = $this->contactItemWithKeepInTouch(null);

        $this->assertNull($item->reason);
        $this->assertFalse(Contact::query()->findOrFail($item->record_id)->rhythm()->exists());
    }

    /** @param array<string, mixed> $invalid */
    #[Test]
    #[DataProvider('invalidKeepInTouch')]
    public function it_marks_a_contact_as_partly_written_when_its_keep_in_touch_is_not_valid(array $invalid): void
    {
        $item = $this->contactItemWithKeepInTouch(['frequency' => 'days', 'days' => 30, 'started_on' => '2026-03-02', 'snoozed_until' => null, ...$invalid]);

        $this->assertSame(AccountImportReasonEnum::PartlyWritten->value, $item->reason);
        $this->assertFalse(Contact::query()->findOrFail($item->record_id)->rhythm()->exists());
    }

    /** @return array<string, array{array<string, mixed>}> */
    public static function invalidKeepInTouch(): array
    {
        return [
            'an unknown frequency' => [['frequency' => 'hourly']],
            'no days' => [['days' => 0]],
            'an unreadable start day' => [['started_on' => 'not-a-date']],
            'an unreadable snooze day' => [['snoozed_until' => 'not-a-date']],
        ];
    }

    #[Test]
    public function it_updates_a_contact_as_often_however_many_notes_the_file_holds(): void
    {
        $this->freezeSecond();

        $updates = 0;
        DB::listen(function (QueryExecuted $query) use (&$updates): void {
            if (str_starts_with(str_replace(['"', '`'], '', $query->sql), 'update contacts')) {
                $updates++;
            }
        });
        $import = $this->started();
        $item = $this->itemOfDwight($import);
        $payload = $item->payload;
        $updatesWith = function (int $notes) use ($import, $item, $payload, &$updates): int {
            $item->update(['payload' => [...$payload, 'notes' => array_fill(0, $notes, ['body' => 'Bears. Beets.'])], 'outcome' => null]);
            $updates = 0;

            new WriteAccountImportItem(user: $import->user, import: $import, item: $item->refresh())->execute();

            return $updates;
        };

        $withOneNote = $updatesWith(1);
        $withFiveNotes = $updatesWith(5);

        $this->assertGreaterThan(0, $withOneNote);
        $this->assertSame($withOneNote, $withFiveNotes);
    }

    /** @param array<string, mixed>|null $keepInTouch */
    private function contactItemWithKeepInTouch(?array $keepInTouch): AccountImportItem
    {
        Queue::fake();

        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $jim = new CreateContact(user: $this->michael, vault: $scranton, firstName: 'Jim', lastName: 'Halpert')->execute();

        $pam = $this->accountHolder('Pam', 'Beesly');
        $import = $this->readMonicaImport($pam, $this->exported($scranton));
        $item = $import->items()->where('kind', 'contact')->where('source_uuid', $jim->uuid)->sole();
        $payload = Arr::except($item->payload, 'keep_in_touch');
        $item->update(['payload' => $keepInTouch === null ? $payload : [...$payload, 'keep_in_touch' => $keepInTouch]]);
        new StartAccountImport(user: $pam, import: $import, vaultName: 'Scranton')->execute();

        $this->writeEveryItem($import);

        return $item->refresh();
    }

    #[Test]
    public function it_keeps_when_each_record_was_created_in_the_file(): void
    {
        new CreateDefaultLifeEventTypes(user: $this->michael)->handle();
        $import = $this->started();

        foreach (['pet', 'call', 'reminder', 'relationship'] as $kind) {
            $item = $import->items()->where('kind', $kind)->firstOrFail();
            $item->update(['payload' => [...$item->payload, 'created_at' => '2009-03-26T09:00:00Z']]);
        }

        $this->writeEveryItem($import);

        foreach (['pet', 'call', 'reminder', 'relationship'] as $kind) {
            $createdAt = $import->items()->where('kind', $kind)->whereNotNull('record_id')->firstOrFail()->record?->getAttribute('created_at');

            $this->assertInstanceOf(CarbonInterface::class, $createdAt);
            $this->assertSame('2009-03-26', $createdAt->format('Y-m-d'), $kind);
        }
    }

    #[Test]
    public function it_keeps_when_each_note_was_created_in_a_monica_4_file(): void
    {
        $import = $this->started();
        $this->writeEveryItem($import);

        $note = FieldValue::query()->where('field_key', 'note')->where('value_text', 'Hosts the Dundies every year.')->sole();

        $this->assertSame('2019-01-02', $note->created_at->format('Y-m-d'));
        $this->assertSame('2019-01-02', $note->updated_at->format('Y-m-d'));
        $row = FieldValueRow::query()->findOrFail($note->field_value_row_id);
        $this->assertSame('2019-01-02', $row->created_at->format('Y-m-d'));
        $this->assertSame('2019-01-02', $row->updated_at->format('Y-m-d'));

        $mug = FieldValue::query()->where('field_key', 'note')->where('value_text', "World's best boss mug on the desk.")->sole();

        $this->assertSame('2018-01-02', $mug->created_at->format('Y-m-d'));
    }

    #[Test]
    public function it_keeps_when_a_note_made_from_a_gift_was_created_in_a_monica_4_file(): void
    {
        $import = $this->started();
        $item = $import->items()->where('kind', 'contact')
            ->get()
            ->firstOrFail(fn (AccountImportItem $candidate): bool => ! empty($candidate->payload['gifts'] ?? []));
        $payload = $item->payload;
        $payload['gifts'][0]['created_at'] = '2011-05-06T09:00:00Z';
        $payload['gifts'][0]['updated_at'] = '2012-07-08T09:00:00Z';
        $item->update(['payload' => $payload]);

        $this->writeEveryItem($import);

        $note = FieldValue::query()->where('field_key', 'note')->where('value_text', 'like', 'Gift: Oven mitt%')->firstOrFail();

        $this->assertSame('2011-05-06', $note->created_at->format('Y-m-d'));
        $this->assertSame('2012-07-08', $note->updated_at->format('Y-m-d'));
        $row = FieldValueRow::query()->findOrFail($note->field_value_row_id);
        $this->assertSame('2011-05-06', $row->created_at->format('Y-m-d'));
        $this->assertSame('2012-07-08', $row->updated_at->format('Y-m-d'));
    }

    #[Test]
    public function it_keeps_when_notes_made_from_a_debt_and_a_task_were_created_in_a_monica_4_file(): void
    {
        $import = $this->started();
        $this->writeEveryItem($import);

        $debt = FieldValue::query()->where('field_key', 'note')->where('value_text', 'like', 'Debt: You owe 20.00 USD%')->sole();
        $this->assertSame('2019-03-23', $debt->created_at->format('Y-m-d'));

        $task = FieldValue::query()->where('field_key', 'note')->where('value_text', 'like', 'Task: Plan the fun run%')->sole();
        $this->assertSame('2019-09-06', $task->created_at->format('Y-m-d'));
        $this->assertSame('2019-09-06', $task->updated_at->format('Y-m-d'));
    }

    #[Test]
    public function it_keeps_when_a_note_made_from_contact_information_or_an_address_was_created_in_a_monica_4_file(): void
    {
        Field::query()->where('account_id', $this->michael->account_id)->where('key', 'email')->update(['key' => 'email_elsewhere']);
        Field::query()->where('account_id', $this->michael->account_id)->where('key', 'address')->update(['key' => 'address_elsewhere']);

        $import = $this->started();
        $item = $import->items()->where('kind', 'contact')
            ->get()
            ->firstOrFail(fn (AccountImportItem $candidate): bool => ! empty($candidate->payload['contact_fields'] ?? []) && ! empty($candidate->payload['addresses'] ?? []));
        $payload = $item->payload;
        $payload['contact_fields'][0]['created_at'] = '2013-04-05T09:00:00Z';
        $payload['contact_fields'][0]['updated_at'] = '2014-06-07T09:00:00Z';
        $payload['addresses'][0]['created_at'] = '2015-08-09T09:00:00Z';
        $payload['addresses'][0]['updated_at'] = null;
        $item->update(['payload' => $payload]);

        $this->writeEveryItem($import);

        $email = FieldValue::query()->where('field_key', 'note')->where('value_text', 'like', '%michael@dundermifflin.test')->sole();
        $this->assertSame('2013-04-05', $email->created_at->format('Y-m-d'));
        $this->assertSame('2014-06-07', $email->updated_at->format('Y-m-d'));
        $this->assertSame('2014-06-07', FieldValueRow::query()->findOrFail($email->field_value_row_id)->updated_at->format('Y-m-d'));

        $address = FieldValue::query()->where('field_key', 'note')->where('value_text', 'like', '126 Kellum Court%')->sole();
        $this->assertSame('2015-08-09', $address->created_at->format('Y-m-d'));
        $this->assertSame('2015-08-09', $address->updated_at->format('Y-m-d'));
    }

    #[Test]
    public function it_dates_a_day_rating_by_the_day_rated_even_when_written_later(): void
    {
        $import = $this->started();
        $item = $import->items()->where('kind', 'journal_entry')->get()
            ->firstOrFail(fn (AccountImportItem $entry): bool => $entry->payload['type'] === 'day');
        $item->update(['payload' => [
            ...$item->payload,
            'date' => '2021-05-02T12:00:00Z',
            'created_at' => '2021-05-04T12:00:00Z',
        ]]);

        $this->writeEveryItem($import);

        $row = FieldValueRow::query()->findOrFail($item->refresh()->record_id);
        $note = $row->values()->where('field_key', 'note')->sole();
        $this->assertSame('2021-05-02', $row->created_at->toDateString());
        $this->assertSame('2021-05-02', $note->created_at->toDateString());
    }

    #[Test]
    public function it_dates_a_note_with_no_date_in_the_file_at_the_import(): void
    {
        $import = $this->started();
        $item = $import->items()->where('kind', 'contact')
            ->get()
            ->firstOrFail(fn (AccountImportItem $candidate): bool => ! empty($candidate->payload['notes'] ?? []));
        $payload = $item->payload;
        $payload['notes'][0]['created_at'] = null;
        $payload['notes'][0]['updated_at'] = null;
        $payload['notes'][0]['body'] = 'Undated in the file.';
        $item->update(['payload' => $payload]);

        $this->writeEveryItem($import);

        $note = FieldValue::query()->where('field_key', 'note')->where('value_text', 'Undated in the file.')->sole();
        $this->assertTrue($note->created_at->isToday());
        $this->assertTrue($note->updated_at->isToday());
    }

    #[Test]
    public function it_keeps_who_called_and_how_it_felt(): void
    {
        new CreateDefaultLifeEventTypes(user: $this->michael)->handle();
        $import = $this->started();
        $this->writeEveryItem($import);

        $call = LifeEvent::query()->whereHas('lifeEventType', fn ($query) => $query->where('key', 'call'))->sole();

        $this->assertSame("Beet harvest is early this year.\nEmotions: happy", $call->narrative);
        $this->assertSame(['direction' => 'Incoming'], $this->choicesOf($call));
    }

    #[Test]
    public function it_keeps_when_each_message_was_written_and_what_it_was_written_on(): void
    {
        new CreateDefaultLifeEventTypes(user: $this->michael)->handle();
        $import = $this->started();
        $this->writeEveryItem($import);

        $narrative = (string) LifeEvent::query()->whereHas('lifeEventType', fn ($query) => $query->where('key', 'message'))->value('narrative');

        $this->assertStringContainsString('Channel: Phone', $narrative);
        $this->assertStringContainsString(': Identity theft is not a joke. (10:00)', $narrative);
        $this->assertStringContainsString('Michael Scott: Bears, beets, Battlestar Galactica. (10:01)', $narrative);
    }

    #[Test]
    public function it_omits_direction_and_emotions_when_a_call_has_none(): void
    {
        new CreateDefaultLifeEventTypes(user: $this->michael)->handle();
        $import = $this->started();
        $item = $import->items()->where('kind', 'call')->firstOrFail();
        $payload = $item->payload;
        unset($payload['contact_called']);
        $payload['emotions'] = [];
        $item->update(['payload' => $payload]);

        $this->writeEveryItem($import);

        $call = LifeEvent::query()->whereHas('lifeEventType', fn ($query) => $query->where('key', 'call'))->sole();

        $this->assertSame('Beet harvest is early this year.', $call->narrative);
        $this->assertSame([], $this->choicesOf($call));
    }

    #[Test]
    public function it_writes_a_call_the_user_made_as_outgoing(): void
    {
        new CreateDefaultLifeEventTypes(user: $this->michael)->handle();
        $import = $this->started();
        $item = $import->items()->where('kind', 'call')->firstOrFail();
        $item->update(['payload' => [...$item->payload, 'contact_called' => false]]);

        $this->writeEveryItem($import);

        $call = LifeEvent::query()->whereHas('lifeEventType', fn ($query) => $query->where('key', 'call'))->sole();

        $this->assertStringNotContainsString('Direction:', (string) $call->narrative);
        $this->assertSame(['direction' => 'Outgoing'], $this->choicesOf($call));
    }

    #[Test]
    public function it_reads_the_direction_of_a_call_by_what_the_choice_is_called_today(): void
    {
        new CreateDefaultLifeEventTypes(user: $this->michael)->handle();
        $this->directionChoice('incoming')->update(['label' => 'Outgoing']);
        $this->directionChoice('outgoing')->update(['label' => 'Incoming']);
        $import = $this->started();

        $this->writeEveryItem($import);

        $call = LifeEvent::query()->whereHas('lifeEventType', fn ($query) => $query->where('key', 'call'))->sole();

        $this->assertSame(['direction' => 'Incoming'], $this->choicesOf($call));
    }

    #[Test]
    public function it_writes_the_direction_of_a_call_in_its_text_when_the_choice_is_gone(): void
    {
        new CreateDefaultLifeEventTypes(user: $this->michael)->handle();
        $this->directionChoice('incoming')->update(['label' => 'Missed']);
        $import = $this->started();

        $this->writeEveryItem($import);

        $call = LifeEvent::query()->whereHas('lifeEventType', fn ($query) => $query->where('key', 'call'))->sole();

        $this->assertStringContainsString('Direction: Incoming', (string) $call->narrative);
        $this->assertSame([], $this->choicesOf($call));
    }

    #[Test]
    public function it_omits_the_channel_when_a_conversation_has_none_or_an_unknown_uuid(): void
    {
        new CreateDefaultLifeEventTypes(user: $this->michael)->handle();
        $import = $this->started();
        $item = $import->items()->where('kind', 'conversation')->firstOrFail();
        $item->update(['payload' => [...$item->payload, 'channel' => '70000000-0000-4000-8000-999999999999', 'messages' => [[
            'content' => 'Unknown channel here.',
            'written_by_me' => false,
            'written_at' => null,
        ]]]]);
        $without = $item->replicate();
        $without->source_uuid = null;
        $without->payload = [...$without->payload, 'channel' => null, 'messages' => [[
            'content' => 'No channel here.',
            'written_by_me' => false,
            'written_at' => null,
        ]]];
        $without->save();

        $this->writeEveryItem($import);

        $narrativeOf = fn (string $content): string => (string) LifeEvent::query()
            ->where('vault_id', $import->vault_id)
            ->whereHas('lifeEventType', fn ($query) => $query->where('key', 'message'))
            ->get()
            ->firstOrFail(fn (LifeEvent $lifeEvent): bool => str_contains((string) $lifeEvent->narrative, $content))
            ->narrative;

        $this->assertStringNotContainsString('Channel:', $narrativeOf('No channel here.'));
        $this->assertStringNotContainsString('Channel:', $narrativeOf('Unknown channel here.'));
    }

    #[Test]
    public function it_omits_a_same_day_midnight_date_and_prints_a_different_day_without_midnight_time(): void
    {
        new CreateDefaultLifeEventTypes(user: $this->michael)->handle();
        $import = $this->started();
        $item = $import->items()->where('kind', 'conversation')->firstOrFail();
        $messages = $item->payload['messages'];
        $messages[0]['written_at'] = '2019-06-01T00:00:00Z';
        $messages[1]['written_at'] = '2019-06-02T00:00:00Z';
        $item->update(['payload' => [...$item->payload, 'messages' => $messages]]);

        $this->writeEveryItem($import);

        $narrative = (string) LifeEvent::query()->whereHas('lifeEventType', fn ($query) => $query->where('key', 'message'))->value('narrative');

        $this->assertStringContainsString('Identity theft is not a joke.', $narrative);
        $this->assertStringNotContainsString('Identity theft is not a joke. (2019-06-01', $narrative);
        $this->assertStringContainsString('Bears, beets, Battlestar Galactica. (2019-06-02)', $narrative);
        $this->assertStringNotContainsString('Bears, beets, Battlestar Galactica. (2019-06-02 00:00)', $narrative);
    }

    #[Test]
    public function it_ignores_non_array_entries_in_a_conversation(): void
    {
        new CreateDefaultLifeEventTypes(user: $this->michael)->handle();
        $import = $this->started();
        $item = $import->items()->where('kind', 'conversation')->firstOrFail();
        $item->update(['payload' => [...$item->payload, 'messages' => [
            'not-an-array',
            null,
            [
                'content' => 'Identity theft is not a joke, Jim.',
                'written_by_me' => false,
                'written_at' => null,
            ],
        ]]]);

        $this->writeEveryItem($import);

        $lifeEvent = LifeEvent::query()->whereHas('lifeEventType', fn ($query) => $query->where('key', 'message'))->firstOrFail();

        $this->assertSame(AccountImportOutcomeEnum::Imported, $item->refresh()->outcome);
        $this->assertStringContainsString('Identity theft is not a joke, Jim.', (string) $lifeEvent->narrative);
    }

    #[Test]
    public function it_cuts_a_narrative_too_long_for_the_column_between_characters(): void
    {
        new CreateDefaultLifeEventTypes(user: $this->michael)->handle();
        $import = $this->started();
        $item = $import->items()->where('kind', 'conversation')->firstOrFail();
        $item->update(['payload' => [...$item->payload, 'messages' => [[
            'content' => str_repeat('é', 70000),
            'written_by_me' => false,
            'written_at' => null,
        ]]]]);

        $this->writeEveryItem($import);

        $lifeEvent = LifeEvent::query()->whereHas('lifeEventType', fn ($query) => $query->where('key', 'message'))->firstOrFail();
        $narrative = (string) $lifeEvent->narrative;

        $this->assertSame(AccountImportOutcomeEnum::Imported, $item->refresh()->outcome);
        $this->assertSame(AccountImportReasonEnum::PartlyWritten->value, $item->reason);
        $this->assertLessThanOrEqual(65535, strlen($narrative));
        $this->assertGreaterThanOrEqual(65533, strlen($narrative));
        $this->assertTrue(mb_check_encoding($narrative, 'UTF-8'));
        $this->assertStringEndsWith('é', $narrative);
    }

    #[Test]
    public function it_cuts_the_narrative_of_an_activity_too_long_for_the_column(): void
    {
        new CreateDefaultLifeEventTypes(user: $this->michael)->handle();
        $import = $this->started();
        $item = $import->items()->where('kind', 'activity')->firstOrFail();
        $item->update(['payload' => [...$item->payload, 'description' => str_repeat('ü', 40000)]]);

        $this->writeEveryItem($import);

        $narrative = (string) LifeEvent::query()->where('title', 'Booze cruise')->value('narrative');

        $this->assertSame(AccountImportOutcomeEnum::Imported, $item->refresh()->outcome);
        $this->assertSame(AccountImportReasonEnum::PartlyWritten->value, $item->reason);
        $this->assertLessThanOrEqual(65535, strlen($narrative));
        $this->assertTrue(mb_check_encoding($narrative, 'UTF-8'));
        $this->assertStringStartsWith(str_repeat('ü', 10), $narrative);
    }

    #[Test]
    public function it_cuts_the_narrative_of_a_life_event_too_long_for_the_column(): void
    {
        new CreateDefaultLifeEventTypes(user: $this->michael)->handle();
        $import = $this->started();
        $item = $import->items()->where('kind', 'life_event')->firstOrFail();
        $item->update(['payload' => [...$item->payload, 'note' => str_repeat('é', 40000)]]);

        $this->writeEveryItem($import);

        $lifeEvent = $item->refresh()->record;

        $this->assertInstanceOf(LifeEvent::class, $lifeEvent);
        $this->assertSame(AccountImportReasonEnum::PartlyWritten->value, $item->reason);
        $this->assertLessThanOrEqual(65535, strlen((string) $lifeEvent->narrative));
        $this->assertTrue(mb_check_encoding((string) $lifeEvent->narrative, 'UTF-8'));
    }

    #[Test]
    public function it_cuts_the_narrative_of_a_journal_entry_too_long_for_the_column(): void
    {
        new CreateDefaultLifeEventTypes(user: $this->michael)->handle();
        $import = $this->started();
        $item = $import->items()->where('kind', 'journal_entry')->get()->firstOrFail(fn (AccountImportItem $candidate): bool => ($candidate->payload['type'] ?? null) === 'entry');
        $item->update(['payload' => [...$item->payload, 'post' => str_repeat('ü', 40000)]]);

        $this->writeEveryItem($import);

        $lifeEvent = $item->refresh()->record;

        $this->assertInstanceOf(LifeEvent::class, $lifeEvent);
        $this->assertSame(AccountImportReasonEnum::PartlyWritten->value, $item->reason);
        $this->assertLessThanOrEqual(65535, strlen((string) $lifeEvent->narrative));
        $this->assertTrue(mb_check_encoding((string) $lifeEvent->narrative, 'UTF-8'));
    }

    #[Test]
    public function it_keeps_the_type_and_category_of_an_activity(): void
    {
        new CreateDefaultLifeEventTypes(user: $this->michael)->handle();
        $import = $this->started();
        $this->writeEveryItem($import);

        $narrative = (string) LifeEvent::query()->where('title', 'Booze cruise')->value('narrative');

        $this->assertStringContainsString('On Lake Wallenpaupack.', $narrative);
        $this->assertStringContainsString('Type: just hung out', $narrative);
        $this->assertStringContainsString('Category: Simple activities', $narrative);
    }

    #[Test]
    public function it_omits_the_category_when_an_activity_type_has_none(): void
    {
        new CreateDefaultLifeEventTypes(user: $this->michael)->handle();
        $import = $this->started();
        $references = $import->source_references;

        foreach ($references['activity_types'] as &$type) {
            $type['category'] = null;
        }

        unset($type);
        $import->update(['source_references' => $references]);

        $this->writeEveryItem($import);

        $narrative = (string) LifeEvent::query()->where('title', 'Booze cruise')->value('narrative');

        $this->assertStringContainsString('Type: just hung out', $narrative);
        $this->assertStringNotContainsString('Category:', $narrative);
    }

    #[Test]
    public function it_writes_an_activity_whose_type_is_not_a_uuid(): void
    {
        new CreateDefaultLifeEventTypes(user: $this->michael)->handle();
        $import = $this->started();
        $item = $import->items()->where('kind', 'activity')->firstOrFail();
        $item->update(['payload' => [...$item->payload, 'type' => ['not', 'a', 'uuid']]]);

        $this->writeEveryItem($import);

        $narrative = (string) LifeEvent::query()->where('title', 'Booze cruise')->value('narrative');

        $this->assertSame(AccountImportOutcomeEnum::Imported, $item->refresh()->outcome);
        $this->assertStringContainsString('On Lake Wallenpaupack.', $narrative);
        $this->assertStringNotContainsString('Type:', $narrative);
    }

    #[Test]
    public function it_keeps_the_date_of_a_gift_and_omits_a_malformed_one(): void
    {
        $import = $this->started();
        $item = $import->items()->where('kind', 'contact')
            ->get()
            ->firstOrFail(fn (AccountImportItem $candidate): bool => ! empty($candidate->payload['gifts'] ?? []));
        $payload = $item->payload;
        $payload['gifts'][0]['date'] = '2019-11-30T00:00:00Z';
        $payload['gifts'][] = ['comment' => 'Teapot', 'amount' => 20, 'status' => 'offered', 'date' => 'not-a-date'];
        $item->update(['payload' => $payload]);

        $this->writeEveryItem($import);

        $gift = (string) FieldValue::query()->where('field_key', 'note')->where('value_text', 'like', 'Gift: Oven mitt%')->value('value_text');
        $malformed = (string) FieldValue::query()->where('field_key', 'note')->where('value_text', 'like', 'Gift: Teapot%')->value('value_text');

        $this->assertStringContainsString('Date: 2019-11-30', $gift);
        $this->assertStringNotContainsString('Date:', $malformed);
    }

    #[Test]
    public function it_keeps_the_day_a_completed_task_was_done_and_omits_it_otherwise(): void
    {
        $import = $this->started();
        $item = $import->items()->where('kind', 'contact')
            ->get()
            ->firstOrFail(fn (AccountImportItem $candidate): bool => ! empty($candidate->payload['tasks'] ?? []));
        $payload = $item->payload;
        $payload['tasks'][] = ['title' => 'Order paper', 'completed' => false, 'completed_at' => '2019-09-07T00:00:00Z'];
        $payload['tasks'][] = ['title' => 'Shred memo', 'completed' => true, 'completed_at' => 'not-a-date'];
        $item->update(['payload' => $payload]);

        $this->writeEveryItem($import);

        $done = (string) FieldValue::query()->where('field_key', 'note')->where('value_text', 'like', 'Task: Plan the fun run%')->value('value_text');
        $incomplete = (string) FieldValue::query()->where('field_key', 'note')->where('value_text', 'like', 'Task: Order paper%')->value('value_text');
        $malformed = (string) FieldValue::query()->where('field_key', 'note')->where('value_text', 'like', 'Task: Shred memo%')->value('value_text');

        $this->assertStringContainsString('Completed: 2019-09-06', $done);
        $this->assertStringNotContainsString('Completed:', $incomplete);
        $this->assertStringNotContainsString('Completed:', $malformed);
    }

    #[Test]
    public function it_dates_a_completed_task_on_the_day_it_was_for_its_user(): void
    {
        $this->michael->update(['timezone' => 'Europe/Paris']);
        $import = $this->started();
        $item = $import->items()->where('kind', 'contact')
            ->get()
            ->firstOrFail(fn (AccountImportItem $candidate): bool => ! empty($candidate->payload['tasks'] ?? []));
        $payload = $item->payload;
        $payload['tasks'][0]['completed_at'] = '2019-09-06T23:30:00Z';
        $item->update(['payload' => $payload]);

        $this->writeEveryItem($import);

        $note = (string) FieldValue::query()->where('field_key', 'note')->where('value_text', 'like', 'Task: Plan the fun run%')->value('value_text');

        $this->assertStringContainsString('Completed: 2019-09-07', $note);
    }

    #[Test]
    public function it_keeps_when_a_contact_was_created_in_a_monica_4_file(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-21 12:00:00', 'UTC'));

        $import = $this->started();
        $item = $this->itemOfDwight($import);
        $payload = $item->payload;
        $payload['created_at'] = '2010-02-03T09:00:00Z';
        $payload['updated_at'] = '2011-04-05T09:00:00Z';
        $payload['properties']['description'] = 'Beet farmer.';
        $payload['contact_fields'][0]['created_at'] = '2012-06-07T09:00:00Z';
        $payload['contact_fields'][0]['updated_at'] = '2013-08-09T09:00:00Z';
        $payload['contact_fields'][1]['created_at'] = '2014-10-11T09:00:00Z';
        $payload['contact_fields'][1]['updated_at'] = null;
        $payload['contact_fields'][] = [
            'type' => '70000000-0000-4000-8000-000000000002',
            'data' => 'tel:+1 570 555 0100',
            'created_at' => '2015-01-02T09:00:00Z',
            'updated_at' => '2015-03-04T09:00:00Z',
        ];
        $payload['addresses'] = [
            [
                'name' => 'Farm',
                'street' => '1725 Slough Avenue',
                'city' => 'Scranton',
                'province' => 'PA',
                'postal_code' => '18505',
                'country' => 'US',
                'created_at' => '2016-05-06T09:00:00Z',
                'updated_at' => '2016-07-08T09:00:00Z',
            ],
        ];
        $item->update(['payload' => $payload]);

        $this->writeEveryItem($import);

        $dwight = $this->contactCalled($import, 'Dwight');
        $this->assertSame('2010-02-03', $dwight->created_at->format('Y-m-d'));
        $this->assertSame('2026-12-21', $dwight->updated_at->format('Y-m-d'));

        $email = FieldValue::query()->where('valuable_type', $dwight->getMorphClass())->where('valuable_id', $dwight->id)->where('field_key', 'email')->sole();
        $this->assertSame('2012-06-07', $email->created_at->format('Y-m-d'));
        $this->assertSame('2013-08-09', $email->updated_at->format('Y-m-d'));
        $this->assertSame('2013-08-09', FieldValueRow::query()->findOrFail($email->field_value_row_id)->updated_at->format('Y-m-d'));

        $phone = FieldValue::query()->where('valuable_type', $dwight->getMorphClass())->where('valuable_id', $dwight->id)->where('field_key', 'phone')->sole();
        $this->assertSame('2015-01-02', $phone->created_at->format('Y-m-d'));
        $this->assertSame('2015-03-04', $phone->updated_at->format('Y-m-d'));

        $address = FieldValue::query()->where('valuable_type', $dwight->getMorphClass())->where('valuable_id', $dwight->id)->where('field_key', 'address')->sole();
        $this->assertSame('2016-05-06', $address->created_at->format('Y-m-d'));
        $this->assertSame('2016-07-08', $address->updated_at->format('Y-m-d'));

        $website = FieldValue::query()->where('valuable_type', $dwight->getMorphClass())->where('valuable_id', $dwight->id)->where('field_key', 'website')->sole();
        $this->assertSame('2014-10-11', $website->created_at->format('Y-m-d'));
        $this->assertSame('2014-10-11', $website->updated_at->format('Y-m-d'));

        $birthday = FieldValue::query()->where('valuable_type', $dwight->getMorphClass())->where('valuable_id', $dwight->id)->where('field_key', 'birthday')->sole();
        $this->assertSame('2010-02-03', $birthday->created_at->format('Y-m-d'));
        $this->assertSame('2011-04-05', $birthday->updated_at->format('Y-m-d'));

        $gender = FieldValue::query()->where('valuable_type', $dwight->getMorphClass())->where('valuable_id', $dwight->id)->where('field_key', 'gender')->sole();
        $this->assertSame('2010-02-03', $gender->created_at->format('Y-m-d'));
        $this->assertSame('2011-04-05', $gender->updated_at->format('Y-m-d'));

        $description = FieldValue::query()->where('valuable_type', $dwight->getMorphClass())->where('valuable_id', $dwight->id)->where('field_key', 'note')->where('value_text', 'like', '%Beet farmer.%')->sole();
        $this->assertSame('2010-02-03', $description->created_at->format('Y-m-d'));
        $this->assertSame('2011-04-05', $description->updated_at->format('Y-m-d'));
    }

    #[Test]
    public function it_dates_a_real_description_field_from_the_contact_timestamps(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-21 12:00:00', 'UTC'));

        $import = $this->started();
        $birthdayField = Field::query()
            ->where('account_id', $this->michael->account_id)
            ->where('key', 'birthday')
            ->firstOrFail();
        $birthdayField->sectionVersion->update(['status' => VersionStatusEnum::Draft]);
        Field::factory()->create([
            'account_id' => $this->michael->account_id,
            'section_version_id' => $birthdayField->section_version_id,
            'key' => 'description',
            'label' => 'Description',
            'type' => FieldTypeEnum::Textarea,
        ]);
        $birthdayField->sectionVersion->update(['status' => VersionStatusEnum::Published]);

        $item = $this->itemOfDwight($import);
        $payload = $item->payload;
        $payload['created_at'] = '2010-02-03T09:00:00Z';
        $payload['updated_at'] = '2011-04-05T09:00:00Z';
        $payload['properties']['description'] = 'Beet farmer.';
        $item->update(['payload' => $payload]);

        $this->writeEveryItem($import);

        $dwight = $this->contactCalled($import, 'Dwight');
        $description = FieldValue::query()
            ->where('valuable_type', $dwight->getMorphClass())
            ->where('valuable_id', $dwight->id)
            ->where('field_key', 'description')
            ->sole();
        $this->assertSame('2010-02-03', $description->created_at->format('Y-m-d'));
        $this->assertSame('2011-04-05', $description->updated_at->format('Y-m-d'));
    }

    #[Test]
    public function it_applies_updated_at_even_when_created_at_is_missing(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-21 12:00:00', 'UTC'));

        $import = $this->started();
        $item = $this->itemOfDwight($import);
        $payload = $item->payload;
        $payload['created_at'] = null;
        $payload['updated_at'] = '2018-09-10T09:00:00Z';
        $payload['properties']['description'] = 'Beet farmer.';
        $payload['contact_fields'][0]['created_at'] = null;
        $payload['contact_fields'][0]['updated_at'] = '2019-10-11T09:00:00Z';
        $item->update(['payload' => $payload]);

        $this->writeEveryItem($import);

        $dwight = $this->contactCalled($import, 'Dwight');
        $email = FieldValue::query()->where('valuable_type', $dwight->getMorphClass())->where('valuable_id', $dwight->id)->where('field_key', 'email')->sole();
        $this->assertSame('2026-12-21', $email->created_at->format('Y-m-d'));
        $this->assertSame('2019-10-11', $email->updated_at->format('Y-m-d'));
        $this->assertSame('2019-10-11', FieldValueRow::query()->findOrFail($email->field_value_row_id)->updated_at->format('Y-m-d'));

        $description = FieldValue::query()->where('valuable_type', $dwight->getMorphClass())->where('valuable_id', $dwight->id)->where('field_key', 'note')->where('value_text', 'like', '%Beet farmer.%')->sole();
        $this->assertSame('2026-12-21', $description->created_at->format('Y-m-d'));
        $this->assertSame('2018-09-10', $description->updated_at->format('Y-m-d'));
    }

    #[Test]
    public function it_keeps_a_value_whose_date_the_database_refuses(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-21 12:00:00', 'UTC'));

        $import = $this->started();
        $item = $this->itemOfDwight($import);
        $payload = $item->payload;
        $payload['created_at'] = '2010-02-03T09:00:00Z';
        $payload['updated_at'] = '2019-03-31T02:30:00Z';
        $payload['properties']['description'] = 'Beet farmer.';
        $payload['contact_fields'][0]['created_at'] = '2019-03-31T02:30:00Z';
        $payload['contact_fields'][0]['updated_at'] = '2020-01-02T09:00:00Z';
        $item->update(['payload' => $payload]);

        DB::connection()->beforeExecuting(function (string $query, array $bindings, Connection $connection): void {
            if (in_array('2019-03-31 02:30:00', $bindings, true)) {
                throw new QueryException((string) $connection->getName(), $query, $bindings, new PDOException('Incorrect datetime value'));
            }
        });

        $this->writeEveryItem($import);

        $dwight = $this->contactCalled($import, 'Dwight');
        $values = FieldValue::query()->where('valuable_type', $dwight->getMorphClass())->where('valuable_id', $dwight->id)->get();
        $this->assertNull($item->refresh()->reason);

        $email = $values->where('field_key', 'email')->sole();
        $this->assertSame('2026-12-21', $email->created_at->format('Y-m-d'));

        $birthday = $values->where('field_key', 'birthday')->sole();
        $this->assertSame('2010-02-03', $birthday->created_at->format('Y-m-d'));
        $this->assertSame('2010-02-03', $birthday->updated_at->format('Y-m-d'));

        $gender = $values->where('field_key', 'gender')->sole();
        $this->assertSame('2010-02-03', $gender->created_at->format('Y-m-d'));

        $description = $values->where('value_text', 'Description: Beet farmer.')->sole();
        $this->assertSame('2010-02-03', $description->created_at->format('Y-m-d'));
        $this->assertSame('2010-02-03', FieldValueRow::query()->findOrFail($description->field_value_row_id)->created_at->format('Y-m-d'));
    }

    #[Test]
    public function it_shows_imported_contacts_to_a_device_that_already_synced_the_vault(): void
    {
        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $changes = new CollectionChanges($scranton, fn (Contact $contact): array => [$contact->first_name]);
        $token = $changes->token();

        $this->travel(2)->minutes();
        $this->imported(vault: $scranton);

        $after = $changes->since($token);
        $this->assertContains('Dwight', [...$after['added'], ...$after['modified']]);
    }

    #[Test]
    public function it_dates_a_contact_with_no_date_in_the_file_at_the_import(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-21 12:00:00', 'UTC'));

        $import = $this->started();
        $item = $this->itemOfDwight($import);
        $payload = $item->payload;
        $payload['created_at'] = null;
        $payload['updated_at'] = null;
        $payload['properties']['description'] = 'Beet farmer.';
        $payload['contact_fields'][0]['created_at'] = null;
        $payload['contact_fields'][0]['updated_at'] = 'not a date';
        $item->update(['payload' => $payload]);

        $this->writeEveryItem($import);

        $dwight = $this->contactCalled($import, 'Dwight');
        $this->assertSame('2026-12-21', $dwight->created_at->format('Y-m-d'));
        $this->assertSame('2026-12-21', $dwight->updated_at->format('Y-m-d'));

        $email = FieldValue::query()->where('valuable_type', $dwight->getMorphClass())->where('valuable_id', $dwight->id)->where('field_key', 'email')->sole();
        $this->assertSame('2026-12-21', $email->created_at->format('Y-m-d'));
        $this->assertSame('2026-12-21', $email->updated_at->format('Y-m-d'));

        $description = FieldValue::query()->where('valuable_type', $dwight->getMorphClass())->where('valuable_id', $dwight->id)->where('field_key', 'note')->where('value_text', 'like', '%Beet farmer.%')->sole();
        $this->assertSame('2026-12-21', $description->created_at->format('Y-m-d'));
    }

    #[Test]
    public function it_dates_what_it_writes_onto_me_from_the_file_without_backdating_me(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-21 12:00:00', 'UTC'));

        $import = $this->started();
        $me = $this->me($import);
        $createdAt = $me->created_at;

        $item = $import->items()->where('kind', 'contact')->where('source_uuid', '10000000-0000-4000-8000-000000000001')->sole();
        $payload = $item->payload;
        $payload['created_at'] = '2010-02-03T09:00:00Z';
        $payload['updated_at'] = '2011-04-05T09:00:00Z';
        $payload['contact_fields'][0]['created_at'] = '2012-06-07T09:00:00Z';
        $payload['contact_fields'][0]['updated_at'] = '2013-08-09T09:00:00Z';
        $payload['addresses'][0]['created_at'] = '2014-10-11T09:00:00Z';
        $payload['addresses'][0]['updated_at'] = null;
        $item->update(['payload' => $payload]);

        $this->writeEveryItem($import);

        $me->refresh();
        $this->assertTrue($createdAt->equalTo($me->created_at));
        $this->assertSame('2026-12-21', $me->created_at->format('Y-m-d'));

        $email = FieldValue::query()->where('valuable_type', $me->getMorphClass())->where('valuable_id', $me->id)->where('field_key', 'email')->sole();
        $this->assertSame('2012-06-07', $email->created_at->format('Y-m-d'));
        $this->assertSame('2013-08-09', $email->updated_at->format('Y-m-d'));

        $address = FieldValue::query()->where('valuable_type', $me->getMorphClass())->where('valuable_id', $me->id)->where('field_key', 'address')->sole();
        $this->assertSame('2014-10-11', $address->created_at->format('Y-m-d'));
        $this->assertSame('2014-10-11', $address->updated_at->format('Y-m-d'));
    }

    #[Test]
    public function it_keeps_a_life_event_as_vague_as_the_file_has_it(): void
    {
        $import = $this->started();
        $item = $import->items()->where('kind', 'life_event')->firstOrFail();
        $item->update(['payload' => [...$item->payload, 'date_precision' => 'year']]);

        $this->writeEveryItem($import);

        $lifeEvent = $item->refresh()->record;

        $this->assertInstanceOf(LifeEvent::class, $lifeEvent);
        $this->assertSame(DatePrecisionEnum::Year, $lifeEvent->date_precision);
    }

    #[Test]
    public function it_leaves_out_a_monica_4_item_whose_date_is_not_a_calendar_date(): void
    {
        Exceptions::fake();

        $import = $this->started();
        $dates = [
            'life_event' => 'happened_at',
            'call' => 'called_at',
            'conversation' => 'happened_at',
            'activity' => 'happened_at',
            'journal_entry' => 'date',
        ];

        foreach ($dates as $kind => $key) {
            $item = $import->items()->where('kind', $kind)->firstOrFail();
            $item->update(['payload' => [...$item->payload, $key => '0000-00-00 00:00:00']]);
        }

        $this->writeEveryItem($import);

        foreach ($dates as $kind => $key) {
            $item = $import->items()->where('kind', $kind)->firstOrFail();

            $this->assertSame(AccountImportOutcomeEnum::LeftOut, $item->outcome, $kind);
            $this->assertSame(AccountImportReasonEnum::DateNotValid->value, $item->reason, $kind);
        }

        Exceptions::assertNothingReported();
    }

    #[Test]
    public function it_writes_a_monica_4_contact_without_a_birthdate_that_is_not_a_calendar_date(): void
    {
        $import = $this->started();
        $dwight = $this->itemOfDwight($import);
        $dwight->update(['payload' => [...$dwight->payload, 'properties' => [
            ...$dwight->payload['properties'],
            'birthdate' => ['is_age_based' => false, 'is_year_unknown' => false, 'date' => '0000-00-00 00:00:00'],
        ]]]);

        $this->writeEveryItem($import);

        $contact = $this->contactCalled($import, 'Dwight');

        $this->assertSame(AccountImportOutcomeEnum::Imported, $dwight->refresh()->outcome);
        $this->assertDatabaseMissing('field_values', ['valuable_id' => $contact->id, 'field_key' => 'birthday']);
        $this->assertStringNotContainsString('-0001', implode("\n", $this->notesOf($contact)));
    }

    #[Test]
    public function it_leaves_the_files_out_when_this_instance_keeps_none(): void
    {
        Feature::define('file-upload', false);

        $import = $this->imported();

        $this->assertSame(2, $import->items()->where('kind', 'file')->where('reason', AccountImportReasonEnum::FilesNotOffered->value)->count());
    }

    #[Test]
    public function it_copies_each_version_of_a_template_in_use_and_puts_every_record_on_the_copy_of_its_version(): void
    {
        Queue::fake();

        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $dwight = new CreateContact(user: $this->michael, vault: $scranton, firstName: 'Dwight', lastName: 'Schrute')->execute();
        $first = $dwight->structureVersion;
        $this->setTheBirthday($dwight, '1970-01-20');

        $draft = new CreateStructureVersionDraft(user: $this->michael, structureVersion: $first)->execute();
        $notes = $draft->assembly()->whereHas('sectionVersion.section', fn ($query) => $query->where('slug', 'notes'))->firstOrFail();
        new RemoveSectionFromStructureVersion(user: $this->michael, row: $notes)->execute();
        $second = new PublishStructureVersion(user: $this->michael, structureVersion: $draft, changeNote: 'The notes moved to the annex.')->execute();

        $jim = new CreateContact(user: $this->michael, vault: $scranton, structureVersion: $second, firstName: 'Jim', lastName: 'Halpert')->execute();
        $this->setTheBirthday($jim, '1978-10-01');

        $pam = $this->accountHolder('Pam', 'Beesly');
        $import = $this->readMonicaImport($pam, $this->exported($scranton));
        new StartAccountImport(user: $pam, import: $import, vaultName: 'Scranton')->execute();
        $this->writeEveryItem($import);

        $copy = Template::query()->where('account_id', $pam->account_id)->where('is_system', false)->sole();
        $versions = StructureVersion::query()->where('structure_id', $copy->structure?->id)->orderBy('version_number')->get();
        $pamsDwight = Contact::query()->where('vault_id', $import->refresh()->vault_id)->where('first_name', 'Dwight')->firstOrFail();
        $pamsJim = Contact::query()->where('vault_id', $import->vault_id)->where('first_name', 'Jim')->firstOrFail();

        $this->assertSame([1, 2], $versions->pluck('version_number')->all());
        $this->assertSame([VersionStatusEnum::Published, VersionStatusEnum::Published], $versions->pluck('status')->all());
        $this->assertSame($versions[0]->id, $versions[1]->previous_version_id);
        $this->assertSame($versions[1]->id, $copy->structure?->published_version_id);
        $this->assertSame($first->assembly()->count(), $versions[0]->assembly()->count());
        $this->assertSame($second->assembly()->count(), $versions[1]->assembly()->count());
        $this->assertSame($versions[0]->id, $pamsDwight->structure_version_id);
        $this->assertSame($versions[1]->id, $pamsJim->structure_version_id);
        $this->assertSame('1970-01-20', $this->birthdayOf($pamsDwight));
        $this->assertSame('1978-10-01', $this->birthdayOf($pamsJim));

        foreach ([$pamsDwight, $pamsJim] as $contact) {
            Queue::assertNotPushed(DetectDuplicateContacts::class, fn (DetectDuplicateContacts $job): bool => $job->uniqueId() === $contact->getMorphClass().':'.$contact->id);
        }
    }

    private function accountHolder(string $firstName, string $lastName): User
    {
        $user = User::factory()->create(['first_name' => $firstName, 'last_name' => $lastName]);

        new CreateDefaultValueLists(user: $user)->execute();
        new SeedLifeEventCategories(user: $user)->handle();
        new CreateDefaultTemplate(user: $user)->handle();
        new CreateDefaultTemplate(user: $user, supplied: DefaultTemplateEnum::BasicAnimal)->handle();
        new SeedRelationshipTypes(user: $user)->handle();

        return $user;
    }

    private function setTheBirthday(Contact $contact, string $date): void
    {
        $birthday = Field::query()
            ->whereIn('section_version_id', $contact->structureVersion->assembly()->select('section_version_id'))
            ->where('key', 'birthday')
            ->firstOrFail();

        new SetFieldValue(user: $this->michael, valuable: $contact, field: $birthday, value: $date)->execute();
    }

    #[Test]
    public function it_writes_a_vcard_file_as_new_contacts_with_their_cards_and_without_their_identifiers(): void
    {
        $import = $this->importedCards('vcard-many.vcf');
        $pam = Contact::query()->where('vault_id', $import->vault_id)->where('first_name', 'Pam')->sole();
        $dwight = Contact::query()->where('vault_id', $import->vault_id)->where('first_name', 'Dwight')->sole();

        $this->assertSame(AccountImportStatusEnum::Completed, $import->status);
        $this->assertSame(6, Contact::query()->where('vault_id', $import->vault_id)->where('is_me', false)->count());
        $this->assertNotSame('pam-beesly-0002', $pam->uuid);
        $this->assertSame('pam-beesly-0002', $pam->vcard_uid);
        $this->assertStringNotContainsString('pam-beesly-0002', (string) $pam->vcard);
        $this->assertStringContainsString('Pam Beesly', (string) $pam->vcard);
        $this->assertNull($pam->dav_uri);
        $this->assertInstanceOf(File::class, $pam->avatar);
        $this->assertNull($dwight->avatar);
        $this->assertSame(1, $this->writtenKept($import, $dwight));
    }

    #[Test]
    public function it_writes_a_sensitive_value_of_a_card(): void
    {
        $import = AccountImport::factory()->create(['user_id' => $this->michael->id]);
        $vault = Vault::factory()->create(['account_id' => $this->michael->account_id]);
        Structure::asTheDefaultOf($this->michael, $vault, [['type' => FieldTypeEnum::Phone, 'label' => 'Phone', 'is_sensitive' => true]]);
        Storage::disk('local')->put($import->path, (string) file_get_contents(base_path('tests/Fixtures/Imports/vcard-one.vcf')));
        new ReadVCardFile(import: $import)->execute();
        $import->refresh()->update(['status' => AccountImportStatusEnum::Read]);

        new StartAccountImport(user: $this->michael, import: $import, vault: $vault)->execute();

        $jim = Contact::query()->where('vault_id', $vault->id)->sole();

        $this->assertDatabaseHas('field_values', ['valuable_id' => $jim->id, 'value_string' => '+1 570 555 0101']);
    }

    private function importedCards(string $fixture): AccountImport
    {
        $import = AccountImport::factory()->create(['user_id' => $this->michael->id]);
        Storage::disk('local')->put($import->path, (string) file_get_contents(base_path("tests/Fixtures/Imports/{$fixture}")));

        new ReadVCardFile(import: $import)->execute();
        $import->refresh()->update(['status' => AccountImportStatusEnum::Read]);

        new StartAccountImport(user: $this->michael, import: $import, vaultName: 'Dunder Mifflin')->execute();

        return $import->refresh();
    }

    private function writtenKept(AccountImport $import, Contact $contact): int
    {
        return (int) ($import->items()->where('record_id', $contact->id)->sole()->payload['written']['values_kept_on_cards'] ?? 0);
    }

    private function addAnEmail(Contact $contact, string $email): void
    {
        $field = Field::query()
            ->whereIn('section_version_id', $contact->structureVersion->assembly()->select('section_version_id'))
            ->where('key', 'email')
            ->firstOrFail();

        $row = new CreateFieldValueRow(user: $this->michael, valuable: $contact, field: $field->parent)->execute();

        new SetFieldValue(user: $this->michael, valuable: $contact, field: $field, row: $row, value: $email)->execute();
    }

    private function birthdayOf(Contact $contact): ?string
    {
        return FieldValue::query()
            ->where('valuable_type', $contact->getMorphClass())
            ->where('valuable_id', $contact->id)
            ->where('field_key', 'birthday')
            ->firstOrFail()
            ->value_date?->format('Y-m-d');
    }

    private function exported(Vault $vault): string
    {
        $export = AccountExport::factory()->create(['user_id' => $this->michael->id, 'vault_ids' => [$vault->id]]);

        new WriteAccountExport(export: $export, path: $export->path)->execute();

        return (string) Storage::disk('local')->get($export->path);
    }

    private function readMonicaImport(User $user, string $text): AccountImport
    {
        $import = AccountImport::factory()->create(['user_id' => $user->id]);
        Storage::disk('local')->put($import->path, $text);

        new ReadMonicaFile(import: $import)->execute();
        $import->refresh()->update(['status' => AccountImportStatusEnum::Read]);

        return $import;
    }

    /** An import whose contacts have no calls, conversations or activities, so none has a Last in touch. */
    private function startedWithNoInteractions(): AccountImport
    {
        $import = $this->started();

        $import->items()->whereIn('kind', ['call', 'conversation', 'activity'])->delete();

        return $import;
    }

    private function writeEveryItem(AccountImport $import): void
    {
        $import->refresh();

        while (($item = $import->items()->whereNull('outcome')->first()) !== null) {
            new WriteAccountImportItem(user: $import->user, import: $import, item: $item)->execute();
        }
    }

    private function imported(?Vault $vault = null): AccountImport
    {
        $import = AccountImport::factory()->create(['user_id' => $this->michael->id]);
        Storage::disk('local')->put($import->path, (string) file_get_contents(base_path('tests/Fixtures/Imports/monica-4-small.json')));

        new ReadMonicaFourFile(import: $import)->execute();
        $import->refresh()->update(['status' => AccountImportStatusEnum::Read]);

        new StartAccountImport(
            user: $this->michael,
            import: $import,
            vault: $vault,
            vaultName: $vault instanceof Vault ? null : 'Dunder Mifflin',
            meSourceUuid: '10000000-0000-4000-8000-000000000001',
        )->execute();

        return $import->refresh();
    }

    /** @param array<string, mixed>|null $file the contents to read instead of the small fixture */
    private function started(?array $file = null): AccountImport
    {
        Queue::fake();

        $import = AccountImport::factory()->create(['user_id' => $this->michael->id]);
        Storage::disk('local')->put($import->path, $file === null
            ? (string) file_get_contents(base_path('tests/Fixtures/Imports/monica-4-small.json'))
            : json_encode($file, JSON_THROW_ON_ERROR));

        new ReadMonicaFourFile(import: $import)->execute();
        $import->refresh()->update(['status' => AccountImportStatusEnum::Read]);

        new StartAccountImport(
            user: $this->michael,
            import: $import,
            vaultName: 'Dunder Mifflin',
            meSourceUuid: $import->items()->where('kind', 'contact')->where('source_uuid', '10000000-0000-4000-8000-000000000001')->exists()
                ? '10000000-0000-4000-8000-000000000001'
                : null,
        )->execute();

        return $import->refresh();
    }

    private function directionChoice(string $key): ValueListItem
    {
        $call = LifeEventType::query()->where('account_id', $this->michael->account_id)->where('key', 'call')->sole();
        $direction = $call->structure->publishedVersion->sectionVersions->flatMap->fields->firstWhere('key', 'direction');

        return ValueListItem::query()->where('value_list_id', $direction->value_list_id)->where('key', $key)->sole();
    }

    /** @return array<string, string> */
    private function choicesOf(LifeEvent $lifeEvent): array
    {
        return $lifeEvent->fieldValues()
            ->with('valueListItem')
            ->get()
            ->mapWithKeys(fn (FieldValue $value): array => [$value->field_key => (string) $value->valueListItem?->label])
            ->all();
    }

    private function stayInTouchItemOf(AccountImport $import, ?string $triggerDate = null): AccountImportItem
    {
        $item = $import->items()->where('kind', 'reminder')->get()->firstOrFail(fn (AccountImportItem $item): bool => isset($item->payload['stay_in_touch_days']));

        if ($triggerDate !== null) {
            $item->update(['payload' => [...$item->payload, 'stay_in_touch_trigger_date' => $triggerDate]]);
        }

        return $item;
    }

    private function writtenContactOfDwight(AccountImport $import): Contact
    {
        $item = $import->items()->where('kind', 'contact')->get()->firstOrFail(fn (AccountImportItem $item): bool => ($item->payload['properties']['first_name'] ?? null) === 'Dwight');

        new WriteAccountImportItem(user: $this->michael, import: $import, item: $item)->execute();

        return $this->contactCalled($import, 'Dwight');
    }

    private function rhythmOfDwight(AccountImport $import): ContactRhythm
    {
        return ContactRhythm::query()->where('contact_id', $this->contactCalled($import, 'Dwight')->id)->sole();
    }

    /** @return Collection<int, int> */
    private function keptInTouchIds(Vault $vault): Collection
    {
        return KeepInTouchList::view(new KeepInTouchList(user: $this->michael)->schedules($vault), KeepInTouchViewEnum::All)
            ->map(fn (KeepInTouchSchedule $schedule): int => $schedule->rhythm()->contact_id)
            ->values();
    }

    private function itemOfDwight(AccountImport $import): AccountImportItem
    {
        return $import->items()->where('kind', 'contact')->get()->firstOrFail(fn (AccountImportItem $item): bool => ($item->payload['properties']['first_name'] ?? null) === 'Dwight');
    }

    private function me(AccountImport $import): Contact
    {
        return Contact::query()->where('vault_id', $import->vault_id)->where('is_me', true)->firstOrFail();
    }

    private function contactCalled(AccountImport $import, string $firstName): Contact
    {
        return Contact::query()->where('vault_id', $import->vault_id)->where('first_name', $firstName)->firstOrFail();
    }

    /** @return list<string> */
    private function notesOf(Contact $contact): array
    {
        return FieldValue::query()
            ->where('valuable_type', $contact->getMorphClass())
            ->where('valuable_id', $contact->id)
            ->where('field_key', 'note')
            ->pluck('value_text')
            ->all();
    }
}
