<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\CreateEntity;
use App\Actions\UpdateEntity;
use App\Enums\FieldTypeEnum;
use App\Enums\ReminderCadenceEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\EntityNeedsAName;
use App\Jobs\LogUserAction;
use App\Models\Entity;
use App\Models\EntityType;
use App\Models\Field;
use App\Models\StructureVersion;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class UpdateEntityTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_updates_the_name_and_the_values_on_the_same_version(): void
    {
        Queue::fake();

        [$user, $vault, $entity, $version] = $this->goat();
        $species = $this->field($version, 'species');
        $care = $this->field($version, 'food_and_routine');

        $updated = new UpdateEntity(
            user: $user,
            vault: $vault,
            entity: $entity,
            name: 'Mose’s best goat',
            values: [$species->id => 'Sheep', $care->id => 'Beets'],
        )->execute();

        $this->assertInstanceOf(Entity::class, $updated);
        $this->assertDatabaseHas('entities', [
            'id' => $entity->id,
            'name' => 'Mose’s best goat',
            'structure_version_id' => $version->id,
        ]);
        $this->assertDatabaseHas('field_values', [
            'valuable_type' => Entity::class,
            'valuable_id' => $entity->id,
            'field_id' => $species->id,
            'value_string' => 'Sheep',
        ]);
        Queue::assertPushedOn('low', LogUserAction::class, fn (LogUserAction $job): bool => $job->action === UserActionEnum::EntityUpdate);
    }

    #[Test]
    public function it_keeps_a_field_it_is_told_to_keep(): void
    {
        Queue::fake();

        [$user, $vault, $entity, $version] = $this->goat();
        $species = $this->field($version, 'species');

        new UpdateEntity(
            user: $user,
            vault: $vault,
            entity: $entity,
            name: 'Mose’s goat',
            values: [],
            keptFieldIds: [$species->id],
        )->execute();

        $this->assertDatabaseHas('field_values', [
            'valuable_type' => Entity::class,
            'valuable_id' => $entity->id,
            'field_id' => $species->id,
            'value_string' => 'Goat',
        ]);
    }

    #[Test]
    public function it_removes_a_file_sent_empty_when_asked(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id, 'name' => 'Schrute Farms']);
        $type = EntityType::factory()->create(['account_id' => $user->account_id, 'name_plural' => 'Animals']);
        $version = $this->entityDefaultCarrying($vault, $type, [
            'Animal details' => ['photo' => FieldTypeEnum::File],
        ]);
        $photo = $this->field($version, 'photo');

        $entity = new CreateEntity(
            user: $user,
            vault: $vault,
            entityType: $type,
            name: 'Mose’s goat',
            values: [$photo->id => UploadedFile::fake()->create('goat.pdf', 4, 'application/pdf')],
        )->execute();

        new UpdateEntity(
            user: $user,
            vault: $vault,
            entity: $entity,
            name: 'Mose’s goat',
            values: [$photo->id => null],
            removesAFileSentEmpty: true,
        )->execute();

        $this->assertDatabaseMissing('field_values', ['field_id' => $photo->id]);
    }

    #[Test]
    public function it_refuses_a_name_left_empty_once_cleaned(): void
    {
        [$user, $vault, $entity] = $this->goat();

        $this->expectException(EntityNeedsAName::class);

        new UpdateEntity(user: $user, vault: $vault, entity: $entity, name: '   ')->execute();
    }

    #[Test]
    public function it_refuses_a_record_of_another_account(): void
    {
        [, $vault, $entity] = $this->goat();

        $this->expectException(ModelNotFoundException::class);

        new UpdateEntity(user: User::factory()->create(), vault: $vault, entity: $entity, name: 'Mose’s goat')->execute();
    }

    #[Test]
    public function it_refuses_a_record_reached_through_another_vault(): void
    {
        [$user, , $entity] = $this->goat();
        $stamford = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->expectException(ModelNotFoundException::class);

        new UpdateEntity(user: $user, vault: $stamford, entity: $entity, name: 'Mose’s goat')->execute();
    }

    #[Test]
    public function it_sets_changes_and_removes_the_reminder_of_a_date(): void
    {
        [$user, $vault, $entity, $version] = $this->goat();
        $bornOn = $this->field($version, 'born_on');

        $save = fn (array $asked): Entity => new UpdateEntity(
            user: $user,
            vault: $vault,
            entity: $entity,
            name: 'Mose’s goat',
            values: [$bornOn->id => '2019-05-12'],
            reminders: [$bornOn->id => $asked],
        )->execute();

        $save(['on' => '1', 'recurs' => '1', 'cadence' => 'yearly', 'interval' => '1', 'time' => '09:00', 'timezone' => 'UTC', 'name' => 'Goat cake']);

        $this->assertDatabaseHas('reminders', [
            'remindable_type' => Entity::class,
            'remindable_id' => $entity->id,
            'field_id' => $bornOn->id,
            'name' => 'Goat cake',
            'cadence' => ReminderCadenceEnum::Yearly->value,
            'is_active' => true,
        ]);

        $save(['on' => '1', 'recurs' => '1', 'cadence' => 'yearly', 'interval' => '2', 'time' => '09:00', 'timezone' => 'UTC']);

        $this->assertDatabaseHas('reminders', ['remindable_id' => $entity->id, 'frequency_interval' => 2]);

        $save(['on' => '0']);

        $this->assertSame(0, $entity->reminders()->count());
        $this->assertSame('2019-05-12', $entity->fieldValues()->firstWhere('field_id', $bornOn->id)?->value_date?->toDateString());
    }

    #[Test]
    public function it_keeps_the_reminder_of_a_date_it_is_told_to_keep(): void
    {
        [$user, $vault, $entity, $version] = $this->goat();
        $bornOn = $this->field($version, 'born_on');

        new UpdateEntity(
            user: $user,
            vault: $vault,
            entity: $entity,
            name: 'Mose’s goat',
            values: [$bornOn->id => '2019-05-12'],
            reminders: [$bornOn->id => ['on' => '1', 'recurs' => '1', 'cadence' => 'yearly']],
        )->execute();

        new UpdateEntity(
            user: $user,
            vault: $vault,
            entity: $entity,
            name: 'Mose Junior',
            values: [$bornOn->id => '2019-06-01'],
            keptReminderFieldIds: [$bornOn->id],
        )->execute();

        $this->assertSame(1, $entity->reminders()->where('is_active', true)->count());
    }

    /** @return array{0: User, 1: Vault, 2: Entity, 3: StructureVersion} */
    private function goat(): array
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id, 'name' => 'Schrute Farms']);
        $type = EntityType::factory()->create(['account_id' => $user->account_id, 'name_plural' => 'Animals']);
        $version = $this->entityDefaultCarrying($vault, $type, [
            'Animal details' => ['species' => FieldTypeEnum::Text, 'born_on' => FieldTypeEnum::RecurringDate],
            'Care' => ['food_and_routine' => FieldTypeEnum::Textarea],
        ]);

        $entity = new CreateEntity(
            user: $user,
            vault: $vault,
            entityType: $type,
            name: 'Mose’s goat',
            values: [$this->field($version, 'species')->id => 'Goat'],
        )->execute();

        return [$user, $vault, $entity, $version];
    }

    private function field(StructureVersion $version, string $key): Field
    {
        return $version->inputFields()->firstOrFail(fn (Field $field): bool => $field->key === $key);
    }
}
