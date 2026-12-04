<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\AdministratorActionEnum;
use App\Exceptions\AdministratorCannotLockThemselvesOut;
use App\Jobs\LogAdministratorAction;
use App\Models\User;

/**
 * Stop somebody signing in, without deleting anything they own.
 */
class DeactivateUser
{
    public function __construct(
        private readonly User $user,
        private readonly User $administrator,
    ) {}

    public function execute(): User
    {
        $this->validate();
        $this->deactivate();
        $this->log();

        return $this->user;
    }

    private function validate(): void
    {
        if ($this->user->is($this->administrator)) {
            throw new AdministratorCannotLockThemselvesOut('An administrator cannot deactivate themselves. Another administrator has to do it.');
        }
    }

    private function deactivate(): void
    {
        $this->user->is_active = false;
        $this->user->save();
    }

    private function log(): void
    {
        LogAdministratorAction::dispatch(
            administrator: $this->administrator,
            action: AdministratorActionEnum::UserDeactivated,
            account: $this->user->account,
            parameters: ['name' => $this->user->name],
            subject: $this->user,
        )->onQueue('low');
    }
}
