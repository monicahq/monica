<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Fixtures\Helpers;

use App\Enums\VersionStatusEnum;
use App\Helpers\FieldIdentity;
use App\Helpers\FilterDefinition;
use App\Helpers\FilterQuery;
use App\Helpers\FilterScope;
use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\Section;
use App\Models\SectionVersion;
use App\Models\StructureVersion;
use App\Models\StructureVersionSection;
use App\Models\Template;
use App\Models\User;
use App\Models\Vault;

trait BuildsVersionedTemplates
{
    protected function templateFor(User $user, string $name): Template
    {
        return Template::factory()->create(['account_id' => $user->account_id, 'name' => $name]);
    }

    protected function sectionFor(User $user, string $name): Section
    {
        return Section::factory()->create(['account_id' => $user->account_id, 'name' => $name]);
    }

    /** @param  list<array<string, mixed>>  $fields */
    protected function sectionVersionOf(Section $section, array $fields, int $number = 1): SectionVersion
    {
        $sectionVersion = SectionVersion::factory()->create([
            'section_id' => $section->id,
            'version_number' => $number,
        ]);
        $created = [];

        foreach ($fields as $position => $attributes) {
            $parent = $attributes['parent'] ?? null;
            unset($attributes['parent']);

            $field = Field::factory()->create([
                'section_version_id' => $sectionVersion->id,
                'position' => $position + 1,
                'parent_field_id' => $parent === null ? null : $created[$parent]->id,
                ...$attributes,
            ]);
            $created[$field->key] = $field;
        }

        $sectionVersion->update(['status' => VersionStatusEnum::Published, 'published_at' => now()]);

        return $sectionVersion->load('fields');
    }

    /** @param  list<SectionVersion>  $sectionVersions */
    protected function versionOf(Template $template, array $sectionVersions, VersionStatusEnum $status = VersionStatusEnum::Published, int $number = 1): StructureVersion
    {
        $version = StructureVersion::factory()->create([
            'structure_id' => $template->structure->id,
            'version_number' => $number,
        ]);

        foreach ($sectionVersions as $position => $sectionVersion) {
            StructureVersionSection::factory()->create([
                'structure_version_id' => $version->id,
                'section_version_id' => $sectionVersion->id,
                'position' => $position + 1,
            ]);
        }

        $version->update(['status' => $status, 'published_at' => $status === VersionStatusEnum::Draft ? null : now()]);

        if ($status === VersionStatusEnum::Published) {
            $template->structure->update(['published_version_id' => $version->id]);
        }

        return $version;
    }

    /** @param  array<string, mixed>  $attributes */
    protected function contactOn(Vault $vault, StructureVersion $version, string $firstName, array $attributes = []): Contact
    {
        return Contact::factory()->create([
            'account_id' => $vault->account_id,
            'vault_id' => $vault->id,
            'structure_version_id' => $version->id,
            'first_name' => $firstName,
            'last_name' => 'Scott',
            ...$attributes,
        ]);
    }

    /** @param  array<string, mixed>  $columns */
    protected function valueOf(Contact $contact, Field $field, array $columns): FieldValue
    {
        return FieldValue::factory()->create([
            'valuable_type' => $contact->getMorphClass(),
            'valuable_id' => $contact->id,
            'field_id' => $field->id,
            'value_string' => null,
            ...$columns,
        ]);
    }

    /**
     * @param  array<string, mixed>  $parameters
     * @return array<string, mixed>
     */
    protected function fieldCondition(Field $field, string $operator, mixed $value = null, array $parameters = []): array
    {
        return [
            'criterion' => 'field',
            'operator' => $operator,
            'value' => $value,
            'fields' => [FieldIdentity::of($field)->toArray()],
            'parameters' => $parameters,
        ];
    }

    /**
     * @param  array<string, mixed>  $tree
     * @return list<string>
     */
    protected function namesMatching(User $user, Vault $vault, array $tree): array
    {
        $definition = new FilterDefinition(tree: $tree, scope: new FilterScope(user: $user, vault: $vault));

        $this->assertSame([], $definition->issues());

        return new FilterQuery(definition: $definition)->contacts()
            ->orderBy('first_name')
            ->pluck('first_name')
            ->all();
    }
}
