<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\DuplicateTemplate;
use App\Enums\UserActionEnum;
use App\Enums\VersionStatusEnum;
use App\Jobs\LogUserAction;
use App\Models\SectionVersion;
use App\Models\StructureVersion;
use App\Models\StructureVersionPage;
use App\Models\StructureVersionSection;
use App\Models\Template;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class DuplicateTemplateTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_copies_a_template(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id, 'name' => 'Contact']);
        StructureVersion::factory()->published()->create(['structure_id' => $template->structure->id]);

        $copy = new DuplicateTemplate(user: $user, template: $template)->execute();

        $this->assertEquals('Copy of Contact', $copy->name);
        $this->assertEquals('copy-of-contact', $copy->slug);
        $this->assertEquals($template->applies_to, $copy->applies_to);
        $this->assertFalse($copy->is_system);

        Queue::assertPushedOn('low', LogUserAction::class, function (LogUserAction $job): bool {
            return $job->action === UserActionEnum::TemplateDuplication
                && $job->parameters === ['source' => 'Contact', 'name' => 'Copy of Contact'];
        });
    }

    #[Test]
    public function it_takes_the_name_and_the_slug_it_is_given(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        StructureVersion::factory()->published()->create(['structure_id' => $template->structure->id]);

        $copy = new DuplicateTemplate(
            user: $user,
            template: $template,
            name: 'Contact, mine',
            slug: 'contact-mine',
        )->execute();

        $this->assertEquals('Contact, mine', $copy->name);
        $this->assertEquals('contact-mine', $copy->slug);
    }

    #[Test]
    public function it_derives_the_slug_from_the_name_it_is_given(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        StructureVersion::factory()->published()->create(['structure_id' => $template->structure->id]);

        $copy = new DuplicateTemplate(
            user: $user,
            template: $template,
            name: 'Scranton branch',
        )->execute();

        $this->assertEquals('scranton-branch', $copy->slug);
    }

    #[Test]
    public function it_copies_a_supplied_template_into_an_ordinary_one(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->supplied()->create(['account_id' => $user->account_id]);
        StructureVersion::factory()->published()->create(['structure_id' => $template->structure->id]);

        $copy = new DuplicateTemplate(user: $user, template: $template)->execute();

        $this->assertFalse($copy->is_system);
        $this->assertNull($copy->name_translation_key);
    }

    #[Test]
    public function it_leaves_the_copy_as_an_unpublished_draft(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        StructureVersion::factory()->published()->create(['structure_id' => $template->structure->id]);

        $copy = new DuplicateTemplate(user: $user, template: $template)->execute();
        $version = $copy->versions()->first();

        $this->assertNull($copy->structure->published_version_id);
        $this->assertEquals(1, $version->version_number);
        $this->assertSame(VersionStatusEnum::Draft, $version->status);
        $this->assertNull($version->previous_version_id);
    }

    #[Test]
    public function it_carries_the_same_sections_rather_than_copies_of_them(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        $version = StructureVersion::factory()->create(['structure_id' => $template->structure->id]);
        $sectionVersion = SectionVersion::factory()->published()->create(['account_id' => $user->account_id]);
        StructureVersionSection::factory()->create([
            'structure_version_id' => $version->id,
            'section_version_id' => $sectionVersion->id,
            'title_override' => 'Where they live',
        ]);

        $before = $sectionVersion->usage_count;

        $copy = new DuplicateTemplate(user: $user, template: $template)->execute();
        $row = $copy->versions()->first()->assembly()->first();

        $this->assertEquals($sectionVersion->id, $row->section_version_id);
        $this->assertEquals('Where they live', $row->title_override);
        $this->assertEquals($before + 1, $sectionVersion->fresh()->usage_count);
    }

    #[Test]
    public function it_counts_the_sections_it_carries_in_as_many_updates_whatever_their_number(): void
    {
        Queue::fake();

        $this->assertSame(
            $this->usageCountUpdatesWhenCopying(sections: 2),
            $this->usageCountUpdatesWhenCopying(sections: 6),
        );
    }

    #[Test]
    public function it_gives_the_copy_pages_of_its_own(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        $version = StructureVersion::factory()->create(['structure_id' => $template->structure->id]);
        $health = StructureVersionPage::factory()->create([
            'structure_version_id' => $version->id,
            'key' => 'health',
            'label' => 'Health',
            'position' => 2,
        ]);
        StructureVersionSection::factory()->create([
            'structure_version_id' => $version->id,
            'structure_version_page_id' => $health->id,
        ]);

        $copy = new DuplicateTemplate(user: $user, template: $template)->execute();
        $copied = $copy->versions()->sole();
        $pages = $copied->pages;

        $this->assertCount(2, $pages);
        $this->assertEquals(['general', 'health'], $pages->pluck('key')->all());
        $this->assertNotEquals($health->id, $pages->last()->id);
        $this->assertEquals($pages->last()->id, $copied->assembly()->sole()->structure_version_page_id);
    }

    #[Test]
    public function it_copies_the_published_version_rather_than_the_newest_draft(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id]);

        $published = StructureVersion::factory()->create(['structure_id' => $template->structure->id]);
        $sectionVersion = SectionVersion::factory()->published()->create(['account_id' => $user->account_id]);
        StructureVersionSection::factory()->create([
            'structure_version_id' => $published->id,
            'section_version_id' => $sectionVersion->id,
        ]);
        $published->update(['status' => VersionStatusEnum::Published, 'published_at' => now()]);
        $template->structure->update(['published_version_id' => $published->id]);

        StructureVersion::factory()->create(['structure_id' => $template->structure->id, 'version_number' => 2]);

        $copy = new DuplicateTemplate(user: $user, template: $template->fresh())->execute();

        $this->assertEquals(1, $copy->versions()->first()->assembly()->count());
    }

    #[Test]
    public function it_refuses_a_template_from_another_account(): void
    {
        Queue::fake();

        $michael = User::factory()->create();
        $template = Template::factory()->create();

        $this->expectException(ModelNotFoundException::class);

        new DuplicateTemplate(user: $michael, template: $template)->execute();
    }

    private function usageCountUpdatesWhenCopying(int $sections): int
    {
        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        $version = StructureVersion::factory()->create(['structure_id' => $template->structure->id]);

        SectionVersion::factory()->published()->count($sections)->create(['account_id' => $user->account_id])
            ->each(fn (SectionVersion $sectionVersion): StructureVersionSection => StructureVersionSection::factory()->create([
                'structure_version_id' => $version->id,
                'section_version_id' => $sectionVersion->id,
            ]));

        $updates = 0;
        DB::listen(function (QueryExecuted $query) use (&$updates): void {
            if (preg_match('/^update [`"]?section_versions[`"]? set [`"]?usage_count/', $query->sql) === 1) {
                $updates++;
            }
        });

        new DuplicateTemplate(user: $user, template: $template)->execute();

        return $updates;
    }
}
