<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\VaultColourEnum;
use App\Models\Section;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Add a new section (name) or an existing one (section_id) to a draft.')]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class AddTemplateSection extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.templates.versions.sections.create';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'template' => ['required', 'string'],
            'version' => ['required', 'integer', 'min:1'],
        ]);

        $template = $this->template($request, $validated['template']);
        $version = $this->version($template, (int) $validated['version']);

        return $this->answerThroughApi($request, $template->uuid, (string) $version->version_number);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'template' => $schema->string()->description('The id from list-templates.')->required(),
            'version' => $schema->integer()->description('Draft from create-template-draft.')->required(),
            'name' => $schema->string()->nullable()->description('Not with section_id.'),
            'icon' => $schema->string()->nullable()->enum(Section::ICONS)->description('Only with name.'),
            'colour' => $schema->string()->nullable()->enum(VaultColourEnum::values())->description('Only with name.'),
            'section_id' => $schema->string()->nullable()->description('The id of an existing section, from get-template-version. Not with name.'),
            'section_version_number' => $schema->integer()->nullable()->description('Only with section_id.'),
            'page_id' => $schema->string()->nullable()->description('The id from get-template-version. First page by default.'),
            'title_override' => $schema->string()->nullable()->description('Heading in this template.'),
            'is_collapsed_by_default' => $schema->boolean()->nullable()->description('Starts folded.'),
        ];
    }
}
