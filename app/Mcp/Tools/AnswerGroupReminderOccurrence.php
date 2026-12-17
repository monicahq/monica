<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\ReminderAnswerEnum;
use App\Helpers\FlagState;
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

#[Description('Record the user\'s own answer for a group reminder date: remembered (from that day) or forgotten (from the day after). Final; only what the user said.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class AnswerGroupReminderOccurrence extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.groups.reminderOccurrences.answer.update';

    public function shouldRegister(Request $request): bool
    {
        $user = $request->user();

        return $user instanceof User && FlagState::isOn('groups', $user->account);
    }

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'vault' => ['required', 'string'],
            'group' => ['required', 'string'],
            'occurrence' => ['required', 'string'],
        ]);

        $vault = $this->vault($request, $validated['vault']);
        $group = $this->group($vault, $validated['group']);
        $occurrence = $this->groupReminderOccurrence($group, $validated['occurrence']);

        return $this->answerThroughApi($request, $vault->uuid, $group->uuid, $occurrence->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'vault' => $schema->string()->description('The id from list-vaults.')->required(),
            'group' => $schema->string()->description('The id from list-groups.')->required(),
            'occurrence' => $schema->string()->description('The id from list-group-reminder-occurrences.')->required(),
            'answer' => $schema->string()->enum(ReminderAnswerEnum::values())->description('The user\'s answer.')->required(),
        ];
    }
}
