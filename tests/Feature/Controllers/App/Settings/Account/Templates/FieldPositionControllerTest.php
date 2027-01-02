<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Settings\Account\Templates;

use App\Models\Field;
use App\Models\SectionVersion;
use App\Models\StructureVersion;
use App\Models\StructureVersionSection;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class FieldPositionControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_moves_a_field_up_its_section(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        [$template, $row] = $this->templateCarryingASection($user);
        $first = Field::factory()->create(['section_version_id' => $row->section_version_id, 'position' => 1]);
        $second = Field::factory()->create(['section_version_id' => $row->section_version_id, 'position' => 2]);

        $this->actingAs($user)->put(route('settings.fieldPosition.update', [$template, $row, $second]), ['position' => 1])
            ->assertRedirect();

        $this->assertEquals(1, $second->fresh()->position);
        $this->assertEquals(2, $first->fresh()->position);
    }

    #[Test]
    public function it_offers_buttons_to_move_a_field_and_returns_to_the_one_that_was_used(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        [$template, $row] = $this->templateCarryingASection($user);
        Field::factory()->create(['section_version_id' => $row->section_version_id, 'label' => 'Weight', 'position' => 1]);
        $colour = Field::factory()->create(['section_version_id' => $row->section_version_id, 'label' => 'Colour', 'position' => 2]);
        Field::factory()->create(['section_version_id' => $row->section_version_id, 'label' => 'Texture', 'position' => 3]);
        Field::factory()->create(['section_version_id' => $row->section_version_id, 'label' => 'Finish', 'position' => 4]);

        $this->actingAs($user)->get(route('settings.templateBuilder.index', $template))
            ->assertDontSee('aria-label="Move Weight up"', escape: false)
            ->assertSee('aria-label="Move Weight down"', escape: false)
            ->assertSee('aria-label="Move Finish up"', escape: false)
            ->assertDontSee('aria-label="Move Finish down"', escape: false)
            ->assertDontSee('x-autofocus', escape: false);

        foreach ([3 => 'Move Colour down', 4 => 'Move Colour up'] as $position => $label) {
            $response = $this->followingRedirects()
                ->put(route('settings.fieldPosition.update', [$template, $row, $colour]), ['position' => $position, 'direction' => 'down'])
                ->assertSee("“Colour” is moved to position {$position}.");

            preg_match_all('/<button[^>]*x-autofocus[^>]*>/', (string) $response->getContent(), $focused);
            $this->assertCount(1, $focused[0]);
            $this->assertStringContainsString("aria-label=\"{$label}\"", $focused[0][0]);
        }
    }

    #[Test]
    public function it_refuses_a_position_that_is_not_a_number(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        [$template, $row] = $this->templateCarryingASection($user);
        $field = Field::factory()->create(['section_version_id' => $row->section_version_id]);

        $this->actingAs($user)->put(route('settings.fieldPosition.update', [$template, $row, $field]), ['position' => 'first'])
            ->assertSessionHasErrors('position');
    }

    #[Test]
    public function it_refuses_a_field_that_is_not_in_the_section(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        [$template, $row] = $this->templateCarryingASection($user);
        $elsewhere = Field::factory()->create(['account_id' => $user->account_id]);

        $this->actingAs($user)->put(route('settings.fieldPosition.update', [$template, $row, $elsewhere]), ['position' => 1])
            ->assertNotFound();
    }

    /** @return array{0: Template, 1: StructureVersionSection} */
    private function templateCarryingASection(User $user): array
    {
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        $version = StructureVersion::factory()->create(['structure_id' => $template->structure->id]);
        $sectionVersion = SectionVersion::factory()->used(1)->create(['account_id' => $user->account_id]);
        $row = StructureVersionSection::factory()->create([
            'structure_version_id' => $version->id,
            'section_version_id' => $sectionVersion->id,
        ]);

        return [$template, $row];
    }
}
