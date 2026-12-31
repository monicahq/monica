<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\CreateLifeEventType;
use App\Actions\CreateStructureVersionDraft;
use App\Actions\PublishStructureVersion;
use App\Enums\FieldTypeEnum;
use App\Enums\UserActionEnum;
use App\Enums\VersionStatusEnum;
use App\Exceptions\CannotPublishAnEmptyPage;
use App\Exceptions\PublishedVersionIsFrozen;
use App\Jobs\LogUserAction;
use App\Models\LifeEventCategory;
use App\Models\SectionVersion;
use App\Models\StructureVersion;
use App\Models\StructureVersionPage;
use App\Models\StructureVersionSection;
use App\Models\Template;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Dav\Structure;
use Tests\TestCase;

final class PublishStructureVersionTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_freezes_a_draft(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id, 'name' => 'Contact']);
        $version = StructureVersion::factory()->create(['structure_id' => $template->structure->id]);

        new PublishStructureVersion(user: $user, structureVersion: $version)->execute();

        $version->refresh();

        $this->assertSame(VersionStatusEnum::Published, $version->status);
        $this->assertInstanceOf(CarbonImmutable::class, $version->published_at);

        Queue::assertPushedOn('low', LogUserAction::class, function (LogUserAction $job): bool {
            return $job->action === UserActionEnum::TemplateVersionPublished
                && $job->parameters === ['name' => 'Contact', 'version' => 1];
        });
    }

    #[Test]
    public function it_makes_the_version_the_one_the_template_offers(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        $version = StructureVersion::factory()->create(['structure_id' => $template->structure->id]);

        new PublishStructureVersion(user: $user, structureVersion: $version)->execute();

        $this->assertEquals($version->id, $template->structure->fresh()->published_version_id);
    }

    #[Test]
    public function it_asks_for_a_change_note_from_the_second_version_on(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        $first = StructureVersion::factory()->published()->create(['structure_id' => $template->structure->id]);
        $second = StructureVersion::factory()->create([
            'structure_id' => $template->structure->id,
            'version_number' => 2,
            'previous_version_id' => $first->id,
        ]);

        $this->expectException(InvalidArgumentException::class);

        new PublishStructureVersion(user: $user, structureVersion: $second)->execute();
    }

    #[Test]
    public function it_records_what_changed(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        $first = StructureVersion::factory()->published()->create(['structure_id' => $template->structure->id]);
        $second = StructureVersion::factory()->create([
            'structure_id' => $template->structure->id,
            'version_number' => 2,
            'previous_version_id' => $first->id,
        ]);

        new PublishStructureVersion(
            user: $user,
            structureVersion: $second,
            changeNote: 'Added the section about allergies',
        )->execute();

        $this->assertEquals('Added the section about allergies', $second->fresh()->change_note);
    }

    #[Test]
    public function it_publishes_the_draft_sections_it_carries(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        $version = StructureVersion::factory()->create(['structure_id' => $template->structure->id]);
        $sectionVersion = SectionVersion::factory()->create(['account_id' => $user->account_id]);
        StructureVersionSection::factory()->create([
            'structure_version_id' => $version->id,
            'section_version_id' => $sectionVersion->id,
        ]);

        new PublishStructureVersion(user: $user, structureVersion: $version)->execute();

        $this->assertSame(VersionStatusEnum::Published, $sectionVersion->fresh()->status);
        $this->assertSame(VersionStatusEnum::Published, $version->fresh()->status);
    }

    #[Test]
    public function it_leaves_the_sections_of_another_account_alone_when_it_refuses_the_version(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $somebodyElse = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $somebodyElse->account_id]);
        $version = StructureVersion::factory()->create(['structure_id' => $template->structure->id]);
        $sectionVersion = SectionVersion::factory()->create(['account_id' => $somebodyElse->account_id]);
        StructureVersionSection::factory()->create([
            'structure_version_id' => $version->id,
            'section_version_id' => $sectionVersion->id,
        ]);

        try {
            new PublishStructureVersion(user: $user, structureVersion: $version)->execute();
            $this->fail('The version of another account was published.');
        } catch (ModelNotFoundException) {
            //
        }

        $this->assertSame(VersionStatusEnum::Draft, $sectionVersion->fresh()->status);
    }

    #[Test]
    public function it_refuses_while_one_of_several_pages_has_nothing_on_it_and_leaves_its_sections_as_drafts(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        $version = StructureVersion::factory()->create(['structure_id' => $template->structure->id]);
        $sectionVersion = SectionVersion::factory()->create(['account_id' => $user->account_id]);
        StructureVersionSection::factory()->create([
            'structure_version_id' => $version->id,
            'section_version_id' => $sectionVersion->id,
        ]);
        StructureVersionPage::factory()->create(['structure_version_id' => $version->id, 'label' => 'Sales']);

        try {
            new PublishStructureVersion(user: $user, structureVersion: $version)->execute();
            $this->fail('A version with an empty page was published.');
        } catch (CannotPublishAnEmptyPage $exception) {
            $this->assertSame('The page Sales has nothing on it.', $exception->getMessage());
        }

        $this->assertSame(VersionStatusEnum::Draft, $sectionVersion->fresh()->status);
        $this->assertNull($sectionVersion->section->fresh()->published_version_id);
        $this->assertSame(VersionStatusEnum::Draft, $version->fresh()->status);
    }

    #[Test]
    public function it_publishes_a_version_whose_single_page_is_empty(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        $version = StructureVersion::factory()->create(['structure_id' => $template->structure->id]);

        new PublishStructureVersion(user: $user, structureVersion: $version)->execute();

        $this->assertSame(VersionStatusEnum::Published, $version->fresh()->status);
    }

    #[Test]
    public function it_refuses_a_version_with_no_page_at_all(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        $version = StructureVersion::factory()->create(['structure_id' => $template->structure->id]);
        $version->pages()->each(fn (StructureVersionPage $page): ?bool => $page->delete());

        $this->expectException(CannotPublishAnEmptyPage::class);

        new PublishStructureVersion(user: $user, structureVersion: $version->refresh())->execute();
    }

    #[Test]
    public function it_refuses_to_publish_something_that_is_not_a_draft(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        $version = StructureVersion::factory()->published()->create(['structure_id' => $template->structure->id]);

        $this->expectException(PublishedVersionIsFrozen::class);

        new PublishStructureVersion(user: $user, structureVersion: $version)->execute();
    }

    #[Test]
    public function it_refuses_a_version_from_another_account(): void
    {
        Queue::fake();

        $michael = User::factory()->create();
        $version = StructureVersion::factory()->create();

        $this->expectException(ModelNotFoundException::class);

        new PublishStructureVersion(user: $michael, structureVersion: $version)->execute();
    }

    #[Test]
    public function it_writes_the_publication_of_custom_fields_to_the_logs_as_the_life_event_type_it_is(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $draft = $this->lifeEventTypeDraft($user);

        new PublishStructureVersion(user: $user, structureVersion: $draft, changeNote: 'Where we went.')->execute();

        Queue::assertPushedOn('low', LogUserAction::class, function (LogUserAction $job): bool {
            return $job->action === UserActionEnum::LifeEventTypeFieldsPublished
                && $job->parameters === ['name' => 'Restaurant', 'version' => 2];
        });
    }

    #[Test]
    public function it_refuses_a_draft_that_puts_a_sensitive_field_back_as_an_ordinary_one_without_the_scope(): void
    {
        Queue::fake();
        $user = User::factory()->create();
        $published = Structure::withFields($user, [['type' => FieldTypeEnum::Text, 'key' => 'badge', 'is_sensitive' => true]]);
        $draft = Structure::withFields($user, [['type' => FieldTypeEnum::Text, 'key' => 'badge']]);
        StructureVersion::query()->whereKey($draft->id)->update([
            'structure_id' => $published->structure_id,
            'version_number' => 9,
            'previous_version_id' => $published->id,
            'status' => VersionStatusEnum::Draft,
        ]);

        try {
            new PublishStructureVersion(user: $user, structureVersion: $draft->refresh(), changeNote: 'Badge again', reachesSensitiveFields: false)->execute();
            $this->fail('The draft was published.');
        } catch (AuthorizationException) {
            $this->assertSame(VersionStatusEnum::Draft, $draft->refresh()->status);
        }

        new PublishStructureVersion(user: $user, structureVersion: $draft, changeNote: 'Badge again')->execute();

        $this->assertSame(VersionStatusEnum::Published, $draft->refresh()->status);
    }

    private function lifeEventTypeDraft(User $user): StructureVersion
    {
        $lifeEventType = new CreateLifeEventType(
            user: $user,
            lifeEventCategory: LifeEventCategory::factory()->create(['account_id' => $user->account_id]),
            name: 'Restaurant',
        )->execute();

        return new CreateStructureVersionDraft(user: $user, structureVersion: $lifeEventType->structure->publishedVersion)->execute();
    }
}
