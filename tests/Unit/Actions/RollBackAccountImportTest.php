<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\AddGroupFile;
use App\Actions\AddSectionToStructureVersion;
use App\Actions\AttachFile;
use App\Actions\CreateContact;
use App\Actions\CreateDefaultValueLists;
use App\Actions\CreateEntity;
use App\Actions\CreateFile;
use App\Actions\CreateLifeEvent;
use App\Actions\CreateRecordSnapshot;
use App\Actions\CreateRelationship;
use App\Actions\CreateStructureVersionDraft;
use App\Actions\CreateVault;
use App\Actions\GenerateReminderOccurrences;
use App\Actions\MergeContacts;
use App\Actions\PublishStructureVersion;
use App\Actions\ReadMonicaFile;
use App\Actions\ReadMonicaFourFile;
use App\Actions\ReadVCardFile;
use App\Actions\RollBackAccountImport;
use App\Actions\SetFieldValue;
use App\Actions\SetVaultDefaultTemplate;
use App\Actions\StartAccountImport;
use App\Actions\WriteAccountExport;
use App\Actions\WriteAccountImportItem;
use App\Enums\AccountImportOutcomeEnum;
use App\Enums\AccountImportReasonEnum;
use App\Enums\AccountImportStatusEnum;
use App\Enums\DefaultTemplateEnum;
use App\Enums\FieldTypeEnum;
use App\Enums\RelationTargetEnum;
use App\Enums\TrashItemKindEnum;
use App\Enums\ValueListEnum;
use App\Helpers\VaultTrash;
use App\Jobs\CreateDefaultLifeEventTypes;
use App\Jobs\CreateDefaultTemplate;
use App\Jobs\DetectDuplicateContacts;
use App\Jobs\SeedLifeEventCategories;
use App\Jobs\SeedRelationshipTypes;
use App\Models\Account;
use App\Models\AccountExport;
use App\Models\AccountImport;
use App\Models\AccountImportItem;
use App\Models\Contact;
use App\Models\Entity;
use App\Models\EntityType;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\FieldValueRow;
use App\Models\File;
use App\Models\Group;
use App\Models\GroupFile;
use App\Models\GroupMember;
use App\Models\IntegrationCall;
use App\Models\LifeEvent;
use App\Models\LifeEventParticipant;
use App\Models\LifeEventType;
use App\Models\Log;
use App\Models\Notification as ReminderNotification;
use App\Models\Relationship;
use App\Models\RelationshipType;
use App\Models\Reminder;
use App\Models\ReminderOccurrence;
use App\Models\Section;
use App\Models\SectionVersion;
use App\Models\ShareLink;
use App\Models\Structure;
use App\Models\StructureVersion;
use App\Models\Task;
use App\Models\Template;
use App\Models\User;
use App\Models\ValueList;
use App\Models\ValueListItem;
use App\Models\Vault;
use App\Notifications\AccountImportEnded;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RollBackAccountImportTest extends TestCase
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
    public function it_removes_everything_an_import_wrote_into_a_vault_it_created_and_gives_back_every_count(): void
    {
        $countsBefore = $this->countsOf($this->michael);
        $structuresBefore = Structure::query()->where('account_id', $this->michael->account_id)->count();
        $import = $this->imported(vault: null);
        $vaultId = $import->vault_id;
        $logged = Log::query()->where('account_id', $this->michael->account_id)->count();
        $paths = File::query()->where('account_id', $this->michael->account_id)->pluck('path');
        Storage::disk('local')->put("{$import->directory()}/files/photo", 'Dwight');
        Queue::fake();

        new RollBackAccountImport(import: $import)->execute();

        $this->assertNull(Vault::withTrashed()->find($vaultId));
        $this->assertSame(0, File::withTrashed()->where('account_id', $this->michael->account_id)->count());
        $this->assertSame(0, Account::query()->findOrFail($this->michael->account_id)->storage_used_in_bytes);
        $this->assertFalse(RelationshipType::query()->where('account_id', $this->michael->account_id)->where('name', 'Godparent')->exists());
        $this->assertSame(AccountImportStatusEnum::RolledBack, $import->refresh()->status);
        Notification::assertSentTo($this->michael, AccountImportEnded::class, fn (AccountImportEnded $notification): bool => $notification->rolledBack);
        $this->assertSame($countsBefore, $this->countsOf($this->michael));
        $this->assertFalse(RelationshipType::withTrashed()->where('account_id', $this->michael->account_id)->where('name', 'Godparent')->exists());
        $this->assertSame(0, LifeEventType::withTrashed()->whereIn('id', $this->createdBy($import, LifeEventType::class))->count());
        $this->assertSame($structuresBefore, Structure::query()->where('account_id', $this->michael->account_id)->count());
        $this->assertSame($logged, Log::query()->where('account_id', $this->michael->account_id)->count());
        $this->assertNotEmpty($paths);
        $paths->each(fn (string $path) => Storage::disk('local')->assertMissing($path));
        Storage::disk('local')->assertMissing($import->directory());
        Queue::assertNotPushed(DetectDuplicateContacts::class);
    }

    #[Test]
    public function it_removes_the_contacts_of_a_vcard_import_with_their_photos_and_gives_the_storage_back(): void
    {
        $import = AccountImport::factory()->create(['user_id' => $this->michael->id]);
        Storage::disk('local')->put($import->path, (string) file_get_contents(base_path('tests/Fixtures/Imports/vcard-many.vcf')));
        new ReadVCardFile(import: $import)->execute();
        $import->refresh()->update(['status' => AccountImportStatusEnum::Read]);
        new StartAccountImport(user: $this->michael, import: $import, vaultName: 'Dunder Mifflin')->execute();
        $import->refresh();
        $vaultId = $import->vault_id;
        $paths = File::query()->where('account_id', $this->michael->account_id)->pluck('path');
        Queue::fake();

        new RollBackAccountImport(import: $import)->execute();

        $this->assertNotEmpty($paths);
        $paths->each(fn (string $path) => Storage::disk('local')->assertMissing($path));
        $this->assertSame(0, Contact::withTrashed()->where('vault_id', $vaultId)->count());
        $this->assertSame(0, Account::query()->findOrFail($this->michael->account_id)->storage_used_in_bytes);
        $this->assertSame(AccountImportStatusEnum::RolledBack, $import->refresh()->status);
    }

    #[Test]
    public function it_removes_the_categories_the_import_added_and_keeps_the_ones_that_were_there(): void
    {
        $categories = ValueList::query()
            ->where('account_id', $this->michael->account_id)
            ->where('key', ValueListEnum::ContactCategories->value)
            ->sole();
        $improv = ValueListItem::factory()->create(['account_id' => $this->michael->account_id, 'value_list_id' => $categories->id, 'label' => 'Improv']);
        $import = $this->imported(vault: null);
        $boss = ValueListItem::query()->where('value_list_id', $categories->id)->where('label', 'boss')->sole();

        new RollBackAccountImport(import: $import)->execute();

        $this->assertNull(ValueListItem::withTrashed()->find($boss->id));
        $this->assertModelExists($improv);
        $this->assertSame(0, $improv->refresh()->usage_count);
    }

    #[Test]
    public function it_leaves_a_vault_that_was_there_as_it_was_and_looks_for_duplicates_in_it(): void
    {
        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $me = Contact::query()->where('vault_id', $scranton->id)->where('is_me', true)->firstOrFail();
        $valuesOfMe = FieldValue::query()->where('valuable_id', $me->id)->where('valuable_type', $me->getMorphClass())->count();
        $countsBefore = $this->countsOf($this->michael);

        $import = $this->imported(vault: $scranton);
        $imported = Contact::query()->whereKey($this->createdBy($import, Contact::class))->firstOrFail();
        new CreateRecordSnapshot(user: $this->michael, record: $imported)->execute();
        Queue::fake();

        new RollBackAccountImport(import: $import)->execute();

        $this->assertSame([$me->id], Contact::withTrashed()->where('vault_id', $scranton->id)->pluck('id')->all());
        $this->assertSame($valuesOfMe, FieldValue::query()->where('valuable_id', $me->id)->where('valuable_type', $me->getMorphClass())->count());
        $this->assertSame(0, Relationship::withTrashed()->where('vault_id', $scranton->id)->count());
        $this->assertSame(0, LifeEvent::withTrashed()->where('vault_id', $scranton->id)->count());
        $this->assertSame(0, Entity::withTrashed()->where('vault_id', $scranton->id)->count());
        $this->assertSame(0, File::withTrashed()->where('vault_id', $scranton->id)->count());
        $this->assertSame(0, Account::query()->findOrFail($this->michael->account_id)->storage_used_in_bytes);
        $this->assertSame(1, $scranton->refresh()->contact_count);
        $this->assertSame($countsBefore, $this->countsOf($this->michael));
        $this->assertDatabaseMissing('record_snapshots', ['snapshotable_type' => $imported->getMorphClass(), 'snapshotable_id' => $imported->id]);
        Queue::assertPushed(DetectDuplicateContacts::class, 1);
        Queue::assertPushedOn('low', DetectDuplicateContacts::class, fn (DetectDuplicateContacts $job): bool => $job->uniqueId() === $scranton->getMorphClass().':'.$scranton->id);
    }

    #[Test]
    public function it_gives_back_the_count_of_a_vault_that_was_there_once_two_imported_contacts_were_merged(): void
    {
        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $import = $this->imported(vault: $scranton);
        [$kept, $absorbed] = Contact::query()->whereKey($this->createdBy($import, Contact::class))->where('is_partial', false)->take(2)->get()->all();
        new MergeContacts(user: $this->michael, kept: $kept, absorbed: $absorbed)->execute();
        Queue::fake();

        new RollBackAccountImport(import: $import)->execute();

        $this->assertSame(1, $scranton->refresh()->contact_count);
    }

    #[Test]
    public function it_removes_every_vault_and_every_template_copy_an_import_of_several_vaults_made(): void
    {
        config(['monica.self_hosted' => true]);

        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $stamford = new CreateVault(user: $this->michael, name: 'Stamford')->execute();
        new CreateContact(user: $this->michael, vault: $scranton, firstName: 'Jim', lastName: 'Halpert')->execute();
        new CreateContact(user: $this->michael, vault: $stamford, firstName: 'Andy', lastName: 'Bernard')->execute();
        new CreateEntity(
            user: $this->michael,
            vault: $scranton,
            entityType: EntityType::query()->where('account_id', $this->michael->account_id)->where('slug', 'animals')->firstOrFail(),
            name: "Mose's goat",
        )->execute();

        $pam = $this->accountHolder('Pam', 'Beesly');
        $before = $this->whatTheAccountHolds($pam);

        $import = AccountImport::factory()->create(['user_id' => $pam->id]);
        Storage::disk('local')->put($import->path, $this->exported([$scranton, $stamford]));
        new ReadMonicaFile(import: $import)->execute();
        $import->refresh()->update(['status' => AccountImportStatusEnum::Read]);
        new StartAccountImport(user: $pam, import: $import)->execute();

        $import->refresh();

        $this->assertCount(2, $import->created_vault_ids);
        $this->assertSame(2, Template::query()->where('account_id', $pam->account_id)->where('is_system', false)->count());

        new RollBackAccountImport(import: $import)->execute();

        $this->assertSame(0, Vault::withTrashed()->whereIn('id', $import->created_vault_ids)->count());
        $this->assertSame($before, $this->whatTheAccountHolds($pam));
        $this->assertSame(AccountImportStatusEnum::RolledBack, $import->refresh()->status);
    }

    #[Test]
    public function it_erases_the_label_the_integration_activity_kept_of_a_record_it_removes(): void
    {
        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $import = $this->imported(vault: $scranton);
        $imported = Contact::query()->whereKey($this->createdBy($import, Contact::class))->firstOrFail();
        $call = IntegrationCall::factory()->create([
            'account_id' => $this->michael->account_id,
            'user_id' => $this->michael->id,
            'subject_type' => $imported->getMorphClass(),
            'subject_id' => $imported->id,
            'subject_label' => 'Jan Levinson',
        ]);
        Queue::fake();

        new RollBackAccountImport(import: $import)->execute();

        $this->assertDatabaseHas('integration_calls', ['id' => $call->id, 'subject_label' => null]);
    }

    #[Test]
    public function it_removes_the_note_a_reminder_description_left_on_me(): void
    {
        Queue::fake();
        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $me = Contact::query()->where('vault_id', $scranton->id)->where('is_me', true)->firstOrFail();
        $notesBefore = FieldValue::query()->where('valuable_id', $me->id)->where('valuable_type', $me->getMorphClass())->where('field_key', 'note')->count();
        $import = $this->imported(vault: $scranton, description: 'Call him, he likes that');
        $item = $import->items()->where('kind', 'reminder')->get()->firstOrFail(fn ($item): bool => ($item->payload['reminder']['title'] ?? null) === 'Wish happy birthday to Michael');

        while (($todo = $import->items()->whereNull('outcome')->first()) !== null) {
            new WriteAccountImportItem(user: $this->michael, import: $import, item: $todo)->execute();
        }

        $me->refresh();
        $note = FieldValue::query()->where('valuable_id', $me->id)->where('valuable_type', $me->getMorphClass())->where('value_text', 'like', 'Reminder: Wish happy birthday to Michael. Call him%')->sole();
        $this->assertContains($note->field_value_row_id, $item->refresh()->payload['rows']);

        new RollBackAccountImport(import: $import)->execute();

        $this->assertSame($notesBefore, FieldValue::query()->where('valuable_id', $me->id)->where('valuable_type', $me->getMorphClass())->where('field_key', 'note')->count());
        $this->assertDatabaseMissing('field_value_rows', ['id' => $note->field_value_row_id]);
    }

    #[Test]
    public function it_never_removes_a_row_named_by_the_payload_of_an_item_that_was_left_out(): void
    {
        Queue::fake();
        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $existing = new CreateContact(user: $this->michael, vault: $scranton, firstName: 'Karen', lastName: 'Filippelli')->execute();
        $field = Field::query()->where('account_id', $this->michael->account_id)->where('key', 'note')->firstOrFail();
        $row = new FieldValueRow;
        $row->account_id = $this->michael->account_id;
        $row->valuable_type = $existing->getMorphClass();
        $row->valuable_id = $existing->id;
        $row->field_id = $field->id;
        $row->position = 0;
        $row->save();

        $import = $this->imported(vault: $scranton);
        $item = $import->items()->where('kind', 'reminder')->firstOrFail();
        $item->update([
            'outcome' => AccountImportOutcomeEnum::LeftOut->value,
            'reason' => AccountImportReasonEnum::DateNotValid->value,
            'payload' => [...$item->payload, 'rows' => [$row->id]],
        ]);

        new RollBackAccountImport(import: $import)->execute();

        $this->assertModelExists($row);
    }

    #[Test]
    public function it_chunks_the_field_value_row_lookups_when_rolling_back(): void
    {
        Queue::fake();
        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $existing = new CreateContact(user: $this->michael, vault: $scranton, firstName: 'Jim', lastName: 'Halpert')->execute();
        $field = Field::query()->where('account_id', $this->michael->account_id)->where('key', 'note')->firstOrFail();
        $rowIds = [];

        for ($i = 0; $i < 600; $i++) {
            $row = new FieldValueRow;
            $row->account_id = $this->michael->account_id;
            $row->valuable_type = $existing->getMorphClass();
            $row->valuable_id = $existing->id;
            $row->field_id = $field->id;
            $row->position = $i;
            $row->save();
            $rowIds[] = $row->id;
        }

        $import = $this->imported(vault: $scranton);
        $item = $import->items()->where('kind', 'reminder')->firstOrFail();
        $item->update([
            'outcome' => AccountImportOutcomeEnum::Imported->value,
            'payload' => [...$item->payload, 'rows' => $rowIds],
        ]);

        $maxBindings = 0;

        DB::listen(function (QueryExecuted $query) use (&$maxBindings): void {
            if (str_contains($query->sql, 'field_value_rows') && str_starts_with(strtolower($query->sql), 'select')) {
                $maxBindings = max($maxBindings, count($query->bindings));
            }
        });

        new RollBackAccountImport(import: $import)->execute();

        $this->assertLessThanOrEqual(501, $maxBindings);
        $this->assertSame(0, FieldValueRow::query()->whereIn('id', $rowIds)->count());
    }

    #[Test]
    public function it_never_removes_a_row_of_another_account_named_by_an_imported_item(): void
    {
        Queue::fake();
        $pam = $this->accountHolder('Pam', 'Beesly');
        $stamford = new CreateVault(user: $pam, name: 'Stamford')->execute();
        $stranger = new CreateContact(user: $pam, vault: $stamford, firstName: 'Karen', lastName: 'Filippelli')->execute();
        $field = Field::query()->where('account_id', $pam->account_id)->where('key', 'note')->firstOrFail();
        $row = new FieldValueRow;
        $row->account_id = $pam->account_id;
        $row->valuable_type = $stranger->getMorphClass();
        $row->valuable_id = $stranger->id;
        $row->field_id = $field->id;
        $row->position = 0;
        $row->save();

        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $import = $this->imported(vault: $scranton);
        $item = $import->items()->where('kind', 'reminder')->firstOrFail();
        $item->update([
            'outcome' => AccountImportOutcomeEnum::Imported->value,
            'payload' => [...$item->payload, 'rows' => [$row->id]],
        ]);

        new RollBackAccountImport(import: $import)->execute();

        $this->assertModelExists($row);
    }

    #[Test]
    public function it_keeps_a_row_whose_id_is_the_id_of_a_value_a_reminder_description_wrote(): void
    {
        Queue::fake();
        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $import = $this->imported(vault: $scranton, description: 'Call him, he likes that');

        while (($todo = $import->items()->whereNull('outcome')->first()) !== null) {
            new WriteAccountImportItem(user: $this->michael, import: $import, item: $todo)->execute();
        }

        $note = FieldValue::query()->where('value_text', 'like', 'Reminder: Wish happy birthday to Michael. Call him%')->sole();
        $field = Field::query()->where('account_id', $this->michael->account_id)->where('key', 'note')->firstOrFail();
        $unrelated = new FieldValueRow;
        $unrelated->id = $note->id;
        $unrelated->account_id = $this->michael->account_id;
        $unrelated->valuable_type = Contact::query()->where('vault_id', $scranton->id)->where('is_me', true)->sole()->getMorphClass();
        $unrelated->valuable_id = Contact::query()->where('vault_id', $scranton->id)->where('is_me', true)->sole()->id;
        $unrelated->field_id = $field->id;
        $unrelated->position = 0;
        $unrelated->save();

        new RollBackAccountImport(import: $import)->execute();

        $this->assertModelExists($unrelated);
    }

    #[Test]
    public function it_removes_the_groups_an_import_wrote_into_a_vault_that_was_there(): void
    {
        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $jim = new CreateContact(user: $this->michael, vault: $scranton, firstName: 'Jim', lastName: 'Halpert')->execute();
        $branch = Group::factory()->create(['vault_id' => $scranton->id, 'name' => 'Scranton branch']);
        GroupMember::factory()->create(['group_id' => $branch->id, 'contact_id' => $jim->id]);
        Reminder::factory()->manual($branch, now()->addDays(10)->format('Y-m-d'))->create(['name' => 'Branch anniversary']);

        $pam = $this->accountHolder('Pam', 'Beesly');
        $stamford = new CreateVault(user: $pam, name: 'Stamford')->execute();
        $import = AccountImport::factory()->create(['user_id' => $pam->id]);
        Storage::disk('local')->put($import->path, $this->exported([$scranton]));
        new ReadMonicaFile(import: $import)->execute();
        $import->refresh()->update(['status' => AccountImportStatusEnum::Read]);
        new StartAccountImport(user: $pam, import: $import, vault: $stamford)->execute();

        $this->assertSame(1, Group::query()->where('vault_id', $stamford->id)->count());
        $this->assertSame(1, Reminder::query()->where('vault_id', $stamford->id)->count());
        new GenerateReminderOccurrences(reminder: Reminder::query()->where('vault_id', $stamford->id)->firstOrFail())->execute();
        $this->assertGreaterThan(0, ReminderOccurrence::query()->where('vault_id', $stamford->id)->count());

        new RollBackAccountImport(import: $import->refresh())->execute();

        $this->assertSame(0, Group::withTrashed()->where('vault_id', $stamford->id)->count());
        $this->assertSame(0, Reminder::withTrashed()->where('vault_id', $stamford->id)->count());
        $this->assertSame(0, ReminderOccurrence::query()->where('vault_id', $stamford->id)->count());
    }

    #[Test]
    public function it_removes_the_tasks_an_import_wrote_and_keeps_the_others(): void
    {
        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        Task::factory()->count(2)->create(['vault_id' => $scranton->id]);

        $pam = $this->accountHolder('Pam', 'Beesly');
        $stamford = new CreateVault(user: $pam, name: 'Stamford')->execute();
        $paint = Task::factory()->create(['vault_id' => $stamford->id]);
        $import = AccountImport::factory()->create(['user_id' => $pam->id]);
        Storage::disk('local')->put($import->path, $this->exported([$scranton]));
        new ReadMonicaFile(import: $import)->execute();
        $import->refresh()->update(['status' => AccountImportStatusEnum::Read]);
        new StartAccountImport(user: $pam, import: $import, vault: $stamford)->execute();
        $this->assertSame(3, Task::query()->where('vault_id', $stamford->id)->count());

        new RollBackAccountImport(import: $import->refresh())->execute();

        $this->assertSame([$paint->id], Task::query()->where('vault_id', $stamford->id)->pluck('id')->all());
    }

    #[Test]
    public function it_keeps_a_vault_it_created_that_holds_a_task_made_by_hand(): void
    {
        $import = $this->imported(vault: null);
        $task = Task::factory()->create(['vault_id' => $import->vault_id]);

        new RollBackAccountImport(import: $import)->execute();

        $this->assertModelExists($task);
    }

    #[Test]
    public function it_gives_back_the_storage_of_files_added_by_hand_to_what_it_removes(): void
    {
        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $import = $this->imported(vault: $scranton);
        $imported = Contact::query()->whereKey($this->createdBy($import, Contact::class))->firstOrFail();
        $group = Group::factory()->create(['vault_id' => $scranton->id]);
        AccountImportItem::factory()->create(['account_import_id' => $import->id, 'record_type' => $group->getMorphClass(), 'record_id' => $group->id]);
        $badge = Field::factory()->create(['account_id' => $this->michael->account_id, 'type' => FieldTypeEnum::File]);

        $schedule = new AddGroupFile(user: $this->michael, vault: $scranton, group: $group, upload: UploadedFile::fake()->create('schedule.pdf', 20))->execute()->file;
        $scan = new CreateFile(user: $this->michael, upload: UploadedFile::fake()->create('badge.pdf', 20), vault: $scranton)->execute();
        FieldValue::factory()->create(['vault_id' => $scranton->id, 'valuable_id' => $imported->id, 'field_id' => $badge->id, 'value_string' => null, 'value_file_id' => $scan->id]);
        new AttachFile(user: $this->michael, file: $scan)->execute();
        GroupFile::factory()->create(['account_id' => $this->michael->account_id, 'group_id' => $group->id, 'file_id' => $scan->id]);
        new AttachFile(user: $this->michael, file: $scan)->execute();
        $logo = new CreateFile(user: $this->michael, upload: UploadedFile::fake()->create('logo.pdf', 20), vault: $scranton)->execute();
        GroupFile::factory()->create(['account_id' => $this->michael->account_id, 'group_id' => $group->id, 'file_id' => $logo->id]);
        $logo->update(['reference_count' => 2]);

        new RollBackAccountImport(import: $import->refresh())->execute();

        $this->assertModelMissing($schedule);
        $this->assertModelMissing($scan);
        $schedule->disk()->assertMissing($schedule->path);
        $this->assertSame(1, $logo->refresh()->reference_count);
        $this->assertSame($logo->size_in_bytes, Account::query()->findOrFail($this->michael->account_id)->storage_used_in_bytes);
    }

    #[Test]
    public function it_removes_imported_contacts_whose_values_point_at_another_imported_contact_and_at_an_imported_entity(): void
    {
        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $animals = EntityType::query()->where('account_id', $this->michael->account_id)->where('slug', 'animals')->firstOrFail();

        $draft = new CreateStructureVersionDraft(
            user: $this->michael,
            structureVersion: Template::query()->where('account_id', $this->michael->account_id)->where('slug', DefaultTemplateEnum::BasicContact->value)->firstOrFail()->structure->publishedVersion,
        )->execute();
        $sectionVersion = SectionVersion::factory()->create([
            'account_id' => $this->michael->account_id,
            'section_id' => Section::factory()->create(['account_id' => $this->michael->account_id])->id,
        ]);
        $bestFriend = Field::factory()->relation()->create(['account_id' => $this->michael->account_id, 'section_version_id' => $sectionVersion->id, 'key' => 'best_friend', 'label' => 'Best friend']);
        $pet = Field::factory()->relation()->create([
            'account_id' => $this->michael->account_id,
            'section_version_id' => $sectionVersion->id,
            'key' => 'pet',
            'label' => 'Pet',
            'relation_target' => RelationTargetEnum::Entity,
            'relation_entity_type_id' => $animals->id,
        ]);
        new AddSectionToStructureVersion(user: $this->michael, structureVersion: $draft, sectionVersion: $sectionVersion)->execute();
        new PublishStructureVersion(user: $this->michael, structureVersion: $draft, changeNote: 'Relations added.')->execute();

        $dwight = new CreateContact(user: $this->michael, vault: $scranton, structureVersion: $draft->refresh(), firstName: 'Dwight', lastName: 'Schrute')->execute();
        $jim = new CreateContact(user: $this->michael, vault: $scranton, structureVersion: $draft, firstName: 'Jim', lastName: 'Halpert')->execute();
        $goat = new CreateEntity(user: $this->michael, vault: $scranton, entityType: $animals, name: "Mose's goat")->execute();
        new SetFieldValue(user: $this->michael, valuable: $dwight, field: $bestFriend, relatedContact: $jim)->execute();
        new SetFieldValue(user: $this->michael, valuable: $dwight, field: $pet, relatedEntity: $goat)->execute();

        $pam = $this->accountHolder('Pam', 'Beesly');
        $stamford = new CreateVault(user: $pam, name: 'Stamford')->execute();
        $before = $this->whatTheAccountHolds($pam);
        $valuesBefore = FieldValue::query()->where('account_id', $pam->account_id)->count();

        $import = AccountImport::factory()->create(['user_id' => $pam->id]);
        Storage::disk('local')->put($import->path, $this->exported([$scranton]));
        new ReadMonicaFile(import: $import)->execute();
        $import->refresh()->update(['status' => AccountImportStatusEnum::Read]);
        new StartAccountImport(user: $pam, import: $import, vault: $stamford)->execute();

        $this->assertTrue(FieldValue::query()->where('vault_id', $stamford->id)->whereNotNull('related_contact_id')->exists());
        $this->assertTrue(FieldValue::query()->where('vault_id', $stamford->id)->whereNotNull('related_entity_id')->exists());

        new RollBackAccountImport(import: $import->refresh())->execute();

        $this->assertSame(AccountImportStatusEnum::RolledBack, $import->refresh()->status);
        $this->assertSame($before, $this->whatTheAccountHolds($pam));
        $this->assertSame($valuesBefore, FieldValue::query()->where('account_id', $pam->account_id)->count());
        $this->assertSame(2, Contact::query()->where('vault_id', $scranton->id)->where('is_me', false)->count());
        $this->assertModelExists($goat);
        $this->assertDatabaseHas('field_values', ['valuable_id' => $dwight->id, 'related_contact_id' => $jim->id]);
        $this->assertDatabaseHas('field_values', ['valuable_id' => $dwight->id, 'related_entity_id' => $goat->id]);
    }

    #[Test]
    public function it_removes_a_hand_made_value_pointing_at_an_imported_contact(): void
    {
        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $draft = $this->basicContactWithARelationField($this->michael);
        $jim = new CreateContact(user: $this->michael, vault: $scranton, structureVersion: $draft, firstName: 'Jim', lastName: 'Halpert')->execute();

        $import = $this->imported(vault: $scranton);
        $imported = Contact::query()->whereKey($this->createdBy($import, Contact::class))->firstOrFail();
        $importedPet = Entity::query()->whereKey($this->createdBy($import, Entity::class))->firstOrFail();

        new SetFieldValue(
            user: $this->michael,
            valuable: $jim,
            field: Field::query()->where('account_id', $this->michael->account_id)->where('key', 'best_friend')->firstOrFail(),
            relatedContact: $imported,
        )->execute();
        new SetFieldValue(
            user: $this->michael,
            valuable: $jim,
            field: Field::query()->where('account_id', $this->michael->account_id)->where('key', 'pet')->firstOrFail(),
            relatedEntity: $importedPet,
        )->execute();

        new RollBackAccountImport(import: $import)->execute();

        $this->assertSame(AccountImportStatusEnum::RolledBack, $import->refresh()->status);
        $this->assertModelMissing($imported);
        $this->assertModelMissing($importedPet);
        $this->assertModelExists($jim);
        $this->assertDatabaseMissing('field_values', ['related_contact_id' => $imported->id]);
        $this->assertDatabaseMissing('field_values', ['related_entity_id' => $importedPet->id]);
    }

    #[Test]
    public function it_removes_a_hand_made_reminder_of_an_imported_contact_and_of_an_imported_entity(): void
    {
        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $jim = new CreateContact(user: $this->michael, vault: $scranton, firstName: 'Jim', lastName: 'Halpert')->execute();
        $import = $this->imported(vault: $scranton);
        $imported = Contact::query()->whereKey($this->createdBy($import, Contact::class))->firstOrFail();
        $importedPet = Entity::query()->whereKey($this->createdBy($import, Entity::class))->firstOrFail();
        $date = now()->addDays(10)->format('Y-m-d');
        $ofTheContact = Reminder::factory()->manual($imported, $date)->create(['name' => 'Call back']);
        $ofThePet = Reminder::factory()->manual($imported, $date)->create([
            'name' => 'Visit the vet',
            'remindable_type' => $importedPet->getMorphClass(),
            'remindable_id' => $importedPet->id,
        ]);
        $ofJim = Reminder::factory()->manual($jim, $date)->create(['name' => 'Prank Dwight']);

        new RollBackAccountImport(import: $import)->execute();

        $this->assertModelMissing($imported);
        $this->assertModelMissing($ofTheContact);
        $this->assertModelMissing($ofThePet);
        $this->assertModelExists($ofJim);
    }

    #[Test]
    public function it_removes_the_sharing_links_of_an_imported_contact(): void
    {
        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $jim = new CreateContact(user: $this->michael, vault: $scranton, firstName: 'Jim', lastName: 'Halpert')->execute();
        $import = $this->imported(vault: $scranton);
        $imported = Contact::query()->whereKey($this->createdBy($import, Contact::class))->firstOrFail();
        [$ofTheImported, $ofJim] = array_map(fn (Contact $contact): ShareLink => ShareLink::factory()->create([
            'account_id' => $contact->account_id,
            'vault_id' => $contact->vault_id,
            'shareable_id' => $contact->id,
        ]), [$imported, $jim]);

        new RollBackAccountImport(import: $import)->execute();

        $this->assertModelMissing($ofTheImported);
        $this->assertModelExists($ofJim);
    }

    #[Test]
    public function it_removes_the_notifications_of_the_reminders_of_an_imported_contact(): void
    {
        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $jim = new CreateContact(user: $this->michael, vault: $scranton, firstName: 'Jim', lastName: 'Halpert')->execute();
        $import = $this->imported(vault: $scranton);
        $imported = Contact::query()->whereKey($this->createdBy($import, Contact::class))->firstOrFail();
        [$ofTheImported, $ofJim] = array_map(fn (Contact $contact): ReminderNotification => ReminderNotification::factory()->sent()->create([
            'account_id' => $contact->account_id,
            'user_id' => $this->michael->id,
            'notifiable_id' => ReminderOccurrence::factory()->notified()->create([
                'reminder_id' => Reminder::factory()->manual($contact, '2027-03-15')->create()->id,
            ])->id,
        ]), [$imported, $jim]);

        new RollBackAccountImport(import: $import)->execute();

        $this->assertModelMissing($ofTheImported);
        $this->assertModelExists($ofJim);
    }

    #[Test]
    public function it_keeps_a_vault_it_created_that_somebody_has_added_to_by_hand(): void
    {
        $import = $this->imported(vault: null);
        $vault = Vault::query()->findOrFail($import->vault_id);
        $dwight = new CreateContact(user: $this->michael, vault: $vault, firstName: 'Dwight', lastName: 'Schrute')->execute();

        new RollBackAccountImport(import: $import)->execute();

        $this->assertSame(AccountImportStatusEnum::RolledBack, $import->refresh()->status);
        $this->assertModelExists($vault);
        $this->assertModelExists($dwight);
        $this->assertSame(0, Contact::withTrashed()->whereKey($this->createdBy($import, Contact::class))->count());
        $this->assertSame(0, File::withTrashed()->where('vault_id', $vault->id)->count());
        $this->assertSame(2, $vault->refresh()->contact_count);
    }

    #[Test]
    public function it_keeps_a_template_copy_somebody_has_used_by_hand(): void
    {
        [$pam, $stamford, $import] = $this->importedByPamIntoStamford();
        $copy = $this->templateCopyMadeBy($import);

        $andy = new CreateContact(user: $pam, vault: $stamford, structureVersion: $copy, firstName: 'Andy', lastName: 'Bernard')->execute();

        new RollBackAccountImport(import: $import)->execute();

        $this->assertSame(AccountImportStatusEnum::RolledBack, $import->refresh()->status);
        $this->assertModelExists($andy);
        $this->assertModelExists($copy);
        $this->assertModelExists($copy->structure->owner);
    }

    #[Test]
    public function it_keeps_a_template_copy_somebody_has_made_the_default_of_a_vault(): void
    {
        [$pam, $stamford, $import] = $this->importedByPamIntoStamford();
        $copy = $this->templateCopyMadeBy($import);

        new SetVaultDefaultTemplate(user: $pam, vault: $stamford, structureVersion: $copy)->execute();

        new RollBackAccountImport(import: $import)->execute();

        $this->assertSame(AccountImportStatusEnum::RolledBack, $import->refresh()->status);
        $this->assertModelExists($copy);
        $this->assertDatabaseHas('vault_default_templates', ['vault_id' => $stamford->id, 'structure_version_id' => $copy->id]);
    }

    #[Test]
    public function it_keeps_a_life_event_type_copy_somebody_has_used_by_hand(): void
    {
        [$pam, $stamford, $import] = $this->importedByPamIntoStamford();
        $harvest = LifeEventType::query()->where('account_id', $pam->account_id)->where('name', 'Beet harvest')->firstOrFail();
        $andy = new CreateContact(user: $pam, vault: $stamford, firstName: 'Andy', lastName: 'Bernard')->execute();

        $lifeEvent = new CreateLifeEvent(
            user: $pam,
            vault: $stamford,
            contact: $andy,
            lifeEventType: $harvest,
            happenedOn: CarbonImmutable::parse('2008-09-25'),
            title: 'Beet harvest',
        )->execute();

        new RollBackAccountImport(import: $import)->execute();

        $this->assertSame(AccountImportStatusEnum::RolledBack, $import->refresh()->status);
        $this->assertModelExists($harvest);
        $this->assertModelExists($lifeEvent);
    }

    #[Test]
    public function it_removes_every_life_event_type_copy_and_every_version_an_import_made(): void
    {
        new CreateDefaultLifeEventTypes(user: $this->michael)->handle();
        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $jim = new CreateContact(user: $this->michael, vault: $scranton, firstName: 'Jim', lastName: 'Halpert')->execute();

        $call = LifeEventType::query()->where('account_id', $this->michael->account_id)->where('key', 'call')->firstOrFail();
        $this->fieldAddedTo($call);
        $this->lifeEventOf($jim, $call);

        $harvest = $this->lifeEventTypeAsking($this->michael, 'Beet harvest', ['Variety' => FieldTypeEnum::Text]);
        $this->lifeEventOf($jim, $harvest);
        $this->fieldAddedTo($harvest);
        $this->lifeEventOf($jim, $harvest);

        $pam = $this->accountHolder('Pam', 'Beesly');
        $before = $this->whatTheAccountHolds($pam);

        $import = AccountImport::factory()->create(['user_id' => $pam->id]);
        Storage::disk('local')->put($import->path, $this->exported([$scranton]));
        new ReadMonicaFile(import: $import)->execute();
        $import->refresh()->update(['status' => AccountImportStatusEnum::Read]);
        new StartAccountImport(user: $pam, import: $import, vaultName: 'Scranton')->execute();

        $this->assertSame($before['life_event_types'] + 2, LifeEventType::withTrashed()->where('account_id', $pam->account_id)->count());

        new RollBackAccountImport(import: $import->refresh())->execute();

        $this->assertSame($before, $this->whatTheAccountHolds($pam));
    }

    #[Test]
    public function it_keeps_a_type_the_import_created_that_somebody_has_used_since(): void
    {
        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $dwight = new CreateContact(user: $this->michael, vault: $scranton, firstName: 'Dwight', lastName: 'Schrute')->execute();
        $jim = new CreateContact(user: $this->michael, vault: $scranton, firstName: 'Jim', lastName: 'Halpert')->execute();
        $import = $this->imported(vault: $scranton);
        $godparent = RelationshipType::query()->where('account_id', $this->michael->account_id)->where('name', 'Godparent')->firstOrFail();

        new CreateRelationship(user: $this->michael, vault: $scranton, contact: $dwight, relationshipType: $godparent, otherContact: $jim)->execute();

        new RollBackAccountImport(import: $import)->execute();

        $this->assertModelExists($godparent);
        $this->assertSame(1, Relationship::query()->where('relationship_type_id', $godparent->id)->count());
        $this->assertSame(AccountImportStatusEnum::RolledBack, $import->refresh()->status);
    }

    #[Test]
    public function it_takes_an_imported_contact_out_of_a_hand_made_life_event(): void
    {
        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $jim = new CreateContact(user: $this->michael, vault: $scranton, firstName: 'Jim', lastName: 'Halpert')->execute();
        $import = $this->imported(vault: $scranton);
        $imported = Contact::query()->whereKey($this->createdBy($import, Contact::class))->firstOrFail();
        $lifeEvent = LifeEvent::factory()->create(['vault_id' => $scranton->id, 'participant_count' => 2]);
        LifeEventParticipant::factory()->create(['life_event_id' => $lifeEvent->id, 'participant_id' => $jim->id]);
        LifeEventParticipant::factory()->create(['life_event_id' => $lifeEvent->id, 'participant_id' => $imported->id]);

        new RollBackAccountImport(import: $import)->execute();
        $lifeEvent->refresh()->delete();

        $this->assertModelMissing($imported);
        $this->assertStringContainsString('Jim Halpert', (string) new VaultTrash(vault: $scranton)->find(TrashItemKindEnum::LifeEvent, $lifeEvent->uuid)->context());
        $this->assertSame([$jim->id], $lifeEvent->participants()->pluck('participant_id')->all());
        $this->assertSame(1, $lifeEvent->participant_count);
    }

    #[Test]
    public function it_does_nothing_to_an_import_already_rolled_back(): void
    {
        $import = $this->imported(vault: null);
        new RollBackAccountImport(import: $import)->execute();
        Notification::fake();

        new RollBackAccountImport(import: $import->refresh())->execute();

        Notification::assertNothingSent();
    }

    #[Test]
    public function it_removes_a_reminder_added_by_hand_to_a_task_it_wrote(): void
    {
        $import = AccountImport::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $import->account_id]);
        $task = Task::factory()->create(['vault_id' => $vault->id]);
        AccountImportItem::factory()->create(['account_import_id' => $import->id, 'record_type' => $task->getMorphClass(), 'record_id' => $task->id]);
        $reminder = Reminder::factory()->manual($task, '2027-12-01')->create();

        new RollBackAccountImport(import: $import)->execute();

        $this->assertModelMissing($task);
        $this->assertModelMissing($reminder);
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

    /** @return array<string, int> */
    private function countsOf(User $user): array
    {
        return [
            'record_count' => (int) StructureVersion::query()->where('account_id', $user->account_id)->sum('record_count'),
            'entity_count' => (int) EntityType::withTrashed()->where('account_id', $user->account_id)->sum('entity_count'),
            'life_event_count' => (int) Contact::withTrashed()->where('account_id', $user->account_id)->sum('life_event_count'),
            'contact_count' => (int) Vault::withTrashed()->where('account_id', $user->account_id)->sum('contact_count'),
            'usage_count' => (int) ValueListItem::query()->where('account_id', $user->account_id)->sum('usage_count'),
            'storage_used_in_bytes' => Account::query()->findOrFail($user->account_id)->storage_used_in_bytes,
        ];
    }

    /** @return list<int> */
    private function createdBy(AccountImport $import, string $class): array
    {
        return $import->items()->where('record_type', new $class()->getMorphClass())->pluck('record_id')->map(fn (mixed $id): int => (int) $id)->all();
    }

    /** @return array<string, int> */
    private function whatTheAccountHolds(User $user): array
    {
        return [
            'vaults' => Vault::withTrashed()->where('account_id', $user->account_id)->count(),
            'contacts' => Contact::withTrashed()->where('account_id', $user->account_id)->count(),
            'entities' => Entity::withTrashed()->where('account_id', $user->account_id)->count(),
            'templates' => Template::withTrashed()->where('account_id', $user->account_id)->count(),
            'life_event_types' => LifeEventType::withTrashed()->where('account_id', $user->account_id)->count(),
            'structures' => Structure::query()->where('account_id', $user->account_id)->count(),
            'structure_versions' => StructureVersion::query()->where('account_id', $user->account_id)->count(),
            'sections' => Section::withTrashed()->where('account_id', $user->account_id)->count(),
            'value_lists' => ValueList::withTrashed()->where('account_id', $user->account_id)->count(),
            'entity_types' => EntityType::withTrashed()->where('account_id', $user->account_id)->count(),
        ];
    }

    /** @return array{0: User, 1: Vault, 2: AccountImport} */
    private function importedByPamIntoStamford(): array
    {
        $scranton = new CreateVault(user: $this->michael, name: 'Scranton')->execute();
        $jim = new CreateContact(user: $this->michael, vault: $scranton, firstName: 'Jim', lastName: 'Halpert')->execute();
        $this->lifeEventOf($jim, $this->lifeEventTypeAsking($this->michael, 'Beet harvest', ['Variety' => FieldTypeEnum::Text]));

        $pam = $this->accountHolder('Pam', 'Beesly');
        $stamford = new CreateVault(user: $pam, name: 'Stamford')->execute();
        $import = AccountImport::factory()->create(['user_id' => $pam->id]);
        Storage::disk('local')->put($import->path, $this->exported([$scranton]));
        new ReadMonicaFile(import: $import)->execute();
        $import->refresh()->update(['status' => AccountImportStatusEnum::Read]);
        new StartAccountImport(user: $pam, import: $import, vault: $stamford)->execute();

        return [$pam, $stamford, $import->refresh()];
    }

    private function templateCopyMadeBy(AccountImport $import): StructureVersion
    {
        return StructureVersion::query()
            ->whereKey($this->createdBy($import, StructureVersion::class))
            ->whereHas('structure', fn (Builder $structure) => $structure->where('owner_type', new Template()->getMorphClass()))
            ->firstOrFail();
    }

    private function basicContactWithARelationField(User $user): StructureVersion
    {
        $draft = new CreateStructureVersionDraft(
            user: $user,
            structureVersion: Template::query()->where('account_id', $user->account_id)->where('slug', DefaultTemplateEnum::BasicContact->value)->firstOrFail()->structure->publishedVersion,
        )->execute();

        $sectionVersion = SectionVersion::factory()->create([
            'account_id' => $user->account_id,
            'section_id' => Section::factory()->create(['account_id' => $user->account_id])->id,
        ]);

        Field::factory()->relation()->create(['account_id' => $user->account_id, 'section_version_id' => $sectionVersion->id, 'key' => 'best_friend', 'label' => 'Best friend']);
        Field::factory()->relation()->create([
            'account_id' => $user->account_id,
            'section_version_id' => $sectionVersion->id,
            'key' => 'pet',
            'label' => 'Pet',
            'relation_target' => RelationTargetEnum::Entity,
            'relation_entity_type_id' => EntityType::query()->where('account_id', $user->account_id)->where('slug', 'animals')->firstOrFail()->id,
        ]);

        new AddSectionToStructureVersion(user: $user, structureVersion: $draft, sectionVersion: $sectionVersion)->execute();
        new PublishStructureVersion(user: $user, structureVersion: $draft, changeNote: 'Relation added.')->execute();

        return $draft->refresh();
    }

    private function fieldAddedTo(LifeEventType $lifeEventType): void
    {
        $draft = new CreateStructureVersionDraft(
            user: $this->michael,
            structureVersion: $lifeEventType->refresh()->structure->publishedVersion,
        )->execute();

        $sectionVersion = SectionVersion::factory()->create([
            'account_id' => $this->michael->account_id,
            'section_id' => Section::factory()->create(['account_id' => $this->michael->account_id])->id,
        ]);

        Field::factory()->create(['section_version_id' => $sectionVersion->id]);

        new AddSectionToStructureVersion(user: $this->michael, structureVersion: $draft, sectionVersion: $sectionVersion)->execute();
        new PublishStructureVersion(user: $this->michael, structureVersion: $draft, changeNote: 'A field added.')->execute();
    }

    private function lifeEventOf(Contact $contact, LifeEventType $lifeEventType): void
    {
        new CreateLifeEvent(
            user: $this->michael,
            vault: $contact->vault,
            contact: $contact,
            lifeEventType: $lifeEventType->refresh(),
            happenedOn: CarbonImmutable::parse('2007-05-10'),
            title: 'Beach games',
        )->execute();
    }

    /** @param list<Vault> $vaults */
    private function exported(array $vaults): string
    {
        $export = AccountExport::factory()->create([
            'user_id' => $this->michael->id,
            'vault_ids' => array_map(fn (Vault $vault): int => $vault->id, $vaults),
        ]);

        new WriteAccountExport(export: $export, path: $export->path)->execute();

        return (string) Storage::disk('local')->get($export->path);
    }

    private function imported(?Vault $vault, ?string $description = null): AccountImport
    {
        $import = AccountImport::factory()->create(['user_id' => $this->michael->id]);
        $file = (string) file_get_contents(base_path('tests/Fixtures/Imports/monica-4-small.json'));

        if ($description !== null) {
            $file = str_replace('"title": "Wish happy birthday to Michael",', '"title": "Wish happy birthday to Michael", "description": "'.$description.'",', $file);
        }

        Storage::disk('local')->put($import->path, $file);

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
}
