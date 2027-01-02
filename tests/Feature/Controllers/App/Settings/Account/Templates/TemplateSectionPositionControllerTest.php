<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Settings\Account\Templates;

use App\Enums\VersionStatusEnum;
use App\Models\StructureVersion;
use App\Models\StructureVersionSection;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TemplateSectionPositionControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_moves_a_section_up_the_template(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        $version = StructureVersion::factory()->create(['structure_id' => $template->structure->id]);
        $first = StructureVersionSection::factory()->create(['structure_version_id' => $version->id, 'position' => 1]);
        $second = StructureVersionSection::factory()->create(['structure_version_id' => $version->id, 'position' => 2]);

        $this->actingAs($user)->put(route('settings.templateSectionPosition.update', [$template, $second]), ['position' => 1])
            ->assertRedirect();

        $this->assertEquals(1, $second->fresh()->position);
        $this->assertEquals(2, $first->fresh()->position);
    }

    #[Test]
    public function it_offers_buttons_to_move_a_section_and_returns_to_the_one_that_was_used(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        $version = StructureVersion::factory()->create(['structure_id' => $template->structure->id]);
        $paper = StructureVersionSection::factory()->create(['structure_version_id' => $version->id, 'title_override' => 'Paper', 'position' => 1]);
        StructureVersionSection::factory()->create(['structure_version_id' => $version->id, 'title_override' => 'Ink', 'position' => 2]);
        StructureVersionSection::factory()->create(['structure_version_id' => $version->id, 'title_override' => 'Toner', 'position' => 3]);

        $this->actingAs($user)->get(route('settings.templateBuilder.index', $template))
            ->assertDontSee('aria-label="Move Paper up"', escape: false)
            ->assertSee('aria-label="Move Paper down"', escape: false)
            ->assertSee('aria-label="Move Toner up"', escape: false)
            ->assertDontSee('aria-label="Move Toner down"', escape: false)
            ->assertDontSee('x-autofocus', escape: false);

        foreach ([2 => 'Move Paper down', 3 => 'Move Paper up'] as $position => $label) {
            $response = $this->followingRedirects()
                ->put(route('settings.templateSectionPosition.update', [$template, $paper]), ['position' => $position, 'direction' => 'down'])
                ->assertSee("“Paper” is moved to position {$position}.");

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
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        $version = StructureVersion::factory()->create(['structure_id' => $template->structure->id]);
        $row = StructureVersionSection::factory()->create(['structure_version_id' => $version->id]);

        $this->actingAs($user)->put(route('settings.templateSectionPosition.update', [$template, $row]), ['position' => 'first'])
            ->assertSessionHasErrors('position');
    }

    #[Test]
    public function it_explains_why_a_published_version_cannot_be_reordered(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        $version = StructureVersion::factory()->create(['structure_id' => $template->structure->id]);
        $row = StructureVersionSection::factory()->create(['structure_version_id' => $version->id, 'position' => 1]);
        StructureVersionSection::factory()->create(['structure_version_id' => $version->id, 'position' => 2]);
        $version->update(['status' => VersionStatusEnum::Published, 'published_at' => now()]);

        $this->actingAs($user)->put(route('settings.templateSectionPosition.update', [$template, $row->fresh()]), ['position' => 2])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertEquals(1, $row->fresh()->position);
    }
}
