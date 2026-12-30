<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Enums;

use App\Enums\TrashItemKindEnum;
use App\Models\GroupNote;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TrashItemKindEnumTest extends TestCase
{
    #[Test]
    public function it_finds_the_kind_of_a_record(): void
    {
        $this->assertSame(TrashItemKindEnum::GroupNote, TrashItemKindEnum::fromModel(new GroupNote));
    }

    #[Test]
    public function it_counts_items_in_a_phrase_that_varies_with_the_number(): void
    {
        $this->assertSame('1 person', TrashItemKindEnum::Contact->countPhrase(1));
        $this->assertSame('3 life events', TrashItemKindEnum::LifeEvent->countPhrase(3));
        $this->assertSame('2 people, 3 life events and 1 file', TrashItemKindEnum::countsPhrase(['group-file' => 1, 'contact' => 2, 'life-event' => 3]));
    }
}
