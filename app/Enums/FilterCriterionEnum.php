<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;
use Override;

/**
 * What a condition asks about. Every template field is one criterion, `field`, named by its identity.
 */
enum FilterCriterionEnum: string implements Translatable
{
    case Name = 'name';

    case Template = 'template';

    case Favourite = 'favourite';

    case Partial = 'partial';

    case Created = 'created';

    case Modified = 'modified';

    case LastInTouch = 'last_in_touch';

    case ProfilePicture = 'profile_picture';

    case Field = 'field';

    case Group = 'group';

    case Category = 'category';

    case Relationship = 'relationship';

    case LifeEvent = 'life_event';

    case LastLifeEvent = 'last_life_event';

    public function label(): string
    {
        return match ($this) {
            self::Name => 'Name',
            self::Template => 'Template',
            self::Favourite => 'Favourite',
            self::Partial => 'Partial contact',
            self::Created => 'Creation date',
            self::Modified => 'Last modification',
            self::LastInTouch => 'Last in touch',
            self::ProfilePicture => 'Profile picture',
            self::Field => 'Template field',
            self::Group => 'Groups',
            self::Category => 'Contact categories',
            self::Relationship => 'Relationships',
            self::LifeEvent => 'Life events',
            self::LastLifeEvent => 'Last life event',
        };
    }

    /** @return list<string> */
    #[Override]
    public function translationKeys(): array
    {
        return [$this->label()];
    }
}
