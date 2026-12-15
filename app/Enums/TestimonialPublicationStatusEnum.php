<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;
use Override;

enum TestimonialPublicationStatusEnum: string implements Translatable
{
    case Unpublished = 'unpublished';
    case Published = 'published';
    case RemovalRequested = 'removal_requested';

    public function label(): string
    {
        return match ($this) {
            self::Unpublished => 'Not published',
            self::Published => 'Published',
            self::RemovalRequested => 'Removal requested',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Unpublished => 'neutral',
            self::Published => 'success',
            self::RemovalRequested => 'warning',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Unpublished => 'file',
            self::Published => 'link',
            self::RemovalRequested => 'bell',
        };
    }

    /** @return list<string> */
    #[Override]
    public function translationKeys(): array
    {
        return [$this->label()];
    }
}
