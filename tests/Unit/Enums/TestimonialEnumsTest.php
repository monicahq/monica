<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Enums;

use App\Contracts\Translatable;
use App\Enums\TestimonialEventKindEnum;
use App\Enums\TestimonialModerationStatusEnum;
use App\Enums\TestimonialPublicationStatusEnum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TestimonialEnumsTest extends TestCase
{
    #[Test]
    public function it_gives_every_status_and_event_a_label_to_translate(): void
    {
        foreach ([...TestimonialModerationStatusEnum::cases(), ...TestimonialPublicationStatusEnum::cases(), ...TestimonialEventKindEnum::cases()] as $case) {
            $this->assertInstanceOf(Translatable::class, $case);
            $this->assertSame([$case->label()], $case->translationKeys());
            $this->assertNotSame('', $case->label());
        }
    }

    #[Test]
    public function it_tells_each_status_by_a_tone_and_a_glyph_as_well_as_a_word(): void
    {
        $this->assertSame('success', TestimonialModerationStatusEnum::Approved->tone());
        $this->assertSame('danger', TestimonialModerationStatusEnum::Rejected->tone());
        $this->assertSame('warning', TestimonialPublicationStatusEnum::RemovalRequested->tone());

        foreach ([...TestimonialModerationStatusEnum::cases(), ...TestimonialPublicationStatusEnum::cases()] as $case) {
            $this->assertNotSame('', $case->icon());
        }
    }
}
