<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\FieldTypeEnum;
use App\Models\Field;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Which field a condition means, across every version of its section: the section, the key of the
 * repeater holding it if any, its own key and its type. A renamed field keeps all four, so the
 * condition follows it. A field whose type changed is another field, and so is one with the same
 * label in another section.
 */
class FieldIdentity
{
    public function __construct(
        public readonly string $section,
        public readonly ?string $parent,
        public readonly string $key,
        public readonly FieldTypeEnum $type,
    ) {}

    /** The identity written in a definition, or null when it is not one. */
    public static function fromArray(mixed $value): ?self
    {
        if (! is_array($value)) {
            return null;
        }

        $section = $value['section'] ?? null;
        $parent = $value['parent'] ?? null;
        $key = $value['key'] ?? null;
        $type = is_string($value['type'] ?? null) ? FieldTypeEnum::tryFrom($value['type']) : null;

        if (! is_string($section) || ! is_string($key) || ! $type instanceof FieldTypeEnum) {
            return null;
        }

        if ($parent !== null && ! is_string($parent)) {
            return null;
        }

        return new self(section: $section, parent: $parent, key: $key, type: $type);
    }

    /** The identity of a field, its section version, section and parent loaded or not. */
    public static function of(Field $field): self
    {
        $sectionVersion = $field->sectionVersion;
        $section = $sectionVersion->relationLoaded('section') ? $sectionVersion->section : null;

        return new self(
            section: (string) ($section->uuid ?? $sectionVersion->section()->withTrashed()->value('uuid')),
            parent: $field->parent?->key,
            key: $field->key,
            type: $field->type,
        );
    }

    /** @return array{section: string, parent: string|null, key: string, type: string} */
    public function toArray(): array
    {
        return [
            'section' => $this->section,
            'parent' => $this->parent,
            'key' => $this->key,
            'type' => $this->type->value,
        ];
    }

    public function name(): string
    {
        return "{$this->section}:{$this->parent}:{$this->key}:{$this->type->value}";
    }

    /**
     * The fields carrying the identity in the versions of the scope, and those versions. A contact
     * on one of the versions has the field; a contact on any other version does not.
     *
     * @return array{fields: Collection<int, Field>, versionIds: list<int>}
     */
    public function resolveIn(FilterScope $scope): array
    {
        $placements = $this->matchingFields($scope)
            ->join('structure_version_sections', 'structure_version_sections.section_version_id', '=', 'fields.section_version_id')
            ->whereIn('structure_version_sections.structure_version_id', $scope->structureVersionIds())
            ->get(['fields.id as field_id', 'structure_version_sections.structure_version_id as version_id']);

        $fields = Field::query()
            ->whereIn('id', $placements->pluck('field_id')->unique()->all())
            ->with(['sectionVersion', 'parent'])
            ->get();

        return [
            'fields' => $fields,
            'versionIds' => $placements->pluck('version_id')->map(fn (mixed $id): int => (int) $id)->unique()->values()->all(),
        ];
    }

    /** A saved comparison may still contain private text after its last placement disappears. */
    public function wasSensitive(FilterScope $scope): bool
    {
        return $this->matchingFields($scope)
            ->where(fn (Builder $field): Builder => $field->where('fields.is_sensitive', true)->orWhere('parents.is_sensitive', true))
            ->exists();
    }

    private function matchingFields(FilterScope $scope): Builder
    {
        return DB::table('fields')
            ->join('section_versions', 'section_versions.id', '=', 'fields.section_version_id')
            ->join('sections', 'sections.id', '=', 'section_versions.section_id')
            ->leftJoin('fields as parents', 'parents.id', '=', 'fields.parent_field_id')
            ->where('fields.account_id', $scope->vault->account_id)
            ->where('sections.uuid', $this->section)
            ->where('fields.key', $this->key)
            ->where('fields.type', $this->type->value)
            ->when(
                $this->parent === null,
                fn ($query) => $query->whereNull('fields.parent_field_id'),
                fn ($query) => $query->where('parents.key', $this->parent),
            );
    }
}
