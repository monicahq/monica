<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\VersionStatusEnum;
use App\Models\StructureVersion;
use App\Models\Template;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Where a filter looks and on whose behalf: the vault, the templates it was narrowed to (null for
 * every template, those added later included), the reader's calendar, and whether the reader may
 * reach sensitive fields, which an API key without that scope may not.
 */
class FilterScope
{
    /** @var Collection<int, Template>|null */
    private ?Collection $templatesOfKind = null;

    /** @var Collection<int, Template>|null */
    private ?Collection $templates = null;

    /** @var list<int>|null */
    private ?array $structureVersionIds = null;

    /** @param  list<string>|null  $templateUuids */
    public function __construct(
        public readonly User $user,
        public readonly Vault $vault,
        public readonly ?array $templateUuids = null,
        public readonly bool $reachesSensitiveFields = true,
    ) {}

    public function kind(): RecordKind
    {
        return RecordKind::forContacts($this->vault);
    }

    /**
     * Every contact template of the account, whichever the scope names.
     *
     * @return Collection<int, Template>
     */
    public function templatesOfKind(): Collection
    {
        return $this->templatesOfKind ??= $this->kind()->templates()->toBase();
    }

    /** @return Collection<int, Template> */
    public function templates(): Collection
    {
        if ($this->templates !== null) {
            return $this->templates;
        }

        $templates = $this->templatesOfKind();

        if ($this->templateUuids !== null) {
            $templates = $templates->filter(fn (Template $template): bool => in_array($template->uuid, $this->templateUuids, true));
        }

        return $this->templates = $templates->values();
    }

    /**
     * The templates the scope names that no longer exist in the account.
     *
     * @return list<string>
     */
    public function missingTemplateUuids(): array
    {
        if ($this->templateUuids === null) {
            return [];
        }

        $found = $this->templatesOfKind()->pluck('uuid')->all();

        return array_values(array_diff($this->templateUuids, $found));
    }

    /**
     * Published versions and retired versions still used by a contact in this vault.
     *
     * @return list<int>
     */
    public function structureVersionIds(): array
    {
        return $this->structureVersionIds ??= StructureVersion::query()
            ->whereIn('structure_id', $this->templates()->pluck('structure.id')->filter()->all())
            ->where(fn (Builder $versions) => $versions
                ->where('status', VersionStatusEnum::Published)
                ->orWhere(fn (Builder $retired) => $retired
                    ->where('status', VersionStatusEnum::Retired)
                    ->whereHas('contacts', fn (Builder $contacts) => $contacts->where('vault_id', $this->vault->id))))
            ->pluck('id')
            ->map(fn (mixed $id): int => (int) $id)
            ->all();
    }

    /** The reader's today, at midnight in their own timezone. */
    public function today(): CarbonImmutable
    {
        return CarbonImmutable::now($this->user->timezone ?: 'UTC')->startOfDay();
    }
}
