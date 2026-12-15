<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Vaults;

use App\Helpers\StorageSize;
use App\Models\AccountImport;
use App\Models\User;
use App\Models\Vault;
use App\ViewModels\Auth\ConfirmPasswordViewModel;
use App\ViewModels\Settings\Account\Transfer\AccountImportsViewModel;

class ContactImportViewModel
{
    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
    ) {}

    public function user(): User
    {
        return $this->user;
    }

    public function vault(): Vault
    {
        return $this->vault;
    }

    public function title(): string
    {
        return __('Import a vCard file');
    }

    public function description(): string
    {
        return __('The contacts of the file go into :vault. The file is read first, and nothing is written until you have seen what it holds.', ['vault' => $this->vault->name]);
    }

    /** @return list<array{label: string, url?: string}> */
    public function breadcrumb(): array
    {
        return [
            ['label' => __('People'), 'url' => route('contacts.index', $this->vault)],
            ['label' => __('Import')],
        ];
    }

    public function credentials(): ConfirmPasswordViewModel
    {
        return new ConfirmPasswordViewModel(user: $this->user);
    }

    public function uploadUrl(): string
    {
        return route('contacts.imports.create', $this->vault);
    }

    public function otherFilesUrl(): string
    {
        return route('settings.accountImports.index');
    }

    public function maximumUpload(): string
    {
        return StorageSize::readable(AccountImportsViewModel::MAXIMUM_UPLOAD_IN_KILOBYTES * 1024);
    }

    public function importRefusal(): ?string
    {
        $answer = $this->user->inspect('create', AccountImport::class);

        return $answer->denied() ? $answer->message() : null;
    }
}
