<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Models;

use App\Enums\ContactSortEnum;
use App\Enums\SortDirectionEnum;
use App\Enums\VaultColourEnum;
use App\Helpers\FilterDefinition;
use App\Helpers\FilterScope;
use App\Models\Concerns\HasUuids;
use App\Models\Concerns\ResolvesModelInVault;
use Carbon\CarbonImmutable;
use Database\Factories\SmartListFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Override;

/**
 * Class SmartList
 *
 * A saved description of who belongs, inside one vault: friends not called in
 * three months, everybody with a birthday this month. Nobody is added to it by
 * hand. Its members are computed from the definition every time the list is
 * read, so a contact enters and leaves it as their data and the date change.
 *
 * The definition is a tree of groups and conditions written with the
 * identifiers the API exposes. A reference that stops resolving stays in it,
 * and the condition holding it is reported as invalid rather than dropped.
 *
 * @property int $id
 * @property string $uuid
 * @property int $account_id
 * @property int $vault_id
 * @property string $name
 * @property string|null $description
 * @property string|null $icon
 * @property VaultColourEnum $colour
 * @property int $position
 * @property list<string>|null $template_ids
 * @property array<string, mixed> $definition
 * @property ContactSortEnum|null $sort
 * @property SortDirectionEnum|null $direction
 * @property list<int>|null $hidden_column_ids
 * @property CarbonImmutable $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read Account $account
 * @property-read Vault $vault
 */
#[RouteKey('uuid')]
#[Fillable([
    'account_id',
    'vault_id',
    'name',
    'description',
    'icon',
    'colour',
    'position',
    'template_ids',
    'definition',
    'sort',
    'direction',
    'hidden_column_ids',
])]
class SmartList extends Model
{
    /** @use HasFactory<SmartListFactory> */
    use HasFactory;

    use HasUuids;
    use ResolvesModelInVault;

    /**
     * The glyphs a list can be drawn with.
     *
     * @var list<string>
     */
    public const array ICONS = ['star', 'heart', 'gift', 'calendar', 'clock', 'place', 'people', 'organization', 'journal', 'info', 'tag', 'reminder'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'colour' => VaultColourEnum::class,
            'position' => 'integer',
            'template_ids' => 'array',
            'definition' => 'array',
            'sort' => ContactSortEnum::class,
            'direction' => SortDirectionEnum::class,
            'hidden_column_ids' => 'array',
        ];
    }

    /**
     * Get the account the list belongs to.
     *
     * @return BelongsTo<Account, $this>
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    /**
     * Get the vault whose contacts the list gathers.
     *
     * @return BelongsTo<Vault, $this>
     */
    public function vault(): BelongsTo
    {
        return $this->belongsTo(Vault::class);
    }

    /**
     * The definition of the list, read for somebody: today is theirs, and a sensitive field is
     * refused when they may not reach it.
     */
    public function definitionFor(User $user, bool $reachesSensitiveFields = true): FilterDefinition
    {
        return new FilterDefinition(
            tree: $this->definition,
            scope: new FilterScope(user: $user, vault: $this->vault, templateUuids: $this->template_ids, reachesSensitiveFields: $reachesSensitiveFields),
        );
    }
}
