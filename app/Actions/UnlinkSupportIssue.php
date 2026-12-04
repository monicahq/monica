<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\AdministratorActionEnum;
use App\Jobs\LogAdministratorAction;
use App\Models\SupportIssueLink;
use App\Models\SupportRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Remove the link between a support request and a GitHub issue. The row stays, with who removed it
 * and when, so the request's history still tells the whole story.
 */
class UnlinkSupportIssue
{
    public function __construct(
        private readonly User $administrator,
        private readonly SupportRequest $supportRequest,
        private readonly SupportIssueLink $issueLink,
    ) {}

    public function execute(): void
    {
        $this->validate();
        $this->unlink();
        $this->log();
    }

    private function validate(): void
    {
        if (! $this->administrator->isAdministrator()) {
            throw new ModelNotFoundException('This support request does not exist.');
        }

        if ($this->issueLink->support_request_id !== $this->supportRequest->id) {
            throw new ModelNotFoundException('This link does not exist.');
        }

        if ($this->issueLink->unlinked_at !== null) {
            throw new ModelNotFoundException('This link does not exist.');
        }
    }

    private function unlink(): void
    {
        $this->issueLink->update([
            'unlinked_at' => now(),
            'unlinked_by_user_id' => $this->administrator->id,
            'unlinked_by_name' => $this->administrator->name,
        ]);
    }

    private function log(): void
    {
        LogAdministratorAction::dispatch(
            administrator: $this->administrator,
            action: AdministratorActionEnum::SupportIssueUnlinked,
            account: $this->supportRequest->account,
            parameters: [
                'issue' => $this->issueLink->reference,
                'reference' => $this->supportRequest->reference,
                'name' => $this->supportRequest->user->name ?? '',
            ],
            subject: $this->supportRequest,
        )->onQueue('low');
    }
}
