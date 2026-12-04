<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Support;

use App\Enums\SupportRequestStatusEnum;
use App\Helpers\StorageSize;
use App\Models\SupportAttachment;
use App\Models\SupportIssueLink;
use App\Models\SupportMessage;
use App\Models\SupportRequest;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Access\Response;

class SupportRequestViewModel
{
    public function __construct(
        private readonly User $user,
        private readonly SupportRequest $supportRequest,
    ) {}

    public function user(): User
    {
        return $this->user;
    }

    public function navigation(): SupportNavigation
    {
        return new SupportNavigation($this->user);
    }

    public function supportRequest(): SupportRequest
    {
        return $this->supportRequest;
    }

    public function categoryLabel(): string
    {
        return __($this->supportRequest->category->shortLabel());
    }

    public function statusLabel(): string
    {
        if ($this->isWaitingOnGitHub()) {
            return __('In progress');
        }

        return __($this->supportRequest->status->userLabel());
    }

    public function statusTone(): string
    {
        if ($this->isWaitingOnGitHub()) {
            return 'accent';
        }

        return $this->supportRequest->status->userTone();
    }

    public function statusIcon(): string
    {
        if ($this->isWaitingOnGitHub()) {
            return 'activity';
        }

        return $this->supportRequest->status->icon();
    }

    public function hasActiveIssueLinks(): bool
    {
        return $this->supportRequest->activeIssueLinks->isNotEmpty();
    }

    public function userEmail(): string
    {
        return $this->user->email;
    }

    /** @return list<array{reference: string, url: string}> */
    public function issueLinks(): array
    {
        return $this->supportRequest->activeIssueLinks
            ->map(fn (SupportIssueLink $issueLink): array => [
                'reference' => $issueLink->reference,
                'url' => $issueLink->url,
            ])
            ->values()
            ->all();
    }

    /** @return array{steps: list<string>, details: list<string>, current: int} */
    public function progress(): array
    {
        $isSolved = $this->isSolved();
        $openedOn = $this->openedOn();
        $solvedOn = $this->supportRequest->solved_at?->setTimezone($this->user->timezone)->isoFormat('LL') ?? '';

        if ($this->hasActiveIssueLinks()) {
            return [
                'steps' => [__('Received'), __('Answered'), __('In progress on GitHub'), __('Shipped')],
                'details' => [
                    $openedOn,
                    '',
                    trans_choice(':count issue|:count issues', $this->supportRequest->activeIssueLinks->count()),
                    $isSolved ? $solvedOn : __('We will write here'),
                ],
                'current' => $isSolved ? 5 : 3,
            ];
        }

        $isAnswered = $isSolved || $this->supportRequest->status === SupportRequestStatusEnum::WaitingOnUser;

        return [
            'steps' => [__('Received'), __('With our team'), __('Answered'), __('Solved')],
            'details' => [
                $openedOn,
                $isAnswered ? '' : __('Since :date', ['date' => $openedOn]),
                $isAnswered ? '' : __('You will get an email'),
                $isSolved ? $solvedOn : __('When it works for you'),
            ],
            'current' => match (true) {
                $isSolved => 5,
                $isAnswered => 4,
                default => 2,
            },
        ];
    }

    public function openedOn(): string
    {
        return $this->supportRequest->created_at->setTimezone($this->user->timezone)->isoFormat('LL');
    }

    public function isSolved(): bool
    {
        return $this->supportRequest->status === SupportRequestStatusEnum::Solved;
    }

    public function solving(): Response
    {
        return $this->user->inspect('solve', $this->supportRequest);
    }

    public function maximumFiles(): int
    {
        return SupportAttachment::MAXIMUM_PER_MESSAGE;
    }

    public function maximumKilobytes(): int
    {
        return SupportAttachment::MAXIMUM_SIZE_IN_KILOBYTES;
    }

    public function acceptedTypes(): string
    {
        return collect(explode(',', SupportAttachment::ACCEPTED_TYPES))
            ->map(fn (string $extension): string => ".{$extension}")
            ->implode(',');
    }

    /** @return list<array{kind: string, at: int, message?: array{id: string, author: string, isSupportTeam: bool, when: string, body: string, files: list<array{name: string, size: string, url: string}>}, label?: string, when?: string}> */
    public function thread(): array
    {
        $messages = $this->supportRequest->visibleMessages()
            ->with('attachments')
            ->get()
            ->map(fn (SupportMessage $message): array => [
                'kind' => 'message',
                'at' => $message->created_at->getTimestamp(),
                'message' => [
                    'id' => $message->uuid,
                    'author' => $message->author_name,
                    'isSupportTeam' => $message->isFromSupportTeam(),
                    'when' => $message->created_at->setTimezone($this->user->timezone)->isoFormat('LLL'),
                    'body' => $message->body,
                    'files' => $message->attachments->map(fn (SupportAttachment $attachment): array => [
                        'name' => $attachment->original_name,
                        'size' => StorageSize::readable($attachment->size_in_bytes),
                        'url' => route('support.attachments.show', $attachment),
                    ])->values()->all(),
                ],
            ]);

        $links = $this->supportRequest->issueLinks
            ->map(fn (SupportIssueLink $issueLink): array => [
                'kind' => 'issueLink',
                'at' => $issueLink->created_at->getTimestamp(),
                'linkedAt' => $issueLink->created_at,
            ]);

        $thread = [];
        $count = 0;
        $firstLinkedAt = null;

        foreach ($messages->concat($links)->sortBy('at')->values() as $entry) {
            if ($entry['kind'] === 'issueLink') {
                $count++;
                $firstLinkedAt ??= $entry['linkedAt'];

                continue;
            }

            if ($count > 0) {
                $thread[] = $this->issueLinkLine($count, $firstLinkedAt);
                $count = 0;
                $firstLinkedAt = null;
            }

            $thread[] = $entry;
        }

        if ($count > 0) {
            $thread[] = $this->issueLinkLine($count, $firstLinkedAt);
        }

        return $thread;
    }

    private function isWaitingOnGitHub(): bool
    {
        return $this->hasActiveIssueLinks() && ! $this->isSolved();
    }

    /** @return array{kind: string, at: int, label: string, when: string} */
    private function issueLinkLine(int $count, CarbonImmutable $linkedAt): array
    {
        return [
            'kind' => 'issueLinkLine',
            'at' => $linkedAt->getTimestamp(),
            'label' => trans_choice('Linked to :count GitHub issue|Linked to :count GitHub issues', $count),
            'when' => $linkedAt->setTimezone($this->user->timezone)->isoFormat('LLL'),
        ];
    }
}
