<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\ReminderAnswerEnum;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Record whether the user remembered a date of a task reminder. Final; only what the user said. The task is unchanged.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class AnswerTaskReminderOccurrence extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.tasks.reminderOccurrences.answer.update';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'vault' => ['required', 'string'],
            'task' => ['required', 'string'],
            'occurrence' => ['required', 'string'],
        ]);

        $vault = $this->vault($request, $validated['vault']);
        $task = $this->task($request, $vault, $validated['task']);
        $occurrence = $this->taskReminderOccurrence($task, $validated['occurrence']);

        return $this->answerThroughApi($request, $vault->uuid, $task->uuid, $occurrence->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'vault' => $schema->string()->description('From list-vaults.')->required(),
            'task' => $schema->string()->description('From list-tasks.')->required(),
            'occurrence' => $schema->string()->description('From list-vault-reminder-occurrences.')->required(),
            'answer' => $schema->string()->enum(ReminderAnswerEnum::values())->required(),
        ];
    }
}
