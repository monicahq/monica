<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Settings\Account\Profile;

use App\Actions\UpdateUserPhoto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Laravel\Pennant\Feature;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PhotoControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_uploads_a_photo(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('settings.photo.update'), [
            'photo' => UploadedFile::fake()->image('dwight.jpg', 400, 400),
        ]);

        $response->assertRedirect(route('settings.profile.index'));
        $response->assertSessionHas('status');

        $user->refresh();

        $this->assertTrue($user->hasPhoto());

        foreach (User::photoPixelSizes() as $pixels) {
            Storage::disk('local')->assertExists($user->photoVariantPath($pixels));
        }
    }

    #[Test]
    public function it_removes_a_photo(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();

        new UpdateUserPhoto(
            user: $user,
            file: UploadedFile::fake()->image('pam.jpg', 400, 400),
        )->execute();

        $response = $this->actingAs($user->fresh())->delete(route('settings.photo.destroy'));

        $response->assertRedirect(route('settings.profile.index'));
        $response->assertSessionHas('status');

        $this->assertFalse($user->refresh()->hasPhoto());
    }

    #[Test]
    public function it_refuses_an_upload_but_still_removes_a_photo_while_file_upload_is_off(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();

        new UpdateUserPhoto(
            user: $user,
            file: UploadedFile::fake()->image('pam.jpg', 400, 400),
        )->execute();

        $user->account->features()->deactivate('file-upload');
        Feature::flushCache();

        $this->actingAs($user->fresh())->post(route('settings.photo.update'), [
            'photo' => UploadedFile::fake()->image('dwight.jpg', 400, 400),
        ])->assertNotFound();

        $this->actingAs($user->fresh())->delete(route('settings.photo.destroy'))
            ->assertRedirect(route('settings.profile.index'));

        $this->assertFalse($user->refresh()->hasPhoto());
    }

    #[Test]
    public function it_refuses_a_file_that_is_not_an_image(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('settings.photo.update'), [
            'photo' => UploadedFile::fake()->create('beets.pdf', 10, 'application/pdf'),
        ]);

        $response->assertSessionHasErrors('photo');
    }

    #[Test]
    public function it_refuses_an_image_wider_than_the_limit(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('settings.photo.update'), [
            'photo' => UploadedFile::fake()->image('beets.png', 8193, 1),
        ]);

        $response->assertSessionHasErrors('photo');
    }

    #[Test]
    public function it_serves_a_version_of_the_photo(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();

        new UpdateUserPhoto(
            user: $user,
            file: UploadedFile::fake()->image('jim.jpg', 400, 400),
        )->execute();

        $response = $this->actingAs($user->fresh())
            ->get(route('settings.photo.show', ['user' => $user, 'size' => 192]));

        $response->assertOk();
        $this->assertStringContainsString('image/webp', (string) $response->headers->get('content-type'));
    }

    #[Test]
    public function it_does_not_serve_the_photo_of_somebody_in_another_account(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();

        new UpdateUserPhoto(
            user: $user,
            file: UploadedFile::fake()->image('holly.jpg', 400, 400),
        )->execute();

        $stranger = User::factory()->create();

        $response = $this->actingAs($stranger)
            ->get(route('settings.photo.show', ['user' => $user, 'size' => 96]));

        $response->assertNotFound();
    }

    #[Test]
    public function it_serves_only_the_sizes_it_writes_to_disk(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();

        new UpdateUserPhoto(
            user: $user,
            file: UploadedFile::fake()->image('toby.jpg', 400, 400),
        )->execute();

        $response = $this->actingAs($user->fresh())
            ->get(route('settings.photo.show', ['user' => $user, 'size' => 999]));

        $response->assertNotFound();
    }

    #[Test]
    public function it_refuses_an_image_too_large_to_process_in_the_memory_left(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();
        $limit = (string) ini_get('memory_limit');

        ini_set('memory_limit', (string) (memory_get_usage(true) + 64 * 1024 * 1024));

        try {
            $response = $this->actingAs($user)->post(route('settings.photo.update'), [
                'photo' => UploadedFile::fake()->createWithContent('meredith.jpg', "\xFF\xD8\xFF\xC0\x00\x11\x08".pack('n', 8000).pack('n', 8000)."\x03\x01\x22\x00\x02\x11\x01\x03\x11\x01\xFF\xD9"),
            ]);
        } finally {
            ini_set('memory_limit', $limit);
        }

        $response->assertSessionHasErrors(['photo' => 'This photo has too many pixels to be processed. Try a smaller one.']);

        $this->assertFalse($user->refresh()->hasPhoto());
    }
}
