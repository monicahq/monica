<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;
use Override;

enum ApiKeyScopeEnum: string implements Translatable
{
    case SensitiveFields = 'sensitive-fields';
    case Administration = 'administration';

    public function label(): string
    {
        return match ($this) {
            self::SensitiveFields => 'Sensitive fields',
            self::Administration => 'Administration',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::SensitiveFields => 'Leave this off unless a device needs them. An address book on a phone can be read by the other applications on it.',
            self::Administration => 'Lets this key answer support requests for the whole instance. Only administrators can give it, and only a tool you trust should hold it.',
        };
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
        return [$this->label(), $this->description()];
    }
}
