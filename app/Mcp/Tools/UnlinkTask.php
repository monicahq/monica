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

#[Description('Remove a link from a task. The record stays.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class UnlinkTask extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.tasks.links.destroy';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'vault' => ['required', 'string'],
            'task' => ['required', 'string'],
        ]);

        $vault = $this->vault($request, $validated['vault']);
        $task = $this->task($request, $vault, $validated['task']);
        $named = $request->validate(['link' => ['required', 'uuid']]);

        $answer = $this->answerThroughApi($request, $vault->uuid, $task->uuid, $named['link']);

        if ($answer->isError()) {
            return $answer;
        }

        return Response::text(__('The link is removed.'));
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'vault' => $schema->string()->description('From list-vaults.')->required(),
            'task' => $schema->string()->description('From list-tasks.')->required(),
            'link' => $schema->string()->description('Link id, from get-task.')->required(),
        ];
    }
}
