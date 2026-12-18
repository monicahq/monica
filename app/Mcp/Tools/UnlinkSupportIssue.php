<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('For an administrator of the instance: remove the link between a support request and a GitHub issue. The history of the request keeps that it was linked, and the issue can be linked again.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class UnlinkSupportIssue extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.admin.supportRequests.issueLinks.destroy';

    public function shouldRegister(Request $request): bool
    {
        return $this->administersSupport($request);
    }

    public function handle(Request $request): Response
    {
        if (! $this->administersSupport($request)) {
            throw $this->doesNotExist(__('That support request does not exist.'));
        }

        $validated = $request->validate([
            'support_request' => ['required', 'string'],
            'issue_link' => ['required', 'string'],
        ]);

        $supportRequest = $this->supportRequest($request, $validated['support_request'], acrossAccounts: true);
        $issueLink = $this->supportIssueLink($supportRequest, $validated['issue_link']);

        $answer = $this->answerThroughApi($request, $supportRequest->uuid, $issueLink->uuid);

        if ($answer->isError()) {
            return $answer;
        }

        return Response::text(__('Issue unlinked.'));
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'support_request' => $schema->string()->description('The id of the support request, as list-support-queue gives it.')->required(),
            'issue_link' => $schema->string()->description('The id of the linked issue, as get-support-queue-request gives it in issue_links.')->required(),
        ];
    }
}
