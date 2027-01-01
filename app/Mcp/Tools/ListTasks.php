<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\TaskLinkKindEnum;
use App\Enums\TaskStatusEnum;
use App\Helpers\TaskFilters;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('List the tasks of a vault, due soonest first, undated last. Filters combine.')]
#[IsReadOnly]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class ListTasks extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.tasks';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'vault' => ['required', 'string'],
        ]);

        $vault = $this->vault($request, $validated['vault']);

        return $this->answerThroughApi($request, $vault->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'vault' => $schema->string()->description('From list-vaults.')->required(),
            'status' => $schema->string()->enum(array_column(TaskStatusEnum::cases(), 'value')),
            'overdue' => $schema->boolean(),
            'blocked' => $schema->boolean(),
            'unassigned' => $schema->boolean(),
            'has_due_date' => $schema->boolean(),
            'link_type' => $schema->string()->enum(array_column(TaskLinkKindEnum::cases(), 'value'))->description('Linked to this kind of record.'),
            'link_id' => $schema->string()->description('With link_type: linked to this record.'),
            'contact' => $schema->string()->description('From list-contacts.'),
            'note' => $schema->string()->description('From list-knowledge.'),
            'assignee' => $schema->string()->description('User id, or me.'),
            'created_by' => $schema->string()->description('User id, or me.'),
            'completed_by' => $schema->string()->description('User id, or me.'),
            'due_on' => $schema->string()->description('YYYY-MM-DD.'),
            'due_before' => $schema->string()->description('YYYY-MM-DD.'),
            'due_after' => $schema->string()->description('YYYY-MM-DD.'),
            'completed_before' => $schema->string()->description('YYYY-MM-DD.'),
            'completed_after' => $schema->string()->description('YYYY-MM-DD.'),
            'reminder' => $schema->string()->description('Created by this reminder.'),
            'related_to' => $schema->string()->description('A task id.'),
            'search' => $schema->string()->description('Words of the title or description.'),
            'sort' => $schema->string()->enum([...TaskFilters::SORTS, ...array_map(fn (string $sort): string => "-{$sort}", TaskFilters::SORTS)])->description('- reverses.'),
            'page' => $schema->integer(),
            'per_page' => $schema->integer(),
        ];
    }
}
