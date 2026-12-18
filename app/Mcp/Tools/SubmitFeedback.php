<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\AgentFeedbackKindEnum;
use App\Enums\AgentFeedbackSeverityEnum;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Report a fault in this MCP server to the instance administrators, only after a tool got in the way and only if the person agrees once told what it contains. Never on your own, to test or to log progress; at most once per task. Describe the fault only: no conversation, no secrets, placeholders such as <contact> or <date> for vault details.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld]
class SubmitFeedback extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.agentFeedback.create';

    /**
     * The fields an assistant may send. The API also takes what the person asked and the tool calls
     * tried, but through MCP a report describes the fault only, never the conversation.
     */
    private const array FIELDS = ['kind', 'severity', 'title', 'tool', 'observed', 'expected', 'proposed_fix', 'proposed_code', 'model'];

    public function handle(Request $request): Response
    {
        $request->setArguments($request->all(self::FIELDS));

        return $this->answerThroughApi($request);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'kind' => $schema->string()->enum(AgentFeedbackKindEnum::values())->description('bug: a tool failed or was wrong; missing_tool: no tool could do it; unclear_description: a description misled you; improvement: a suggestion.')->required(),
            'severity' => $schema->string()->enum(AgentFeedbackSeverityEnum::values())->description('blocks_task: could not finish; needs_workaround: finished another way; minor: finished with friction.')->required(),
            'title' => $schema->string()->description('One line, 200 characters max.')->required(),
            'tool' => $schema->string()->description('Tool concerned, or the missing one.'),
            'observed' => $schema->string()->description('What happened, with errors.')->required(),
            'expected' => $schema->string()->description('What should have happened.')->required(),
            'proposed_fix' => $schema->string()->description('Suggested fix.')->required(),
            'proposed_code' => $schema->string()->description('Code for the fix, if any.'),
            'model' => $schema->string()->description('Your model.'),
        ];
    }
}
