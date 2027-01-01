<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Components;

use App\Enums\FieldTypeEnum;
use App\Models\Field;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestView;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class FieldRepetitionsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function removing_a_value_moves_the_focus_to_the_button_that_keeps_it(): void
    {
        $rendered = $this->render(Field::factory()->create(['type' => FieldTypeEnum::Repeater]));

        $rendered->assertSee('removed = true; $nextTick(() => requestAnimationFrame(() => $refs.keep.focus()))', escape: false);
        $rendered->assertSee('x-ref="keep"', escape: false);
    }

    #[Test]
    public function keeping_a_value_moves_the_focus_back_to_the_button_that_removes_it(): void
    {
        $rendered = $this->render(Field::factory()->create(['type' => FieldTypeEnum::Repeater]));

        $rendered->assertSee('removed = false; $nextTick(() => requestAnimationFrame(() => $refs.remove.focus()))', escape: false);
        $rendered->assertSee('x-ref="remove"', escape: false);
    }

    #[Test]
    public function the_button_that_keeps_a_value_is_described_by_what_happens_to_it(): void
    {
        $field = Field::factory()->create(['type' => FieldTypeEnum::Repeater]);

        $rendered = $this->render($field);

        foreach ([0, 1] as $index) {
            $rendered->assertSee('id="field-'.$field->id.'-'.$index.'-removed"', escape: false);
            $rendered->assertSee('aria-describedby="field-'.$field->id.'-'.$index.'-removed"', escape: false);
        }
    }

    #[Test]
    public function adding_the_last_value_moves_the_focus_to_the_line_that_replaces_the_button(): void
    {
        $rendered = $this->render(Field::factory()->create(['type' => FieldTypeEnum::Repeater]));

        $rendered->assertSee('if (shown >= 3) $nextTick(() => requestAnimationFrame(() => $refs.full.focus()))', escape: false);
        $rendered->assertSee('x-ref="full" tabindex="-1"', escape: false);
    }

    private function render(Field $field): TestView
    {
        return $this->blade(
            '<x-field-repetitions :field="$field" :rows="$rows" />',
            ['field' => $field->fresh(), 'rows' => [['id' => 1, 'fields' => []], ['id' => 2, 'fields' => []]]],
        );
    }
}
