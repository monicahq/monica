<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;
use Override;

enum ContactSortEnum: string implements Translatable
{
    case Name = 'name';

    case Nickname = 'nickname';

    case LastSpoke = 'last-spoke';

    case Added = 'added';

    case LastViewed = 'last-viewed';

    public function label(): string
    {
        return match ($this) {
            self::Name => 'Name',
            self::Nickname => 'Nickname',
            self::LastSpoke => 'Last spoke',
            self::Added => 'Added',
            self::LastViewed => 'Last viewed',
        };
    }

    public function column(): string
    {
        return match ($this) {
            self::Name => 'sort_key',
            self::Nickname => 'nickname',
            self::LastSpoke => 'last_interaction_at',
            self::Added => 'created_at',
            self::LastViewed => 'last_consulted_at',
        };
    }

    public function canBeUnknown(): bool
    {
        return match ($this) {
            self::Nickname, self::LastSpoke, self::LastViewed => true,
            self::Name, self::Added => false,
        };
    }

    public function isChronological(): bool
    {
        return match ($this) {
            self::LastSpoke, self::Added, self::LastViewed => true,
            self::Name, self::Nickname => false,
        };
    }

    public static function fromValueOrName(?string $value): self
    {
        return self::tryFrom((string) $value) ?? self::Name;
    }

    /**
     * Whether the web contact list can be ordered by it. Its table names the
     * order with a column heading, and the last view has no column, so that
     * order is offered to applications only and is never kept as the list's.
     */
    public function isOfferedOnTheList(): bool
    {
        return $this !== self::LastViewed;
    }

    /** The order the web contact list shows for a value, Name when it cannot show it. */
    public static function forTheList(?string $value): self
    {
        $sort = self::fromValueOrName($value);

        return $sort->isOfferedOnTheList() ? $sort : self::Name;
    }

    /** @return list<string> */
    public static function listValues(): array
    {
        return array_values(array_map(
            fn (self $sort): string => $sort->value,
            array_filter(self::cases(), fn (self $sort): bool => $sort->isOfferedOnTheList()),
        ));
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /** @return list<string> */
    #[Override]
    public function translationKeys(): array
    {
        return [$this->label()];
    }
}
