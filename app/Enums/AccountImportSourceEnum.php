<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Actions\ReadMonicaFile;
use App\Actions\ReadMonicaFourFile;
use App\Contracts\SourceFormatVisitor;
use App\Contracts\Translatable;
use Override;

enum AccountImportSourceEnum: string implements Translatable
{
    case MonicaFour = 'monica_4';
    case Monica = 'monica';
    case VCard = 'vcard';

    public static function fromVersion(mixed $version): ?self
    {
        return match ($version) {
            ReadMonicaFourFile::VERSION => self::MonicaFour,
            ReadMonicaFile::VERSION => self::Monica,
            default => null,
        };
    }

    public function accept(SourceFormatVisitor $visitor): void
    {
        match ($this) {
            self::Monica => $visitor->visitMonica(),
            self::MonicaFour => $visitor->visitMonicaFour(),
            self::VCard => $visitor->visitVCard(),
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::MonicaFour => 'Monica 4',
            self::Monica => 'Monica',
            self::VCard => 'vCard',
        };
    }

    /** @return list<string> */
    #[Override]
    public function translationKeys(): array
    {
        return [$this->label()];
    }
}
