<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\SupportRequestStatusEnum;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('For an administrator of the instance: send the draft reply of a support request. It goes out exactly as send-support-reply does (emailed to the user, shown in their request, signed with the name of the administrator sending it), the request moves to the status given (waiting_on_user by default), and the draft is deleted.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld]
class SendSupportReplyDraft extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.admin.supportRequests.draft.send.create';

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
        ]);

        $supportRequest = $this->supportRequest($request, $validated['support_request'], acrossAccounts: true);
        $this->supportReplyDraft($supportRequest);

        return $this->answerThroughApi($request, $supportRequest->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'support_request' => $schema->string()->description('The id of the support request, as list-support-queue gives it.')->required(),
            'status' => $schema->string()->enum(SupportRequestStatusEnum::values())->description('Where the request moves after the reply.'),
        ];
    }
}
