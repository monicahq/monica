<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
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

#[Description('Move every non-archived record of a template onto another template or its own published version. Unmatched values are set aside, not deleted, and their reminders pause. Runs in the background (see get-template-change). Run preview-template-change first; show the person.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class ChangeTemplateOfRecords extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.recordKinds.templateChanges.create';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'vault' => ['required', 'string'],
            'record_kind' => ['required', 'string'],
            'from' => ['required', 'string'],
            'to' => ['required', 'string'],
        ]);

        $vault = $this->vault($request, $validated['vault']);
        $recordKind = $this->recordKind($request, $validated['record_kind']);
        $this->template($request, $validated['from']);
        $this->template($request, $validated['to']);

        return $this->answerThroughApi($request, $vault->uuid, $recordKind);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'vault' => $schema->string()->description('The id from list-vaults.')->required(),
            'record_kind' => $schema->string()->description('`contacts` or an id from list-entity-types.')->required(),
            'from' => $schema->string()->description('The id from get-record-statistics.')->required(),
            'version' => $schema->integer()->nullable()->description('Only records on this source version.'),
            'to' => $schema->string()->description('The id from get-record-statistics.')->required(),
        ];
    }
}
