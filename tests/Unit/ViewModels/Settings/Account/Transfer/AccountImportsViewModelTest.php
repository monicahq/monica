<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Settings\Account\Transfer;

use App\Enums\AccountImportSourceEnum;
use App\Enums\AccountImportStatusEnum;
use App\Models\AccountImport;
use App\Models\User;
use App\ViewModels\Settings\Account\Transfer\AccountImportsViewModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class AccountImportsViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_names_every_kind_of_file_it_accepts_with_its_extension(): void
    {
        $kinds = new AccountImportsViewModel(user: User::factory()->create())->acceptedKinds();

        $this->assertCount(count(AccountImportSourceEnum::cases()), $kinds);
        $this->assertSame(['Monica 4 export', 'Monica export', 'vCard file'], array_column($kinds, 'name'));
        $this->assertSame(['.json', '.json', '.vcf'], array_column($kinds, 'extension'));
        $this->assertNotContains('', array_column($kinds, 'description'));
    }

    #[Test]
    public function it_says_why_another_file_cannot_be_read_yet(): void
    {
        $pam = User::factory()->create();
        $viewModel = new AccountImportsViewModel(user: $pam);

        $this->assertNull($viewModel->importRefusal());

        AccountImport::factory()->create(['user_id' => $pam->id, 'status' => AccountImportStatusEnum::Read]);

        $this->assertSame('A file has been read and waits for you to start it or discard it.', $viewModel->importRefusal());
    }
}
