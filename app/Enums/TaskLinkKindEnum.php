<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;
use App\Helpers\FlagState;
use App\Models\Account;
use App\Models\Contact;
use App\Models\Entity;
use App\Models\Group;
use App\Models\KnowledgeList;
use App\Models\KnowledgeNote;
use App\Models\LifeEvent;
use App\Models\Possession;
use App\Models\Vault;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Override;

/**
 * The kinds of record a task can be linked to. Adding a case is all a new kind takes: every one of
 * them lives in a vault and is addressed by a uuid.
 */
enum TaskLinkKindEnum: string implements Translatable
{
    case Contact = 'contact';

    case Entity = 'entity';

    case Group = 'group';

    case LifeEvent = 'life_event';

    case Possession = 'possession';

    case Note = 'note';

    case List = 'list';

    public function label(): string
    {
        return match ($this) {
            self::Contact => 'Person',
            self::Entity => 'Record',
            self::Group => 'Group',
            self::LifeEvent => 'Life event',
            self::Possession => 'Possession',
            self::Note => 'Note',
            self::List => 'List',
        };
    }

    /** @return class-string<Contact|Entity|Group|LifeEvent|Possession|KnowledgeNote|KnowledgeList> */
    public function model(): string
    {
        return match ($this) {
            self::Contact => Contact::class,
            self::Entity => Entity::class,
            self::Group => Group::class,
            self::LifeEvent => LifeEvent::class,
            self::Possession => Possession::class,
            self::Note => KnowledgeNote::class,
            self::List => KnowledgeList::class,
        };
    }

    public function morphClass(): string
    {
        return new ($this->model())()->getMorphClass();
    }

    public static function fromMorphClass(string $morphClass): ?self
    {
        return array_find(self::cases(), fn (self $kind): bool => $kind->morphClass() === $morphClass);
    }

    /** The record of this kind an identifier names in the vault, null when there is none to show. */
    public function find(Vault $vault, string $uuid): ?Model
    {
        if (! Str::isUuid($uuid)) {
            return null;
        }

        return $this->model()::query()->where('vault_id', $vault->id)->where('uuid', $uuid)->first();
    }

    /** Whether the account can see this kind at all, which a flag may withhold. */
    public function isAvailableFor(Account $account): bool
    {
        return match ($this) {
            self::Group => FlagState::isOn('groups', $account),
            default => true,
        };
    }

    /** @return list<self> */
    public static function availableFor(Account $account): array
    {
        return array_values(array_filter(self::cases(), fn (self $kind): bool => $kind->isAvailableFor($account)));
    }

    /** @return list<string> */
    #[Override]
    public function translationKeys(): array
    {
        return [$this->label()];
    }
}
