<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Template;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Stop a template being offered when a new record is created.
 */
class DeactivateTemplate
{
    public function __construct(
        private readonly User $user,
        private readonly Template $template,
    ) {}

    public function execute(): Template
    {
        $this->validate();
        $this->deactivate();
        $this->log();

        return $this->template;
    }

    private function validate(): void
    {
        if ($this->template->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This template is in another account.');
        }
    }

    private function deactivate(): void
    {
        $this->template->is_active = false;
        $this->template->save();
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::TemplateDeactivated,
            parameters: ['name' => $this->template->name],
            loggable: $this->template,
        );
    }
}
