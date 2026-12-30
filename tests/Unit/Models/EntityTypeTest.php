<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Models;

use App\Actions\CreateStructureVersionDraft;
use App\Actions\PublishStructureVersion;
use App\Enums\FieldTypeEnum;
use App\Enums\VersionStatusEnum;
use App\Models\Entity;
use App\Models\EntityType;
use App\Models\StructureVersion;
use App\Models\Template;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class EntityTypeTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_shows_an_active_type_with_a_published_template_in_every_vault(): void
    {
        $scranton = Vault::factory()->create();
        $stamford = Vault::factory()->create(['account_id' => $scranton->account_id]);
        $type = $this->typeIn($scranton);
        $this->publishedTemplateFor($type);

        $this->assertTrue($this->isVisible($type, $scranton));
        $this->assertTrue($this->isVisible($type, $stamford));
    }

    #[Test]
    public function it_keeps_a_type_turned_off_while_the_vault_holds_one_of_its_records(): void
    {
        $vault = Vault::factory()->create();
        $type = $this->typeIn($vault, ['is_active' => false]);
        Entity::factory()->create(['vault_id' => $vault->id, 'entity_type_id' => $type->id]);

        $this->assertTrue($this->isVisible($type, $vault));
    }

    #[Test]
    public function it_keeps_a_type_whose_only_record_is_archived(): void
    {
        $vault = Vault::factory()->create();
        $type = $this->typeIn($vault, ['is_active' => false]);
        Entity::factory()->archived()->create(['vault_id' => $vault->id, 'entity_type_id' => $type->id]);

        $this->assertTrue($this->isVisible($type, $vault));
    }

    #[Test]
    public function it_hides_a_turned_off_type_once_its_last_record_is_deleted(): void
    {
        $vault = Vault::factory()->create();
        $type = $this->typeIn($vault, ['is_active' => false]);
        $this->publishedTemplateFor($type);
        $entity = Entity::factory()->create(['vault_id' => $vault->id, 'entity_type_id' => $type->id]);

        $entity->delete();

        $this->assertFalse($this->isVisible($type, $vault));
    }

    #[Test]
    public function it_hides_a_type_without_a_published_template_or_whose_template_is_turned_off(): void
    {
        $vault = Vault::factory()->create();
        $unpublished = $this->typeIn($vault);
        Template::factory()->forEntity($unpublished)->create(['account_id' => $vault->account_id]);
        $turnedOff = $this->typeIn($vault);
        $this->publishedTemplateFor($turnedOff)->update(['is_active' => false]);

        $this->assertFalse($this->isVisible($unpublished, $vault));
        $this->assertFalse($this->isVisible($turnedOff, $vault));
    }

    #[Test]
    public function it_keeps_a_type_ready_when_its_default_template_is_turned_off_but_another_is_on_offer(): void
    {
        $vault = Vault::factory()->create();
        $type = $this->typeIn($vault);
        $basicAnimal = $this->entityDefaultCarrying($vault, $type, []);
        $basicAnimal->structure->owner->update(['is_active' => false]);
        $this->publishedTemplateFor($type);

        $this->assertTrue($this->isReady($type));
    }

    #[Test]
    public function it_reaches_a_type_without_a_template_only_through_the_records_of_the_vault(): void
    {
        $vault = Vault::factory()->create();
        $companies = $this->typeIn($vault);
        Entity::factory()->create(['vault_id' => $vault->id, 'entity_type_id' => $companies->id]);

        $this->assertFalse($this->isReady($companies));
        $this->assertTrue($this->isVisible($companies, $vault));
    }

    #[Test]
    public function it_does_not_count_a_turned_off_type_as_ready(): void
    {
        $vault = Vault::factory()->create();
        $type = $this->typeIn($vault, ['is_active' => false]);
        $this->publishedTemplateFor($type);

        $this->assertFalse($this->isReady($type));
    }

    #[Test]
    public function it_starts_a_new_record_on_the_version_the_default_template_publishes_today(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $type = $this->typeIn($vault);
        $first = $this->entityDefaultCarrying($vault, $type, ['Animal details' => ['species' => FieldTypeEnum::Text]]);
        $second = new CreateStructureVersionDraft(user: $user, structureVersion: $first)->execute();
        new PublishStructureVersion(user: $user, structureVersion: $second, changeNote: 'Dwight wants the breed too.')->execute();

        $this->assertSame($second->id, $type->defaultVersionIn($vault)?->id);
        $this->assertSame([$second->id], $type->versionsOnOfferIn($vault)->pluck('id')->all());
    }

    /** @param  array<string, mixed>  $attributes */
    private function typeIn(Vault $vault, array $attributes = []): EntityType
    {
        return EntityType::factory()->create(array_merge(['account_id' => $vault->account_id], $attributes));
    }

    private function isVisible(EntityType $type, Vault $vault): bool
    {
        return EntityType::query()->whereKey($type->id)->visibleInVault($vault)->exists();
    }

    private function isReady(EntityType $type): bool
    {
        return EntityType::query()->whereKey($type->id)->readyForRecords()->exists();
    }

    private function publishedTemplateFor(EntityType $type): Template
    {
        $template = Template::factory()->forEntity($type)->create(['account_id' => $type->account_id]);
        $version = StructureVersion::factory()->create(['structure_id' => $template->structure->id, 'status' => VersionStatusEnum::Published]);
        $template->structure->update(['published_version_id' => $version->id]);

        return $template;
    }
}
