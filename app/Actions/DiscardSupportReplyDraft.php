<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\AdministratorActionEnum;
use App\Jobs\LogAdministratorAction;
use App\Models\SupportReplyDraft;
use App\Models\SupportRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Throw away the draft reply of a support request. The user never saw it, so nothing is sent and
 * the request stays where it stands.
 */
class DiscardSupportReplyDraft
{
    private SupportReplyDraft $draft;

    public function __construct(
        private readonly User $administrator,
        private readonly SupportRequest $supportRequest,
    ) {}

    public function execute(): void
    {
        $this->validate();
        $this->delete();
        $this->log();
    }

    private function validate(): void
    {
        if (! $this->administrator->isAdministrator()) {
            throw new ModelNotFoundException('This support request does not exist.');
        }

        $this->draft = $this->supportRequest->replyDraft()->firstOrFail();
    }

    private function delete(): void
    {
        $deleted = SupportReplyDraft::query()->whereKey($this->draft->id)->delete();

        if ($deleted === 0) {
            throw new ModelNotFoundException('This draft reply does not exist.');
        }
    }

    private function log(): void
    {
        LogAdministratorAction::dispatch(
            administrator: $this->administrator,
            action: AdministratorActionEnum::SupportReplyDraftDiscarded,
            account: $this->supportRequest->account,
            parameters: ['reference' => $this->supportRequest->reference, 'name' => $this->supportRequest->user->name ?? ''],
            subject: $this->supportRequest,
        )->onQueue('low');
    }
}
