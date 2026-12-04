<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\AdministratorActionEnum;
use App\Helpers\GithubIssueReference;
use App\Jobs\LogAdministratorAction;
use App\Models\SupportIssueLink;
use App\Models\SupportRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;

/**
 * Link a support request to a GitHub issue or pull request it waits on, so the administrators know
 * whom to write back to when it ships. It changes nothing about where the request stands.
 */
class LinkSupportIssue
{
    /** @var array{owner: string, repository: string, number: int} */
    private array $issue;

    private SupportIssueLink $issueLink;

    public function __construct(
        private readonly User $administrator,
        private readonly SupportRequest $supportRequest,
        private readonly string $reference,
    ) {}

    public function execute(): SupportIssueLink
    {
        $this->validate();
        $this->create();
        $this->log();

        return $this->issueLink;
    }

    private function validate(): void
    {
        if (! $this->administrator->isAdministrator()) {
            throw new ModelNotFoundException('This support request does not exist.');
        }

        $issue = GithubIssueReference::parse($this->reference);

        if ($issue === null) {
            throw ValidationException::withMessages([
                'reference' => __('Write the issue as owner/repository#number, or paste its address on GitHub.'),
            ]);
        }

        $alreadyLinked = $this->supportRequest->activeIssueLinks()
            ->whereRaw('lower(owner) = ?', [mb_strtolower($issue['owner'])])
            ->whereRaw('lower(repository) = ?', [mb_strtolower($issue['repository'])])
            ->where('number', $issue['number'])
            ->exists();

        if ($alreadyLinked) {
            throw ValidationException::withMessages([
                'reference' => __('This issue is already linked to this request.'),
            ]);
        }

        $this->issue = $issue;
    }

    private function create(): void
    {
        $this->issueLink = SupportIssueLink::query()->create([
            'support_request_id' => $this->supportRequest->id,
            'owner' => $this->issue['owner'],
            'repository' => $this->issue['repository'],
            'number' => $this->issue['number'],
            'user_id' => $this->administrator->id,
            'user_name' => $this->administrator->name,
        ]);
    }

    private function log(): void
    {
        LogAdministratorAction::dispatch(
            administrator: $this->administrator,
            action: AdministratorActionEnum::SupportIssueLinked,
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
