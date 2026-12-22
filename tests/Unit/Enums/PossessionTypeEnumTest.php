<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Enums;

use App\Enums\PossessionFieldKindEnum;
use App\Enums\PossessionTypeEnum;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class PossessionTypeEnumTest extends TestCase
{
    #[Test]
    public function it_never_hands_a_code_to_the_translators(): void
    {
        foreach (PossessionTypeEnum::cases() as $case) {
            $this->assertEquals([], array_intersect($case->translationKeys(), PossessionTypeEnum::codes()), $case->label());
        }
    }

    #[Test]
    public function it_names_each_translation_key_once(): void
    {
        foreach (PossessionTypeEnum::cases() as $case) {
            $keys = $case->translationKeys();

            $this->assertEquals(array_values(array_unique($keys)), $keys, $case->label());
        }
    }

    #[Test]
    public function every_option_is_either_translated_or_a_code(): void
    {
        foreach (PossessionTypeEnum::cases() as $case) {
            foreach ($case->blocks() as $block) {
                foreach ($block['fields'] as $field) {
                    foreach ($field['options'] as $option) {
                        $this->assertTrue(
                            in_array($option, $case->translationKeys(), true) || in_array($option, PossessionTypeEnum::codes(), true),
                            "{$case->label()}: {$option}",
                        );
                    }
                }
            }
        }
    }

    #[Test]
    public function a_field_named_for_a_year_holds_a_year(): void
    {
        $years = [];

        foreach (PossessionTypeEnum::cases() as $case) {
            foreach ($case->blocks() as $block) {
                foreach ($block['fields'] as $field) {
                    if (preg_match('/year|vintage/i', $field['name']) === 1) {
                        $years[] = $field['kind'];
                    }
                }
            }
        }

        $this->assertNotEmpty($years);
        $this->assertEquals([PossessionFieldKindEnum::Year], array_values(array_unique($years, SORT_REGULAR)));
    }

    #[Test]
    public function only_the_first_block_stands_alone_and_only_a_select_carries_options(): void
    {
        foreach (PossessionTypeEnum::cases() as $case) {
            foreach ($case->blocks() as $index => $block) {
                if ($block['name'] === null) {
                    $this->assertEquals(0, $index, $case->label());
                }

                foreach ($block['fields'] as $field) {
                    if ($field['kind'] !== PossessionFieldKindEnum::Select) {
                        $this->assertEquals([], $field['options'], "{$case->label()}: {$field['name']}");
                    }
                }
            }
        }
    }
}
