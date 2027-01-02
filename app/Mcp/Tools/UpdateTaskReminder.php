<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\ReminderCadenceEnum;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Change a reminder about a task. Unanswered future dates are replaced; answers stay.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld]
class UpdateTaskReminder extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.tasks.reminders.update';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'vault' => ['required', 'string'],
            'task' => ['required', 'string'],
            'reminder' => ['required', 'string'],
        ]);

        $vault = $this->vault($request, $validated['vault']);
        $task = $this->task($request, $vault, $validated['task']);
        $reminder = $this->taskReminder($task, $validated['reminder']);

        return $this->answerThroughApi($request, $vault->uuid, $task->uuid, $reminder->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'vault' => $schema->string()->description('From list-vaults.')->required(),
            'task' => $schema->string()->description('From list-tasks.')->required(),
            'reminder' => $schema->string()->description('From list-task-reminders.')->required(),
            'name' => $schema->string(),
            'starts_on' => $schema->string()->description('YYYY-MM-DD.'),
            'cadence' => $schema->string()->enum(ReminderCadenceEnum::values()),
            'interval' => $schema->integer()->description('1 to 99 (weekly with 2: fortnightly).'),
            'time' => $schema->string()->description('HH:MM, local.'),
            'timezone' => $schema->string()->description('Time zone.'),
            'recipients' => $schema->array()->items($schema->string())->description('User ids, replacing the current ones.'),
            'notifies_assignees' => $schema->boolean()->description("Also send to the task's assignees."),
        ];
    }
}
