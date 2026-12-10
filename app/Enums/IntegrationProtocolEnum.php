<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;
use Override;

enum IntegrationProtocolEnum: string implements Translatable
{
    case Mcp = 'mcp';
    case Rest = 'rest';
    case Dav = 'dav';

    public function label(): string
    {
        return match ($this) {
            self::Mcp => 'MCP',
            self::Rest => 'REST API',
            self::Dav => 'CardDAV',
        };
    }

    /** @return list<string> */
    #[Override]
    public function translationKeys(): array
    {
        return [$this->label()];
    }
}
