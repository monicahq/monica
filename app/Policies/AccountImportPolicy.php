<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Policies;

use App\Enums\AccountImportStatusEnum;
use App\Models\AccountImport;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AccountImportPolicy
{
    public function create(User $user): Response
    {
        $isWaitingForADecision = AccountImport::query()
            ->where('account_id', $user->account_id)
            ->where('status', AccountImportStatusEnum::Read)
            ->exists();

        if ($isWaitingForADecision) {
            return Response::deny(__('A file has been read and waits for you to start it or discard it.'));
        }

        $isRunningOne = AccountImport::query()
            ->where('account_id', $user->account_id)
            ->whereIn('status', [
                AccountImportStatusEnum::Reading,
                AccountImportStatusEnum::Writing,
                AccountImportStatusEnum::RollingBack,
            ])
            ->exists();

        if ($isRunningOne) {
            return Response::deny(__('An import is already running.'));
        }

        return Response::allow();
    }
}
