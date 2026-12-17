<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\AgentFeedbackKindEnum;
use App\Enums\AgentFeedbackSeverityEnum;
use App\Enums\AgentFeedbackStatusEnum;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Admin: list submit-feedback reports, newest first, in one status, with counts per status.')]
#[IsReadOnly]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class ListAgentFeedback extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.admin.agentFeedback';

    public function shouldRegister(Request $request): bool
    {
        return $this->administersInstance($request);
    }

    public function handle(Request $request): Response
    {
        if (! $this->administersInstance($request)) {
            throw $this->doesNotExist(__('That report does not exist.'));
        }

        return $this->answerThroughApi($request);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        $default = (int) config('monica.api_default_items_per_page');
        $maximum = (int) config('monica.api_maximum_items_per_page');

        return [
            'status' => $schema->string()->enum([...AgentFeedbackStatusEnum::values(), 'all'])->description('new if left out.'),
            'q' => $schema->string()->description('Title, tool, or user name or email.'),
            'kind' => $schema->string()->enum(AgentFeedbackKindEnum::values())->description('Filter by kind.'),
            'severity' => $schema->string()->enum(AgentFeedbackSeverityEnum::values())->description('Filter by severity.'),
            'page' => $schema->integer()->description('From 1.'),
            'per_page' => $schema->integer()->description("Default {$default}, max {$maximum}."),
        ];
    }
}
