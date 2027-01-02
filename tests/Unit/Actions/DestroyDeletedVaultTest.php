<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\DestroyDeletedVault;
use App\Actions\DestroyVault;
use App\Jobs\PurgeOrphanedFiles;
use App\Models\Contact;
use App\Models\ContactMerge;
use App\Models\Entity;
use App\Models\FieldValue;
use App\Models\FieldValueRow;
use App\Models\File;
use App\Models\Group;
use App\Models\GroupFile;
use App\Models\GroupMember;
use App\Models\KnowledgeFolder;
use App\Models\KnowledgeNote;
use App\Models\LifeEvent;
use App\Models\Notification;
use App\Models\Possession;
use App\Models\RecordSnapshot;
use App\Models\Relationship;
use App\Models\Reminder;
use App\Models\ReminderOccurrence;
use App\Models\ShareLink;
use App\Models\StructureVersion;
use App\Models\User;
use App\Models\ValueListItem;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class DestroyDeletedVaultTest extends TestCase
{
    use RefreshDatabase;

    private User $michael;

    private Vault $stamford;

    private Vault $scranton;

    protected function setUp(): void
    {
        parent::setUp();

        Queue::fake();
        Storage::fake('local');

        $this->michael = User::factory()->create();
        $this->stamford = Vault::factory()->create(['account_id' => $this->michael->account_id]);
        $this->scranton = Vault::factory()->default()->create(['account_id' => $this->michael->account_id]);
    }

    #[Test]
    public function it_removes_everything_the_vault_held_and_nothing_of_another_vault(): void
    {
        $this->fill($this->stamford);
        $this->fill($this->scranton);
        $before = $this->rowsOf($this->scranton);
        $this->assertSame($before, $this->rowsOf($this->stamford));

        $this->destroyForGood($this->stamford);

        $this->assertModelMissing($this->stamford);
        $this->assertSame([], $this->rowsOf($this->stamford));
        $this->assertSame($before, $this->rowsOf($this->scranton));
        $this->assertSame(1, FieldValueRow::query()->count());
        $this->assertSame(1, Notification::query()->count());
    }

    #[Test]
    public function it_lets_go_of_the_files_so_their_storage_is_given_back(): void
    {
        $avatar = $this->storedFile($this->stamford, 1000);
        $kept = $this->storedFile($this->scranton, 500);
        Contact::factory()->create(['account_id' => $this->michael->account_id, 'vault_id' => $this->stamford->id, 'avatar_file_id' => $avatar->id]);
        $this->michael->account->update(['storage_used_in_bytes' => 1500]);

        $this->destroyForGood($this->stamford);

        $this->assertSame(0, $avatar->refresh()->reference_count);
        $this->assertInstanceOf(CarbonImmutable::class, $avatar->orphaned_at);
        $this->assertSame(1, $kept->refresh()->reference_count);

        $this->travel(31)->days();
        new PurgeOrphanedFiles()->handle();

        Storage::disk('local')->assertMissing($avatar->path);
        Storage::disk('local')->assertExists($kept->path);
        $this->assertSame(500, $this->michael->account->refresh()->storage_used_in_bytes);
    }

    #[Test]
    public function it_keeps_the_day_a_file_was_already_let_go_of(): void
    {
        $file = File::factory()->create(['account_id' => $this->michael->account_id, 'vault_id' => $this->stamford->id, 'orphaned_at' => '2026-03-02 09:00:00']);

        $this->destroyForGood($this->stamford);

        $this->assertSame('2026-03-02 09:00:00', $file->refresh()->orphaned_at?->toDateTimeString());
    }

    #[Test]
    public function it_gives_back_what_the_records_of_the_vault_were_counted_in(): void
    {
        $contacts = StructureVersion::factory()->published()->used(3)->create();
        $lifeEvents = StructureVersion::factory()->published()->used(3)->create();
        $choice = ValueListItem::factory()->create(['usage_count' => 3]);
        $jim = $this->contact($this->stamford, ['structure_version_id' => $contacts->id]);
        $absorbed = $this->contact($this->stamford, ['structure_version_id' => $contacts->id, 'deleted_at' => now()]);
        ContactMerge::factory()->create(['kept_contact_id' => $jim->id, 'merged_contact_id' => $absorbed->id]);
        LifeEvent::factory()->count(2)->create(['vault_id' => $this->stamford->id, 'structure_version_id' => $lifeEvents->id]);
        FieldValue::factory()->choice($choice)->create(['valuable_id' => $jim->id]);
        FieldValue::factory()->choice($choice)->create(['valuable_id' => $jim->id, 'value_list_item_id' => null, 'value_list_item_ids' => [$choice->id]]);

        $this->destroyForGood($this->stamford);

        $this->assertSame(1, $contacts->refresh()->record_count);
        $this->assertSame(1, $lifeEvents->refresh()->record_count);
        $this->assertSame(1, $choice->refresh()->usage_count);
    }

    #[Test]
    public function it_refuses_a_vault_that_is_not_deleted(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new DestroyDeletedVault(vault: $this->stamford)->execute();
    }

    #[Test]
    public function it_leaves_a_vault_alone_when_it_is_no_longer_deleted_by_the_time_it_runs(): void
    {
        $avatar = $this->storedFile($this->stamford, 1000);
        new DestroyVault(user: $this->michael, vault: $this->stamford)->execute();
        $loadedBefore = $this->stamford->refresh();
        Vault::onlyTrashed()->whereKey($this->stamford->id)->update(['deleted_at' => null]);

        try {
            new DestroyDeletedVault(vault: $loadedBefore)->execute();
            $this->fail('The vault was removed.');
        } catch (InvalidArgumentException) {
            $this->assertNotSoftDeleted($this->stamford);
            $this->assertSame(1, $avatar->refresh()->reference_count);
            $this->assertSame($this->stamford->id, $avatar->vault_id);
        }
    }

    private function destroyForGood(Vault $vault): void
    {
        new DestroyVault(user: $this->michael, vault: $vault)->execute();
        new DestroyDeletedVault(vault: $vault->refresh())->execute();
    }

    /** @param array<string, mixed> $attributes */
    private function contact(Vault $vault, array $attributes = []): Contact
    {
        return Contact::factory()->create(['account_id' => $vault->account_id, 'vault_id' => $vault->id, ...$attributes]);
    }

    private function storedFile(Vault $vault, int $size): File
    {
        $file = File::factory()->used()->create(['account_id' => $vault->account_id, 'vault_id' => $vault->id, 'size_in_bytes' => $size]);
        Storage::disk('local')->put($file->path, 'Paper');

        return $file;
    }

    private function fill(Vault $vault): void
    {
        $scope = ['account_id' => $vault->account_id, 'vault_id' => $vault->id];
        $jim = $this->contact($vault);
        $pam = $this->contact($vault);
        $row = FieldValueRow::factory()->create(['account_id' => $vault->account_id, 'valuable_type' => Contact::class, 'valuable_id' => $jim->id]);
        FieldValue::factory()->create(['valuable_id' => $jim->id, 'field_value_row_id' => $row->id, 'related_contact_id' => $pam->id, 'value_file_id' => $this->storedFile($vault, 10)->id]);
        FieldValue::factory()->create(['valuable_id' => $pam->id, 'related_entity_id' => Entity::factory()->create(['vault_id' => $vault->id])->id]);
        Relationship::factory()->create([...$scope, 'contact_a_id' => $jim->id, 'contact_b_id' => $pam->id]);
        RecordSnapshot::factory()->create(['snapshotable_id' => $jim->id]);
        ShareLink::factory()->create([...$scope, 'shareable_type' => Contact::class, 'shareable_id' => $jim->id]);
        LifeEvent::factory()->create(['vault_id' => $vault->id]);
        $group = Group::factory()->create(['vault_id' => $vault->id]);
        GroupMember::factory()->create(['group_id' => $group->id, 'contact_id' => $jim->id]);
        GroupFile::factory()->create(['group_id' => $group->id, 'file_id' => $this->storedFile($vault, 10)->id]);
        KnowledgeNote::factory()->create(['knowledge_folder_id' => KnowledgeFolder::factory()->create($scope)->id]);
        Possession::factory()->create($scope);
        $birthday = FieldValue::factory()->recurringDate()->create(['valuable_id' => $jim->id]);
        $reminder = Reminder::factory()->create(['field_value_id' => $birthday->id]);
        $occurrence = ReminderOccurrence::factory()->create(['reminder_id' => $reminder->id]);
        Notification::factory()->create(['account_id' => $vault->account_id, 'user_id' => $this->michael->id, 'notifiable_id' => $occurrence->id]);
    }

    /** @return array<string, int> */
    private function rowsOf(Vault $vault): array
    {
        return collect(Schema::getTableListing(schemaQualified: false))
            ->filter(fn (string $table): bool => $table !== 'logs' && Schema::hasColumn($table, 'vault_id'))
            ->mapWithKeys(fn (string $table): array => [$table => DB::table($table)->where('vault_id', $vault->id)->count()])
            ->filter()
            ->sortKeys()
            ->all();
    }
}
