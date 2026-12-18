<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\SupportCategoryEnum;
use App\Helpers\SupportAvailability;
use App\Models\User;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Ask the support team of this instance for help. A person replies by email and in the request; the user is emailed a copy. No files.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld]
class CreateSupportRequest extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.supportRequests.create';

    public function shouldRegister(Request $request): bool
    {
        return $request->user() instanceof User && SupportAvailability::isOffered();
    }

    public function handle(Request $request): Response
    {
        return $this->answerThroughApi($request);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'category' => $schema->string()->enum(SupportCategoryEnum::values())->description('feature, billing, email (emails not received), question, or technical (something broken).')->required(),
            'subject' => $schema->string()->description('Short summary.')->required(),
            'body' => $schema->string()->description('Markdown, at least 10 characters.')->required(),
        ];
    }
}
