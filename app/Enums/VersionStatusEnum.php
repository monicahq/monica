<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

enum VersionStatusEnum: string
{
    case Draft = 'draft';
    case Published = 'published';
    case Retired = 'retired';

    public function isEditable(): bool
    {
        return $this === self::Draft;
    }

    public function isOffered(): bool
    {
        return $this === self::Published;
    }
}
