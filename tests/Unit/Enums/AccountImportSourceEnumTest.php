<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Enums;

use App\Enums\AccountImportSourceEnum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class AccountImportSourceEnumTest extends TestCase
{
    #[Test]
    public function it_knows_the_format_each_version_of_the_file_belongs_to(): void
    {
        $this->assertSame(AccountImportSourceEnum::MonicaFour, AccountImportSourceEnum::fromVersion('1.0-preview.1'));
        $this->assertSame(AccountImportSourceEnum::Monica, AccountImportSourceEnum::fromVersion('2.0-preview.1'));
    }

    #[Test]
    public function it_knows_no_format_for_a_version_it_cannot_read(): void
    {
        $this->assertNull(AccountImportSourceEnum::fromVersion('3.0'));
        $this->assertNull(AccountImportSourceEnum::fromVersion(null));
    }
}
