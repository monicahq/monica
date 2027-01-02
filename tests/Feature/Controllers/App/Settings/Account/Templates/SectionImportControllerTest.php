<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Settings\Account\Templates;

use App\Enums\FieldTypeEnum;
use App\Enums\VersionStatusEnum;
use App\Helpers\StructureFile;
use App\Models\Field;
use App\Models\Section;
use App\Models\SectionVersion;
use App\Models\StructureVersion;
use App\Models\StructureVersionPage;
use App\Models\StructureVersionSection;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SectionImportControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_shows_the_box_a_section_file_is_pasted_into(): void
    {
        $user = User::factory()->create();
        [$template, $page] = $this->draft($user);

        $this->actingAs($user)->get(route('settings.sectionImport.new', [$template, $page]))
            ->assertStatus(200);
    }

    #[Test]
    public function it_imports_the_section_onto_the_page(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $file = $this->exportedSection($user);
        [$template, $page] = $this->draft($user);

        $response = $this->actingAs($user)->post(route('settings.sectionImport.create', [$template, $page]), ['file' => $file]);

        $response->assertRedirect(route('settings.templateBuilder.index', ['template' => $template, 'page' => $page->key]));
        $response->assertSessionHas('status');

        $this->assertEquals(1, StructureVersionSection::query()->where('structure_version_page_id', $page->id)->count());
    }

    #[Test]
    public function it_imports_the_section_wearing_the_mark_it_was_exported_with(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $file = $this->exportedSection($user);
        [$template, $page] = $this->draft($user);

        $this->actingAs($user)->post(route('settings.sectionImport.create', [$template, $page]), ['file' => $file])
            ->assertRedirect();

        $copy = StructureVersionSection::query()
            ->where('structure_version_page_id', $page->id)
            ->sole()
            ->sectionVersion
            ->section;

        $this->assertEquals('health', $copy->icon);
        $this->assertEquals('#4f8a49', $copy->colour);
    }

    #[Test]
    public function it_refuses_a_file_that_does_not_read_and_writes_nothing(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        [$template, $page] = $this->draft($user);
        $sections = Section::query()->count();

        $response = $this->actingAs($user)->post(route('settings.sectionImport.create', [$template, $page]), ['file' => 'Michael Scott']);

        $response->assertRedirect(route('settings.sectionImport.new', [$template, $page]));
        $response->assertSessionHasErrors('file');

        $this->assertEquals($sections, Section::query()->count());
    }

    #[Test]
    public function it_refuses_a_published_version(): void
    {
        $user = User::factory()->create();
        $template = $this->publishedTemplate($user);
        $page = $template->publishedVersion->pages()->firstOrFail();

        $this->actingAs($user)->get(route('settings.sectionImport.new', [$template, $page]))->assertNotFound();
    }

    private function exportedSection(User $user, bool $marked = true): string
    {
        $template = $this->publishedTemplate($user, $marked);

        return StructureFile::encode(StructureFile::ofSection($template->publishedVersion->assembly->first()));
    }

    /** @return array{Template, StructureVersionPage} */
    private function draft(User $user): array
    {
        $template = Template::factory()->create(['account_id' => $user->account_id]);

        $version = StructureVersion::factory()->create([
            'account_id' => $user->account_id,
            'structure_id' => $template->structure->id,
        ]);

        return [$template, $version->pages()->firstOrFail()];
    }

    private function publishedTemplate(User $user, bool $marked = true): Template
    {
        $template = Template::factory()->create([
            'account_id' => $user->account_id,
            'name' => 'Dunder Mifflin contact',
        ]);

        $version = StructureVersion::factory()->create([
            'account_id' => $user->account_id,
            'structure_id' => $template->structure->id,
        ]);

        $section = Section::factory()->create([
            'account_id' => $user->account_id,
            'name' => 'Personal details',
            'icon' => $marked ? 'health' : null,
            'colour' => $marked ? '#4f8a49' : null,
        ]);

        $sectionVersion = SectionVersion::factory()->create([
            'account_id' => $user->account_id,
            'section_id' => $section->id,
        ]);

        Field::factory()->create([
            'section_version_id' => $sectionVersion->id,
            'type' => FieldTypeEnum::Text,
            'key' => 'nickname',
            'label' => 'Nickname',
        ]);

        StructureVersionSection::factory()->create([
            'account_id' => $user->account_id,
            'structure_version_id' => $version->id,
            'structure_version_page_id' => $version->pages()->firstOrFail()->id,
            'section_version_id' => $sectionVersion->id,
        ]);

        $sectionVersion->status = VersionStatusEnum::Published;
        $sectionVersion->published_at = now();
        $sectionVersion->save();

        $section->published_version_id = $sectionVersion->id;
        $section->save();

        $version->status = VersionStatusEnum::Published;
        $version->published_at = now();
        $version->save();

        $template->structure->update(['published_version_id' => $version->id]);

        return $template->fresh();
    }
}
