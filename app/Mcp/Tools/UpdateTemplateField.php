<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\RepetitionOrderEnum;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Change a field of a section in a draft.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class UpdateTemplateField extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.templates.versions.sections.fields.update';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'template' => ['required', 'string'],
            'version' => ['required', 'integer', 'min:1'],
            'section' => ['required', 'string'],
            'field' => ['required', 'string'],
        ]);

        $template = $this->template($request, $validated['template']);
        $version = $this->version($template, (int) $validated['version']);
        $row = $this->section($version, $validated['section']);
        $field = $this->field($row->sectionVersion, $validated['field']);

        return $this->answerThroughApi($request, $template->uuid, (string) $version->version_number, (string) $row->id, (string) $field->id);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'template' => $schema->string()->description('The id from list-templates.')->required(),
            'version' => $schema->integer()->description('Draft from create-template-draft.')->required(),
            'section' => $schema->string()->description('The id from get-template-version.')->required(),
            'field' => $schema->string()->description('The id from get-template-version.')->required(),
            'label' => $schema->string()->description('Label on screen.'),
            'help_text' => $schema->string()->nullable()->description('Shown under the field.'),
            'placeholder' => $schema->string()->nullable()->description('Placeholder text.'),
            'is_required' => $schema->boolean()->description('Required to save.'),
            'is_sensitive' => $schema->boolean()->description('Hidden until asked for.'),
            'is_highlighted' => $schema->boolean()->description('Shown atop the record.'),
            'is_unique' => $schema->boolean()->description('Values must be unique.'),
            'is_identifying' => $schema->boolean()->description('Helps tell records apart.'),
            'value_list_id' => $schema->integer()->nullable()->description('The id from list-value-lists, for choices.'),
            'default_value' => $schema->object()->nullable()->description('Starting value.'),
            'options' => $schema->object()->nullable()->description('Type settings, e.g. file kinds.'),
            'validation' => $schema->object()->nullable()->description('Limits, e.g. min or max.'),
            'repeat_min' => $schema->integer()->nullable()->description('Minimum repeats.'),
            'repeat_max' => $schema->integer()->nullable()->description('Maximum repeats.'),
            'repetition_order' => $schema->string()->nullable()->enum(RepetitionOrderEnum::values())->description('Order of repeated values.'),
        ];
    }
}
