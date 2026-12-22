<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Actions\CreateEntity;
use App\Enums\FieldTypeEnum;
use App\Models\Entity;
use App\Models\EntityType;
use App\Models\Field;
use App\Models\File;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class EntityFileContentControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_streams_the_file_a_field_of_the_entity_holds(): void
    {
        [$user, $vault, $goat] = $this->goat();
        $file = File::query()->sole();

        Sanctum::actingAs($user);

        $response = $this->get("/api/v1/vaults/{$vault->uuid}/entities/{$goat->uuid}/files/{$file->uuid}/content");

        $response->assertOk();
        $this->assertStringStartsWith($file->mime_type, (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('vaccinations.txt', (string) $response->headers->get('Content-Disposition'));
        $this->assertSame('Rabies, 2026', $response->streamedContent());
    }

    #[Test]
    public function it_returns_not_found_for_a_file_another_entity_holds(): void
    {
        [$user, $vault, , $type] = $this->goat();
        $file = File::query()->sole();
        $other = new CreateEntity(user: $user, vault: $vault, entityType: $type, name: 'Mose’s other goat')->execute();

        Sanctum::actingAs($user);

        $this->get("/api/v1/vaults/{$vault->uuid}/entities/{$other->uuid}/files/{$file->uuid}/content")->assertNotFound();
    }

    #[Test]
    public function it_returns_not_found_when_the_bytes_are_gone(): void
    {
        [$user, $vault, $goat] = $this->goat();
        $file = File::query()->sole();
        Storage::disk('local')->delete($file->path);

        Sanctum::actingAs($user);

        $this->get("/api/v1/vaults/{$vault->uuid}/entities/{$goat->uuid}/files/{$file->uuid}/content")->assertNotFound();
    }

    #[Test]
    public function it_withholds_the_file_of_a_sensitive_field_from_a_key_without_the_scope(): void
    {
        [$user, $vault, $goat] = $this->goat();
        Field::query()->update(['is_sensitive' => true]);
        $file = File::query()->sole();
        $url = "/api/v1/vaults/{$vault->uuid}/entities/{$goat->uuid}/files/{$file->uuid}/content";

        $this->withToken($user->createToken('Plain')->plainTextToken)->get($url)->assertNotFound();
    }

    #[Test]
    public function it_withholds_a_file_held_in_a_sensitive_repeater_from_a_key_without_the_scope(): void
    {
        [$user, $vault, $goat] = $this->goat();
        $repeater = Field::factory()->repeater()->sensitive()->create(['account_id' => $user->account_id]);
        Field::query()->whereKeyNot($repeater->id)->update(['parent_field_id' => $repeater->id]);
        $file = File::query()->sole();
        $url = "/api/v1/vaults/{$vault->uuid}/entities/{$goat->uuid}/files/{$file->uuid}/content";

        $this->withToken($user->createToken('Plain')->plainTextToken)->get($url)->assertNotFound();
    }

    #[Test]
    public function it_returns_not_found_for_an_entity_reached_through_another_vault(): void
    {
        [$user, , $goat] = $this->goat();
        $file = File::query()->sole();
        $otherVault = Vault::factory()->create(['account_id' => $user->account_id]);

        Sanctum::actingAs($user);

        $this->get("/api/v1/vaults/{$otherVault->uuid}/entities/{$goat->uuid}/files/{$file->uuid}/content")->assertNotFound();
    }

    #[Test]
    public function it_returns_not_found_for_an_entity_of_another_account(): void
    {
        [, $vault, $goat] = $this->goat();
        $file = File::query()->sole();

        Sanctum::actingAs(User::factory()->create());

        $this->get("/api/v1/vaults/{$vault->uuid}/entities/{$goat->uuid}/files/{$file->uuid}/content")->assertNotFound();
    }

    /** @return array{0: User, 1: Vault, 2: Entity, 3: EntityType} */
    private function goat(): array
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id, 'name' => 'Schrute Farms']);
        $type = EntityType::factory()->create(['account_id' => $user->account_id]);
        $version = $this->entityDefaultCarrying($vault, $type, ['Animal details' => ['vaccinations' => FieldTypeEnum::File]]);

        $goat = new CreateEntity(
            user: $user,
            vault: $vault,
            entityType: $type,
            name: 'Mose’s goat',
            values: [$version->inputFields()->firstOrFail()->id => UploadedFile::fake()->createWithContent('vaccinations.txt', 'Rabies, 2026')],
        )->execute();

        return [$user, $vault, $goat, $type];
    }
}
