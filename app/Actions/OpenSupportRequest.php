<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\SupportCategoryEnum;
use App\Enums\SupportMessageKindEnum;
use App\Enums\SupportRequestStatusEnum;
use App\Enums\UserActionEnum;
use App\Helpers\SupportAttachmentWriter;
use App\Helpers\SupportAvailability;
use App\Helpers\TextSanitizer;
use App\Jobs\LogUserAction;
use App\Models\SupportMessage;
use App\Models\SupportRequest;
use App\Models\SupportStatusChange;
use App\Models\User;
use App\Notifications\SupportRequestOpened;
use App\Notifications\SupportRequestReceived;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

/**
 * Ask the administrators of the instance for help: open a request with its first message and the
 * files sent with it, put it in their queue, send the user a copy of what they wrote, and email
 * every other active administrator that a request is waiting.
 */
class OpenSupportRequest
{
    private SupportRequest $supportRequest;

    private string $cleanSubject;

    private string $trimmedBody;

    /** @param  list<UploadedFile>  $files */
    public function __construct(
        private readonly User $user,
        private readonly SupportCategoryEnum $category,
        private readonly string $subject,
        private readonly string $body,
        private readonly array $files = [],
    ) {}

    public function execute(): SupportRequest
    {
        $this->sanitize();
        $this->create();
        $this->log();
        $this->notify();

        return $this->supportRequest;
    }

    private function sanitize(): void
    {
        $this->cleanSubject = TextSanitizer::plainText($this->subject);
        $this->trimmedBody = mb_trim($this->body);
    }

    private function create(): void
    {
        DB::transaction(function (): void {
            $this->supportRequest = SupportRequest::query()->create([
                'number' => $this->unusedNumber(),
                'account_id' => $this->user->account_id,
                'user_id' => $this->user->id,
                'category' => $this->category,
                'subject' => $this->cleanSubject,
                'status' => SupportRequestStatusEnum::ToHandle,
                'application_version' => (string) config('monica.version'),
                'locale' => $this->user->locale ?? app()->getLocale(),
                'last_activity_at' => now(),
            ]);

            $message = SupportMessage::query()->create([
                'support_request_id' => $this->supportRequest->id,
                'author_user_id' => $this->user->id,
                'author_name' => $this->user->name,
                'kind' => SupportMessageKindEnum::Message,
                'body' => $this->trimmedBody,
            ]);

            foreach ($this->files as $file) {
                SupportAttachmentWriter::store($message, $this->user->account_id, $file);
            }

            SupportStatusChange::query()->create([
                'support_request_id' => $this->supportRequest->id,
                'from_status' => null,
                'to_status' => SupportRequestStatusEnum::ToHandle,
                'user_id' => $this->user->id,
                'user_name' => $this->user->name,
            ]);
        });
    }

    private function unusedNumber(): int
    {
        do {
            $number = random_int(100000, 999999);
        } while (SupportRequest::query()->where('number', $number)->exists());

        return $number;
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::SupportRequestOpened,
            parameters: ['subject' => $this->cleanSubject],
            loggable: $this->supportRequest,
        );
    }

    private function notify(): void
    {
        $this->user->notify(new SupportRequestReceived(
            reference: $this->supportRequest->reference,
            subject: $this->cleanSubject,
            body: $this->trimmedBody,
            url: route('support.requests.show', $this->supportRequest),
        ));

        if (! SupportAvailability::isEnabled()) {
            return;
        }

        $administrators = SupportAvailability::administrators()
            ->reject(fn (User $administrator): bool => $administrator->id === $this->user->id);

        Notification::send($administrators, new SupportRequestOpened(
            reference: $this->supportRequest->reference,
            subject: $this->cleanSubject,
            category: $this->category,
            accountId: $this->user->account_id,
            authorName: $this->user->name,
            body: $this->trimmedBody,
            hasAttachments: $this->files !== [],
            url: route('admin.support.show', $this->supportRequest),
        ));
    }
}
