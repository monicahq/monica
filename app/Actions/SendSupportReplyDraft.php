<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\SupportRequestStatusEnum;
use App\Models\SupportMessage;
use App\Models\SupportReplyDraft;
use App\Models\SupportRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Send the draft reply of a support request exactly as a reply is sent, signed by the administrator
 * who sends it, and delete the draft. A request without a draft has nothing to send.
 */
class SendSupportReplyDraft
{
    private SupportReplyDraft $draft;

    public function __construct(
        private readonly User $administrator,
        private readonly SupportRequest $supportRequest,
        private readonly SupportRequestStatusEnum $statusAfter = SupportRequestStatusEnum::WaitingOnUser,
    ) {}

    public function execute(): SupportMessage
    {
        $this->validate();

        return new SendSupportReply(
            administrator: $this->administrator,
            supportRequest: $this->supportRequest,
            body: $this->draft->body,
            statusAfter: $this->statusAfter,
            draft: $this->draft,
        )->execute();
    }

    private function validate(): void
    {
        if (! $this->administrator->isAdministrator()) {
            throw new ModelNotFoundException('This support request does not exist.');
        }

        $this->draft = $this->supportRequest->replyDraft()->firstOrFail();
    }
}
