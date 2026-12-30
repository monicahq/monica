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
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PossessionPhotoContentControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_serves_the_photo_and_its_preview_in_place(): void
    {
        Storage::fake('local');

        [$toby, $vault, $printer, $photo] = $this->printerWithAPhoto();

        Sanctum::actingAs($toby);

        $content = $this->get("/api/v1/vaults/{$vault->slug}/possessions/{$printer->uuid}/photos/{$photo->uuid}/content");
        $content->assertOk();
        $content->assertHeader('Content-Type', 'image/webp');
        $content->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertSame('photo', $content->streamedContent());

        $preview = $this->get("/api/v1/vaults/{$vault->slug}/possessions/{$printer->uuid}/photos/{$photo->uuid}/preview");
        $preview->assertOk();
        $this->assertSame('preview', $preview->streamedContent());
    }

    #[Test]
    public function it_does_not_serve_a_photo_through_another_vault(): void
    {
        Storage::fake('local');

        [$toby, , $printer, $photo] = $this->printerWithAPhoto();
        $annex = Vault::factory()->create(['account_id' => $toby->account_id]);

        Sanctum::actingAs($toby);

        $this->get("/api/v1/vaults/{$annex->slug}/possessions/{$printer->uuid}/photos/{$photo->uuid}/content")->assertNotFound();
        $this->get("/api/v1/vaults/{$annex->slug}/possessions/{$printer->uuid}/photos/{$photo->uuid}/preview")->assertNotFound();
    }

    /** @return array{0: User, 1: Vault, 2: Possession, 3: File} */
    private function printerWithAPhoto(): array
    {
        $toby = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $toby->account_id]);
        $printer = Possession::factory()->create(['vault_id' => $vault->id]);
        $photo = File::factory()->image()->create([
            'account_id' => $toby->account_id,
            'vault_id' => $vault->id,
            'mime_type' => 'image/webp',
            'variants' => [['suffix' => '_256', 'pixels' => 256]],
        ]);
        $printer->photos()->attach($photo, ['is_main' => true]);

        Storage::disk('local')->put($photo->path, 'photo');
        Storage::disk('local')->put("{$photo->path}_256", 'preview');

        return [$toby, $vault, $printer, $photo];
    }
}
