<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Enums;

use App\Enums\DefaultFieldEnum;
use App\Enums\ValueListEnum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class DefaultFieldEnumTest extends TestCase
{
    #[Test]
    public function it_names_a_list_for_every_field_whose_type_asks_for_one(): void
    {
        foreach (DefaultFieldEnum::cases() as $field) {
            if (! $field->type()->usesValueList() && ! $field->type()->usesALabelList()) {
                continue;
            }

            $this->assertInstanceOf(ValueListEnum::class, $field->valueList());
        }
    }
}
