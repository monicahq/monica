<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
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

#[Description('Choose whether a reminder creates a task each time it falls due, from now on, and for whom. Not for a reminder about a task.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class SetReminderTaskGeneration extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.reminders.taskGeneration.update';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'vault' => ['required', 'string'],
            'reminder' => ['required', 'string'],
        ]);

        $vault = $this->vault($request, $validated['vault']);
        $reminder = $this->vaultReminder($request, $vault, $validated['reminder']);

        return $this->answerThroughApi($request, $vault->uuid, $reminder->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'vault' => $schema->string()->description('From list-vaults.')->required(),
            'reminder' => $schema->string()->description('From list-vault-reminders.')->required(),
            'requires_action' => $schema->boolean()->required(),
            'assignees' => $schema->array()->items($schema->string())->description('User ids; nobody if left out.'),
        ];
    }
}
