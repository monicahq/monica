<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Enums;

use App\Enums\DefaultLocationEnum;
use App\Rules\SingleEmoji;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class DefaultLocationEnumTest extends TestCase
{
    #[Test]
    public function it_gives_every_location_an_emoji_the_location_form_accepts(): void
    {
        foreach (DefaultLocationEnum::cases() as $case) {
            $validator = Validator::make(['emoji' => $case->emoji()], ['emoji' => [new SingleEmoji]]);

            $this->assertTrue($validator->passes(), $case->label());
        }
    }
}
