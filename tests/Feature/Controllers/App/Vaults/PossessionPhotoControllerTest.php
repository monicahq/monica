<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Vaults;

use App\Models\File;
use App\Models\Possession;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Laravel\Pennant\Feature;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PossessionPhotoControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_adds_photos_to_a_possession(): void
    {
        Queue::fake();
        Storage::fake('local');

        [$dwight, $vault, $car] = $this->crownVictoria();

        $this->actingAs($dwight)->post(route('possessions.photos.create', [$vault, $car]), [
            'photos' => [
                UploadedFile::fake()->image('front.jpg', 400, 300),
                UploadedFile::fake()->image('dashboard.png', 400, 300),
            ],
        ])
            ->assertRedirect(route('possessions.show', [$vault, $car]))
            ->assertSessionHas('status');

        $this->assertSame(['front.webp', 'dashboard.webp'], $car->photos()->pluck('original_name')->all());
    }

    #[Test]
    public function it_refuses_an_upload_without_photos(): void
    {
        [$dwight, $vault, $car] = $this->crownVictoria();

        $this->actingAs($dwight)->post(route('possessions.photos.create', [$vault, $car]), [])
            ->assertSessionHasErrors('photos');
    }

    #[Test]
    public function it_refuses_a_file_that_is_not_a_photo(): void
    {
        [$dwight, $vault, $car] = $this->crownVictoria();

        $this->actingAs($dwight)->post(route('possessions.photos.create', [$vault, $car]), [
            'photos' => [UploadedFile::fake()->create('registration.pdf', 4, 'application/pdf')],
        ])->assertSessionHasErrors('photos.0');
    }

    #[Test]
    public function it_refuses_a_photo_heavier_than_the_largest_file_accepted(): void
    {
        config(['monica.max_file_size_in_kilobytes' => 100]);

        [$dwight, $vault, $car] = $this->crownVictoria();

        $this->actingAs($dwight)->post(route('possessions.photos.create', [$vault, $car]), [
            'photos' => [UploadedFile::fake()->image('front.jpg', 400, 300)->size(200)],
        ])->assertSessionHasErrors('photos.0');
    }

    #[Test]
    public function it_answers_the_page_why_the_account_has_no_room_for_a_photo(): void
    {
        Storage::fake('local');

        [$dwight, $vault, $car] = $this->crownVictoria();
        $dwight->account->update(['storage_limit_in_bytes' => 10, 'storage_used_in_bytes' => 0]);

        $this->actingAs($dwight)->post(route('possessions.photos.create', [$vault, $car]), [
            'photos' => [UploadedFile::fake()->image('front.jpg', 400, 300)],
        ], ['Accept' => 'application/json'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['photos' => 'This file would take the account past the storage it is allowed.']);
    }

    #[Test]
    public function it_does_not_reach_a_possession_through_another_vault(): void
    {
        Storage::fake('local');

        [$dwight] = $this->crownVictoria();
        $farm = Vault::factory()->create(['account_id' => $dwight->account_id]);
        $tractor = Possession::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $dwight->account_id])->id]);

        $this->actingAs($dwight)->post(route('possessions.photos.create', [$farm, $tractor]), [
            'photos' => [UploadedFile::fake()->image('front.jpg', 400, 300)],
        ])->assertNotFound();
    }

    #[Test]
    public function it_answers_not_found_when_files_are_not_offered(): void
    {
        Storage::fake('local');

        [$dwight, $vault, $car] = $this->crownVictoria();
        $dwight->account->features()->deactivate('file-upload');
        Feature::flushCache();

        $this->actingAs($dwight)->post(route('possessions.photos.create', [$vault, $car]), [
            'photos' => [UploadedFile::fake()->image('front.jpg', 400, 300)],
        ])->assertNotFound();
    }

    #[Test]
    public function it_removes_a_photo(): void
    {
        Queue::fake();

        [$dwight, $vault, $car] = $this->crownVictoria();
        $front = File::factory()->image()->used(1)->create(['account_id' => $dwight->account_id, 'vault_id' => $vault->id]);
        $car->photos()->attach($front, ['is_main' => true]);

        $this->actingAs($dwight)->delete(route('possessions.photos.destroy', [$vault, $car, $front]))
            ->assertRedirect(route('possessions.show', [$vault, $car]))
            ->assertSessionHas('status', 'The photo is removed.');

        $this->assertSame(0, $car->photos()->count());
    }

    #[Test]
    public function it_does_not_remove_a_photo_through_another_vault(): void
    {
        [$dwight, $vault, $car] = $this->crownVictoria();
        $farm = Vault::factory()->create(['account_id' => $dwight->account_id]);
        $front = File::factory()->image()->used(1)->create(['account_id' => $dwight->account_id, 'vault_id' => $vault->id]);
        $car->photos()->attach($front, ['is_main' => true]);

        $this->actingAs($dwight)->delete(route('possessions.photos.destroy', [$farm, $car, $front]))->assertNotFound();

        $this->assertSame(1, $car->photos()->count());
    }

    /** @return array{0: User, 1: Vault, 2: Possession} */
    private function crownVictoria(): array
    {
        $dwight = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $dwight->account_id]);

        return [$dwight, $vault, Possession::factory()->create(['vault_id' => $vault->id, 'name' => 'Ford Crown Victoria'])];
    }
}
