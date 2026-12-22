<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Vaults;

use App\Enums\AccountImportStatusEnum;
use App\Models\AccountImport;
use App\Models\User;
use App\Models\Vault;
use App\ViewModels\Vaults\ContactImportViewModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactImportViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_names_the_vault_the_contacts_go_into(): void
    {
        $pam = User::factory()->create();
        $scranton = Vault::factory()->create(['account_id' => $pam->account_id, 'name' => 'Scranton']);

        $viewModel = new ContactImportViewModel(user: $pam, vault: $scranton);

        $this->assertStringContainsString('Scranton', $viewModel->description());
        $this->assertSame(route('contacts.imports.create', $scranton), $viewModel->uploadUrl());
    }

    #[Test]
    public function it_says_why_another_file_cannot_be_read_yet(): void
    {
        $pam = User::factory()->create();
        $scranton = Vault::factory()->create(['account_id' => $pam->account_id]);
        $viewModel = new ContactImportViewModel(user: $pam, vault: $scranton);

        $this->assertNull($viewModel->importRefusal());

        AccountImport::factory()->create(['user_id' => $pam->id, 'status' => AccountImportStatusEnum::Writing]);

        $this->assertNotNull($viewModel->importRefusal());
    }
}
