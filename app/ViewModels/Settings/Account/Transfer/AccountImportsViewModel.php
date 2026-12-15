<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Settings\Account\Transfer;

use App\Enums\AccountImportSourceEnum;
use App\Enums\AccountImportStatusEnum;
use App\Helpers\StorageSize;
use App\Models\AccountImport;
use App\Models\User;
use App\ViewModels\Auth\ConfirmPasswordViewModel;
use Carbon\CarbonImmutable;

class AccountImportsViewModel
{
    public const int MAXIMUM_UPLOAD_IN_KILOBYTES = 524288;

    public function __construct(
        private readonly User $user,
    ) {}

    public function user(): User
    {
        return $this->user;
    }

    public function credentials(): ConfirmPasswordViewModel
    {
        return new ConfirmPasswordViewModel(user: $this->user);
    }

    /** @return list<array{name: string, description: string, extension: string}> */
    public function acceptedKinds(): array
    {
        return array_map(fn (AccountImportSourceEnum $kind): array => [
            'name' => match ($kind) {
                AccountImportSourceEnum::MonicaFour => __('Monica 4 export'),
                AccountImportSourceEnum::Monica => __('Monica export'),
                AccountImportSourceEnum::VCard => __('vCard file'),
            },
            'description' => match ($kind) {
                AccountImportSourceEnum::MonicaFour => __('The file Monica 4 exports from its settings, with every contact of the account.'),
                AccountImportSourceEnum::Monica => __('The file made on the Export screen, here or on another instance, with the vaults chosen there.'),
                AccountImportSourceEnum::VCard => __('One or more contacts, from a phone, a mail provider or another address book.'),
            },
            'extension' => match ($kind) {
                AccountImportSourceEnum::MonicaFour, AccountImportSourceEnum::Monica => '.json',
                AccountImportSourceEnum::VCard => '.vcf',
            },
        ], AccountImportSourceEnum::cases());
    }

    public function uploadUrl(): string
    {
        return route('settings.accountImports.create');
    }

    public function maximumUpload(): string
    {
        return StorageSize::readable(self::MAXIMUM_UPLOAD_IN_KILOBYTES * 1024);
    }

    public function importRefusal(): ?string
    {
        $answer = $this->user->inspect('create', AccountImport::class);

        return $answer->denied() ? $answer->message() : null;
    }

    /** @return list<array{url: string, source: string, status: string, tone: string, created_at: CarbonImmutable}> */
    public function imports(): array
    {
        return AccountImport::query()
            ->where('account_id', $this->user->account_id)
            ->latest()
            ->limit(20)
            ->get()
            ->map(fn (AccountImport $import): array => [
                'url' => route('settings.accountImports.show', $import),
                'source' => $import->source_format?->label() ?? __('A file being read'),
                'status' => __($import->status->label()),
                'tone' => match ($import->status) {
                    AccountImportStatusEnum::Completed => 'success',
                    AccountImportStatusEnum::Refused, AccountImportStatusEnum::RolledBack, AccountImportStatusEnum::RollbackFailed => 'danger',
                    default => 'neutral',
                },
                'created_at' => $import->created_at,
            ])
            ->all();
    }
}
