<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Admin;

use App\Enums\SupportRequestStatusEnum;
use App\Helpers\StorageSize;
use App\Helpers\SupportQueue;
use App\Models\SupportAttachment;
use App\Models\SupportIssueLink;
use App\Models\SupportMessage;
use App\Models\SupportRequest;
use App\Models\SupportStatusChange;
use App\Models\User;
use Carbon\CarbonImmutable;

class SupportRequestViewModel
{
    public function __construct(
        private readonly User $administrator,
        private readonly SupportRequest $supportRequest,
        private readonly SupportQueue $queue,
    ) {}

    public function backUrl(): string
    {
        return route('admin.support.index', $this->queue->parameters());
    }

    public function viewLabel(): string
    {
        $status = SupportRequestStatusEnum::tryFrom($this->queue->view);

        return $status === null ? __('All') : __($status->administratorLabel());
    }

    /** @return array{uuid: string, reference: string, subject: string, status: string, statusLabel: string, statusTone: string, statusIcon: string, categoryLabel: string, opened: string, firstName: string, email: string} */
    public function summary(): array
    {
        return [
            'uuid' => $this->supportRequest->uuid,
            'reference' => $this->supportRequest->reference,
            'subject' => $this->supportRequest->subject,
            'status' => $this->supportRequest->status->value,
            'statusLabel' => __($this->supportRequest->status->administratorLabel()),
            'statusTone' => $this->supportRequest->status->administratorTone(),
            'statusIcon' => $this->supportRequest->status->icon(),
            'categoryLabel' => __($this->supportRequest->category->shortLabel()),
            'opened' => $this->supportRequest->created_at->diffForHumans(),
            'firstName' => $this->supportRequest->user->first_name ?? __('the user'),
            'email' => $this->supportRequest->user->email ?? '',
        ];
    }

    /** @return list<array{value: string, label: string}> */
    public function statusOptions(): array
    {
        return array_map(fn (SupportRequestStatusEnum $status): array => [
            'value' => $status->value,
            'label' => __($status->administratorLabel()),
        ], SupportRequestStatusEnum::cases());
    }

    public function context(): SupportRequestContext
    {
        return new SupportRequestContext($this->supportRequest);
    }

    /** @return list<array{id: string, author: string, kind: string, when: string, body: string, files: list<array{name: string, size: string, url: string}>}> */
    public function thread(): array
    {
        return $this->supportRequest->messages()
            ->with('attachments')
            ->get()
            ->map(fn (SupportMessage $message): array => [
                'id' => $message->uuid,
                'author' => $message->author_name,
                'kind' => $message->kind->value,
                'when' => $this->moment($message->created_at),
                'body' => $message->body,
                'files' => $message->attachments->map(fn (SupportAttachment $attachment): array => [
                    'name' => $attachment->original_name,
                    'size' => StorageSize::readable($attachment->size_in_bytes),
                    'url' => route('admin.support.attachments.show', ['supportAttachment' => $attachment->uuid]),
                ])->values()->all(),
            ])
            ->values()
            ->all();
    }

    /** @return array{body: string, author: string, when: string, savedAt: string}|null */
    public function draft(): ?array
    {
        $draft = $this->supportRequest->replyDraft;

        if ($draft === null) {
            return null;
        }

        return [
            'body' => $draft->body,
            'author' => $draft->author_name,
            'when' => $this->moment($draft->updated_at),
            'savedAt' => $draft->updated_at->toIso8601String(),
        ];
    }

    /** @return list<array{reference: string, url: string, destroyUrl: string}> */
    public function issueLinks(): array
    {
        return $this->supportRequest->activeIssueLinks()
            ->get()
            ->map(fn (SupportIssueLink $link): array => [
                'reference' => $link->reference,
                'url' => $link->url,
                'destroyUrl' => route('admin.support.issueLinks.destroy', ['supportRequest' => $this->supportRequest->uuid, 'issueLink' => $link->uuid]),
            ])
            ->values()
            ->all();
    }

    /**
     * Every status change, linking and unlinking, newest first.
     *
     * @return list<array{line: string, by: string, when: string, tone: string}>
     */
    public function history(): array
    {
        $changes = $this->supportRequest->statusChanges()
            ->get()
            ->map(fn (SupportStatusChange $change): array => [
                'at' => $change->created_at,
                'id' => $change->id,
                'line' => $change->from_status === null ? __('Opened') : __('Moved to :status', ['status' => __($change->to_status->administratorLabel())]),
                'by' => $change->user_name,
                'tone' => $change->to_status->administratorTone(),
            ]);

        $links = $this->supportRequest->issueLinks()->get();

        $linkings = $links->map(fn (SupportIssueLink $link): array => [
            'at' => $link->created_at,
            'id' => $link->id,
            'line' => __('Linked :issue', ['issue' => $link->reference]),
            'by' => $link->user_name,
            'tone' => 'neutral',
        ]);

        $unlinkings = $links
            ->filter(fn (SupportIssueLink $link): bool => $link->unlinked_at !== null)
            ->map(fn (SupportIssueLink $link): array => [
                'at' => $link->unlinked_at,
                'id' => $link->id,
                'line' => __('Unlinked :issue', ['issue' => $link->reference]),
                'by' => (string) $link->unlinked_by_name,
                'tone' => 'neutral',
            ]);

        return collect([...$changes, ...$linkings, ...$unlinkings])
            ->sortBy([['at', 'desc'], ['id', 'desc']])
            ->map(fn (array $entry): array => [
                'line' => $entry['line'],
                'by' => $entry['by'],
                'when' => $this->moment($entry['at']),
                'tone' => $entry['tone'],
            ])
            ->values()
            ->all();
    }

    private function moment(CarbonImmutable $moment): string
    {
        return $moment->setTimezone($this->administrator->timezone)->isoFormat('LLL');
    }
}
