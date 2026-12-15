<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

enum SnapshotReasonEnum: string
{
    case TemplateChange = 'template_change';
    case Merge = 'merge';
    case Manual = 'manual';
    case Import = 'import';
    case Restore = 'restore';
    case Api = 'api';

    public function isAutomatic(): bool
    {
        return in_array($this, [self::TemplateChange, self::Merge, self::Import, self::Restore], true);
    }
}
