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
 * Save the reply administrators are preparing for a support request, replacing the draft already
 * there. Nobody is emailed or notified, and the request stays exactly where it stands.
 */
class SaveSupportReplyDraft
{
    private SupportReplyDraft $draft;

    private string $trimmedBody;

    public function __construct(
        private readonly User $administrator,
        private readonly SupportRequest $supportRequest,
        private readonly string $body,
    ) {}

    public function execute(): SupportReplyDraft
    {
        $this->validate();
        $this->sanitize();
        $this->save();
        $this->log();

        return $this->draft;
    }

    private function validate(): void
    {
        if (! $this->administrator->isAdministrator()) {
            throw new ModelNotFoundException('This support request does not exist.');
        }
    }

    private function sanitize(): void
    {
        $this->trimmedBody = mb_trim($this->body);
    }

    private function save(): void
    {
        $this->draft = SupportReplyDraft::query()->updateOrCreate(
            ['support_request_id' => $this->supportRequest->id],
            [
                'author_user_id' => $this->administrator->id,
                'author_name' => $this->administrator->name,
                'body' => $this->trimmedBody,
            ],
        );

        $this->draft->touch();
    }

    private function log(): void
    {
        LogAdministratorAction::dispatch(
            administrator: $this->administrator,
            action: AdministratorActionEnum::SupportReplyDraftSaved,
            account: $this->supportRequest->account,
            parameters: ['reference' => $this->supportRequest->reference, 'name' => $this->supportRequest->user->name ?? ''],
            subject: $this->supportRequest,
        )->onQueue('low');
    }
}
