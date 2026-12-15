<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

enum MarketplaceListingStatusEnum: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case Published = 'published';
    case Rejected = 'rejected';
    case Withdrawn = 'withdrawn';

    public function isPublic(): bool
    {
        return $this === self::Published;
    }

    public function awaitsModeration(): bool
    {
        return $this === self::Submitted;
    }
}
