<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api\Possessions;

use App\Models\File;
use App\Models\Possession;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Laravel\Pennant\Feature;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PossessionPhotoControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<string, mixed> */
    private array $jsonStructure = [
        'data' => [
            '*' => [
                'type',
                'id',
                'attributes' => ['is_main', 'width', 'height', 'size_in_bytes', 'mime_type', 'created_at'],
                'links' => ['content', 'preview'],
            ],
        ],
    ];

    #[Test]
    public function it_lists_the_photos_of_a_possession(): void
    {
        [$toby, $vault, $printer] = $this->printer();
        $front = File::factory()->image()->create(['account_id' => $toby->account_id, 'vault_id' => $vault->id, 'width' => 2048, 'height' => 1536]);
        $printer->photos()->attach($front, ['is_main' => true]);

        Sanctum::actingAs($toby);

        $this->json('GET', "/api/v1/vaults/{$vault->slug}/possessions/{$printer->uuid}/photos")
            ->assertOk()
            ->assertJsonStructure($this->jsonStructure)
            ->assertJsonPath('data.0.id', $front->uuid)
            ->assertJsonPath('data.0.type', 'possession_photo')
            ->assertJsonPath('data.0.attributes.is_main', true)
            ->assertJsonPath('data.0.attributes.width', 2048)
            ->assertJsonPath('data.0.links.content', route('api.v1.possessions.photos.content.show', [$vault, $printer, $front->uuid]));
    }

    #[Test]
    public function it_adds_photos_to_a_possession(): void
    {
        Queue::fake();
        Storage::fake('local');

        [$toby, $vault, $printer] = $this->printer();

        Sanctum::actingAs($toby);

        $this->post("/api/v1/vaults/{$vault->slug}/possessions/{$printer->uuid}/photos", [
            'photos' => [UploadedFile::fake()->image('front.jpg', 400, 300), UploadedFile::fake()->image('tray.png', 400, 300)],
        ], ['Accept' => 'application/json'])
            ->assertCreated()
            ->assertJsonStructure($this->jsonStructure)
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.attributes.mime_type', 'image/webp')
            ->assertJsonPath('data.0.attributes.is_main', true)
            ->assertJsonPath('data.1.attributes.is_main', false);
    }

    #[Test]
    public function it_refuses_an_upload_without_photos(): void
    {
        [$toby, $vault, $printer] = $this->printer();

        Sanctum::actingAs($toby);

        $this->json('POST', "/api/v1/vaults/{$vault->slug}/possessions/{$printer->uuid}/photos")
            ->assertUnprocessable()
            ->assertJsonValidationErrors('photos');
    }

    #[Test]
    public function it_refuses_a_file_that_is_not_a_photo(): void
    {
        [$toby, $vault, $printer] = $this->printer();

        Sanctum::actingAs($toby);

        $this->post("/api/v1/vaults/{$vault->slug}/possessions/{$printer->uuid}/photos", [
            'photos' => [UploadedFile::fake()->create('manual.pdf', 4, 'application/pdf')],
        ], ['Accept' => 'application/json'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('photos.0');
    }

    #[Test]
    public function it_refuses_a_photo_when_the_possession_already_holds_ten(): void
    {
        Storage::fake('local');

        [$toby, $vault, $printer] = $this->printer();
        $printer->photos()->attach(File::factory()->image()->count(10)->create(['account_id' => $toby->account_id, 'vault_id' => $vault->id])->pluck('id')->all());

        Sanctum::actingAs($toby);

        $this->post("/api/v1/vaults/{$vault->slug}/possessions/{$printer->uuid}/photos", [
            'photos' => [UploadedFile::fake()->image('front.jpg', 400, 300)],
        ], ['Accept' => 'application/json'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['photos' => 'This possession holds 10 photos, the most it can have. Remove one to add another.']);
    }

    #[Test]
    public function it_removes_a_photo(): void
    {
        Queue::fake();

        [$toby, $vault, $printer] = $this->printer();
        $front = File::factory()->image()->used(1)->create(['account_id' => $toby->account_id, 'vault_id' => $vault->id]);
        $printer->photos()->attach($front, ['is_main' => true]);

        Sanctum::actingAs($toby);

        $this->json('DELETE', "/api/v1/vaults/{$vault->slug}/possessions/{$printer->uuid}/photos/{$front->uuid}")
            ->assertNoContent();

        $this->assertSame(0, $printer->photos()->count());
    }

    #[Test]
    public function it_does_not_find_the_photos_of_a_possession_of_another_account(): void
    {
        [$toby] = $this->printer();
        $mug = Possession::factory()->create();

        Sanctum::actingAs($toby);

        $this->json('GET', "/api/v1/vaults/{$mug->vault->slug}/possessions/{$mug->uuid}/photos")->assertNotFound();
    }

    #[Test]
    public function it_does_not_find_a_possession_through_another_vault(): void
    {
        Storage::fake('local');

        [$toby, $vault, $printer] = $this->printer();
        $front = File::factory()->image()->create(['account_id' => $toby->account_id, 'vault_id' => $vault->id]);
        $printer->photos()->attach($front, ['is_main' => true]);
        $annex = Vault::factory()->create(['account_id' => $toby->account_id]);

        Sanctum::actingAs($toby);

        $this->post("/api/v1/vaults/{$annex->slug}/possessions/{$printer->uuid}/photos", [
            'photos' => [UploadedFile::fake()->image('side.jpg', 400, 300)],
        ], ['Accept' => 'application/json'])->assertNotFound();
        $this->json('DELETE', "/api/v1/vaults/{$annex->slug}/possessions/{$printer->uuid}/photos/{$front->uuid}")->assertNotFound();

        $this->assertSame(1, $printer->photos()->count());
    }

    #[Test]
    public function it_answers_not_found_to_an_upload_when_files_are_not_offered(): void
    {
        Storage::fake('local');

        [$toby, $vault, $printer] = $this->printer();
        $toby->account->features()->deactivate('file-upload');
        Feature::flushCache();

        Sanctum::actingAs($toby);

        $this->post("/api/v1/vaults/{$vault->slug}/possessions/{$printer->uuid}/photos", [
            'photos' => [UploadedFile::fake()->image('front.jpg', 400, 300)],
        ], ['Accept' => 'application/json'])->assertNotFound();
    }

    /** @return array{0: User, 1: Vault, 2: Possession} */
    private function printer(): array
    {
        $toby = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $toby->account_id]);

        return [$toby, $vault, Possession::factory()->create(['vault_id' => $vault->id, 'name' => 'Office printer'])];
    }
}
