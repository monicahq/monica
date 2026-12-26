<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Enums;

use App\Contracts\Translatable;
use PHPUnit\Framework\Attributes\Test;
use ReflectionEnum;
use Tests\TestCase;

final class TranslatableEnumsTest extends TestCase
{
    #[Test]
    public function every_enum_that_carries_words_for_a_screen_says_so(): void
    {
        foreach ($this->enums() as $enum) {
            $reflection = new ReflectionEnum($enum);

            if (! $reflection->hasMethod('label') && ! $reflection->hasMethod('description')) {
                continue;
            }

            $this->assertTrue(
                is_a($enum, Translatable::class, true),
                "{$enum} carries words for a screen but does not implement Translatable, so monica:localize will never find them.",
            );
        }
    }

    #[Test]
    public function every_case_gives_at_least_one_string_to_translate(): void
    {
        foreach ($this->enums() as $enum) {
            if (! is_a($enum, Translatable::class, true)) {
                continue;
            }

            foreach ($enum::cases() as $case) {
                $this->assertNotEmpty(
                    $case->translationKeys(),
                    "{$enum}::{$case->name} says it carries words for a screen but gives none.",
                );
            }
        }
    }

    #[Test]
    public function every_case_of_an_enum_with_a_label_names_itself(): void
    {
        foreach ($this->enums() as $enum) {
            if (! new ReflectionEnum($enum)->hasMethod('label')) {
                continue;
            }

            foreach ($enum::cases() as $case) {
                $this->assertNotEmpty(
                    $case->label(),
                    "{$enum}::{$case->name} has no label to show.",
                );
            }
        }
    }

    /** @return list<class-string<\UnitEnum>> */
    private function enums(): array
    {
        $enums = [];

        foreach (glob(app_path('Enums/*.php')) ?: [] as $file) {
            $enum = 'App\\Enums\\'.basename($file, '.php');

            if (enum_exists($enum)) {
                $enums[] = $enum;
            }
        }

        $this->assertNotEmpty($enums);

        return $enums;
    }
}
