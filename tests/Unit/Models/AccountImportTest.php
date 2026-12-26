<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Models;

use App\Enums\AccountImportOutcomeEnum;
use App\Enums\AccountImportSourceEnum;
use App\Models\AccountImport;
use App\Models\AccountImportItem;
use App\Models\Contact;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class AccountImportTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_names_the_contacts_a_vault_already_holds_by_identifier_or_uuid(): void
    {
        $import = AccountImport::factory()->create(['source_format' => AccountImportSourceEnum::VCard]);
        $vault = Vault::factory()->create(['account_id' => $import->account_id]);
        Contact::factory()->create(['account_id' => $import->account_id, 'vault_id' => $vault->id, 'vcard_uid' => 'jim-0001']);
        $other = Contact::factory()->create(['account_id' => $import->account_id, 'vault_id' => $vault->id]);
        $this->cardItem($import, 'jim-0001');
        $this->cardItem($import, $other->uuid);
        $this->cardItem($import, 'unknown');
        $this->cardItem($import, null);

        $this->assertSame([['vault_id' => $vault->id, 'count' => 2]], $import->contactsAlreadyHeld());
        $this->assertCount(2, $import->itemIdsAlreadyHeldIn($vault->id));
    }

    #[Test]
    public function it_never_counts_a_contact_of_another_account_or_one_in_the_trash(): void
    {
        $import = AccountImport::factory()->create(['source_format' => AccountImportSourceEnum::VCard]);
        $vault = Vault::factory()->create(['account_id' => $import->account_id]);
        $strangers = Vault::factory()->create();
        Contact::factory()->create(['account_id' => $strangers->account_id, 'vault_id' => $strangers->id, 'vcard_uid' => 'pam-0002']);
        Contact::factory()->create(['account_id' => $import->account_id, 'vault_id' => $vault->id, 'vcard_uid' => 'dwight-0003', 'deleted_at' => now()]);
        $this->cardItem($import, 'pam-0002');
        $this->cardItem($import, 'dwight-0003');

        $this->assertSame([], $import->contactsAlreadyHeld());
    }

    #[Test]
    public function it_names_nobody_for_a_file_that_is_not_a_vcard_file(): void
    {
        $import = AccountImport::factory()->create(['source_format' => AccountImportSourceEnum::Monica]);
        $vault = Vault::factory()->create(['account_id' => $import->account_id]);
        Contact::factory()->create(['account_id' => $import->account_id, 'vault_id' => $vault->id, 'vcard_uid' => 'jim-0001']);
        $this->cardItem($import, 'jim-0001');

        $this->assertSame([], $import->contactsAlreadyHeld());
    }

    #[Test]
    public function it_names_only_its_own_vault_once_it_has_one(): void
    {
        $import = AccountImport::factory()->create(['source_format' => AccountImportSourceEnum::VCard]);
        $scranton = Vault::factory()->create(['account_id' => $import->account_id]);
        $stamford = Vault::factory()->create(['account_id' => $import->account_id]);
        Contact::factory()->create(['account_id' => $import->account_id, 'vault_id' => $scranton->id, 'vcard_uid' => 'jim-0001']);
        Contact::factory()->create(['account_id' => $import->account_id, 'vault_id' => $stamford->id, 'vcard_uid' => 'jim-0001']);
        $this->cardItem($import, 'jim-0001');
        $import->update(['vault_id' => $scranton->id]);

        $this->assertSame([['vault_id' => $scranton->id, 'count' => 1]], $import->contactsAlreadyHeld());
    }

    private function cardItem(AccountImport $import, ?string $sourceUuid): void
    {
        AccountImportItem::factory()->create(['account_import_id' => $import->id, 'account_id' => $import->account_id, 'kind' => 'contact', 'source_uuid' => $sourceUuid, 'outcome' => null]);
    }

    #[Test]
    public function it_holds_several_vaults_when_the_file_has_two(): void
    {
        $import = AccountImport::factory()->create();
        AccountImportItem::factory()->count(2)->create(['account_import_id' => $import->id, 'kind' => 'vault']);

        $this->assertTrue($import->holdsSeveralVaults());
    }

    #[Test]
    public function it_adds_up_what_its_items_wrote_inside_them_leaving_out_the_items_refused(): void
    {
        $import = AccountImport::factory()->create();
        AccountImportItem::factory()->create(['account_import_id' => $import->id, 'kind' => 'contact', 'outcome' => AccountImportOutcomeEnum::Imported, 'payload' => ['written' => ['notes' => 2, 'gifts' => 1]]]);
        AccountImportItem::factory()->create(['account_import_id' => $import->id, 'kind' => 'contact', 'outcome' => AccountImportOutcomeEnum::MergedIntoMe, 'payload' => ['values' => [], 'written' => ['notes' => 1]]]);
        AccountImportItem::factory()->create(['account_import_id' => $import->id, 'kind' => 'contact', 'outcome' => AccountImportOutcomeEnum::LeftOut, 'payload' => ['written' => ['notes' => 5]]]);
        AccountImportItem::factory()->create(['account_import_id' => $import->id, 'kind' => 'contact', 'outcome' => AccountImportOutcomeEnum::Imported, 'payload' => null]);

        $this->assertEquals(['notes' => 3, 'gifts' => 1], $import->writtenInsideItems());
    }

    #[Test]
    public function it_does_not_hold_several_vaults_when_the_file_has_one(): void
    {
        $import = AccountImport::factory()->create();
        AccountImportItem::factory()->create(['account_import_id' => $import->id, 'kind' => 'vault']);
        AccountImportItem::factory()->count(3)->create(['account_import_id' => $import->id, 'kind' => 'contact']);

        $this->assertFalse($import->holdsSeveralVaults());
    }

    #[Test]
    public function it_names_the_vault_chosen_for_a_file_of_one_vault(): void
    {
        $scranton = Vault::factory()->create(['name' => 'Scranton']);
        $import = AccountImport::factory()->create(['vault_id' => $scranton->id]);

        $this->assertSame([$scranton->id], $import->vaultIds());
    }

    #[Test]
    public function it_names_a_new_vault_chosen_for_a_file_of_one_vault_once(): void
    {
        $scranton = Vault::factory()->create(['name' => 'Scranton']);
        $import = AccountImport::factory()->create(['vault_id' => $scranton->id, 'created_vault_ids' => [$scranton->id]]);

        $this->assertSame([$scranton->id], $import->vaultIds());
    }

    #[Test]
    public function it_names_every_vault_created_for_a_file_of_several(): void
    {
        $scranton = Vault::factory()->create(['name' => 'Scranton']);
        $stamford = Vault::factory()->create(['name' => 'Stamford']);
        $import = AccountImport::factory()->create(['created_vault_ids' => [$scranton->id, $stamford->id]]);

        $this->assertSame([$scranton->id, $stamford->id], $import->vaultIds());
    }

    #[Test]
    public function it_names_no_vault_before_one_is_chosen(): void
    {
        $import = AccountImport::factory()->create();

        $this->assertSame([], $import->vaultIds());
    }
}
