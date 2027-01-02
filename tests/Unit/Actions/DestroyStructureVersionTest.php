<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\DestroyStructureVersion;
use App\Actions\RemoveSectionFromStructureVersion;
use App\Enums\UserActionEnum;
use App\Exceptions\PublishedVersionIsFrozen;
use App\Jobs\LogUserAction;
use App\Models\SectionVersion;
use App\Models\StructureVersion;
use App\Models\StructureVersionSection;
use App\Models\Template;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class DestroyStructureVersionTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_throws_away_a_draft(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id, 'name' => 'Contact']);
        $version = StructureVersion::factory()->create(['structure_id' => $template->structure->id]);

        new DestroyStructureVersion(user: $user, structureVersion: $version)->execute();

        $this->assertModelMissing($version);

        Queue::assertPushedOn('low', LogUserAction::class, function (LogUserAction $job): bool {
            return $job->action === UserActionEnum::TemplateVersionDeletion
                && $job->parameters === ['name' => 'Contact', 'version' => 1];
        });
    }

    #[Test]
    public function it_takes_the_assembly_with_it(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        $version = StructureVersion::factory()->create(['structure_id' => $template->structure->id]);
        $row = StructureVersionSection::factory()->create(['structure_version_id' => $version->id]);

        new DestroyStructureVersion(user: $user, structureVersion: $version)->execute();

        $this->assertModelMissing($row);
    }

    #[Test]
    public function it_leaves_each_section_in_one_structure_version_fewer(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        $version = StructureVersion::factory()->create(['structure_id' => $template->structure->id]);
        $sectionVersion = SectionVersion::factory()->published()->used(3)->create(['account_id' => $user->account_id]);
        StructureVersionSection::factory()->create([
            'structure_version_id' => $version->id,
            'section_version_id' => $sectionVersion->id,
        ]);

        new DestroyStructureVersion(user: $user, structureVersion: $version)->execute();

        $this->assertEquals(2, $sectionVersion->fresh()->usage_count);
    }

    #[Test]
    public function it_refuses_a_draft_another_request_deleted_first(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        $version = StructureVersion::factory()->create(['structure_id' => $template->structure->id]);
        $sectionVersion = SectionVersion::factory()->published()->used(3)->create(['account_id' => $user->account_id]);
        StructureVersionSection::factory()->create([
            'structure_version_id' => $version->id,
            'section_version_id' => $sectionVersion->id,
        ]);
        new DestroyStructureVersion(user: $user, structureVersion: StructureVersion::query()->findOrFail($version->id))->execute();

        try {
            new DestroyStructureVersion(user: $user, structureVersion: $version)->execute();
            $this->fail('A draft was deleted twice.');
        } catch (ModelNotFoundException) {
            $this->assertEquals(2, $sectionVersion->fresh()->usage_count);
        }
    }

    #[Test]
    public function it_leaves_alone_a_section_another_request_has_just_removed(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        $version = StructureVersion::factory()->create(['structure_id' => $template->structure->id]);
        $sectionVersion = SectionVersion::factory()->published()->used(3)->create(['account_id' => $user->account_id]);
        $row = StructureVersionSection::factory()->create([
            'account_id' => $user->account_id,
            'structure_version_id' => $version->id,
            'section_version_id' => $sectionVersion->id,
        ]);
        $version->load('assembly');
        new RemoveSectionFromStructureVersion(user: $user, row: $row)->execute();

        new DestroyStructureVersion(user: $user, structureVersion: $version)->execute();

        $this->assertEquals(2, $sectionVersion->fresh()->usage_count);
    }

    #[Test]
    public function it_never_takes_the_count_below_zero(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        $version = StructureVersion::factory()->create(['structure_id' => $template->structure->id]);
        $sectionVersion = SectionVersion::factory()->published()->create(['account_id' => $user->account_id]);
        StructureVersionSection::factory()->create([
            'structure_version_id' => $version->id,
            'section_version_id' => $sectionVersion->id,
        ]);

        new DestroyStructureVersion(user: $user, structureVersion: $version)->execute();

        $this->assertEquals(0, $sectionVersion->fresh()->usage_count);
    }

    #[Test]
    public function it_refuses_to_throw_away_a_published_version(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        $version = StructureVersion::factory()->published()->create(['structure_id' => $template->structure->id]);

        $this->expectException(PublishedVersionIsFrozen::class);

        new DestroyStructureVersion(user: $user, structureVersion: $version)->execute();
    }

    #[Test]
    public function it_refuses_a_version_from_another_account(): void
    {
        Queue::fake();

        $michael = User::factory()->create();
        $version = StructureVersion::factory()->create();

        $this->expectException(ModelNotFoundException::class);

        new DestroyStructureVersion(user: $michael, structureVersion: $version)->execute();
    }
}
