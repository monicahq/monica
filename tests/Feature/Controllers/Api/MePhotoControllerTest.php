<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Actions\UpdateUserPhoto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Laravel\Pennant\Feature;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class MePhotoControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<string, mixed> */
    private array $jsonStructure = [
        'data' => [
            'type',
            'id',
            'attributes' => [
                'first_name',
                'last_name',
                'email',
                'has_photo',
                'has_password',
                'uploads_available',
                'has_subscription',
            ],
            'links' => ['self', 'photo'],
        ],
    ];

    /** @return array<string, array{int}> */
    public static function sizesOnDisk(): array
    {
        return [
            '96 pixels' => [96],
            '192 pixels' => [192],
        ];
    }

    #[Test]
    #[DataProvider('sizesOnDisk')]
    public function it_serves_a_size_of_the_photo(int $size): void
    {
        Storage::fake('local');
        $user = $this->userWithAPhoto();

        Sanctum::actingAs($user);

        $response = $this->get("/api/v1/me/photo/{$size}");

        $response->assertOk();
        $this->assertSame('image/webp', $response->headers->get('content-type'));
        $this->assertStringContainsString('private', (string) $response->headers->get('cache-control'));
        $this->assertStringContainsString('max-age=3600', (string) $response->headers->get('cache-control'));
    }

    #[Test]
    public function it_serves_only_the_sizes_it_writes_to_disk(): void
    {
        Storage::fake('local');

        Sanctum::actingAs($this->userWithAPhoto());

        $this->get('/api/v1/me/photo/999')->assertNotFound();
    }

    #[Test]
    public function it_serves_nothing_without_a_photo(): void
    {
        Storage::fake('local');

        Sanctum::actingAs(User::factory()->create());

        $this->get('/api/v1/me/photo/96')->assertNotFound();
    }

    #[Test]
    public function it_serves_the_photo_of_the_person_the_token_acts_as_and_nobody_else(): void
    {
        Storage::fake('local');
        $this->userWithAPhoto();

        Sanctum::actingAs(User::factory()->create());

        $this->get('/api/v1/me/photo/96')->assertNotFound();
    }

    #[Test]
    public function it_replaces_the_photo(): void
    {
        Queue::fake();
        Storage::fake('local');
        $user = User::factory()->create(['first_name' => 'Dwight', 'last_name' => 'Schrute']);

        Sanctum::actingAs($user);

        $response = $this->json('POST', '/api/v1/me/photo', [
            'photo' => UploadedFile::fake()->image('dwight.jpg', 400, 400),
        ]);

        $response->assertOk();
        $response->assertJsonStructure($this->jsonStructure);
        $response->assertJsonPath('data.attributes.has_photo', true);
        $response->assertJsonPath('data.links.photo', route('api.v1.me.photo.show', ['size' => 96]));

        $user->refresh();
        $this->assertTrue($user->hasPhoto());

        foreach (User::photoPixelSizes() as $pixels) {
            Storage::disk('local')->assertExists($user->photoVariantPath($pixels));
        }
    }

    #[Test]
    public function it_refuses_a_file_that_is_not_an_image(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->json('POST', '/api/v1/me/photo', [
            'photo' => UploadedFile::fake()->create('beets.pdf', 10, 'application/pdf'),
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['photo']);
        $this->assertFalse($user->refresh()->hasPhoto());
    }

    #[Test]
    public function it_refuses_an_image_wider_than_the_limit(): void
    {
        Storage::fake('local');

        Sanctum::actingAs(User::factory()->create());

        $response = $this->json('POST', '/api/v1/me/photo', [
            'photo' => UploadedFile::fake()->image('beets.png', 8193, 1),
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['photo']);
    }

    #[Test]
    public function it_tells_why_the_action_refuses_a_photo(): void
    {
        Queue::fake();
        Storage::fake('local');
        $limit = (string) ini_get('memory_limit');

        Sanctum::actingAs(User::factory()->create());

        ini_set('memory_limit', (string) (memory_get_usage(true) + 64 * 1024 * 1024));

        try {
            $response = $this->json('POST', '/api/v1/me/photo', [
                'photo' => UploadedFile::fake()->createWithContent('meredith.jpg', "\xFF\xD8\xFF\xC0\x00\x11\x08".pack('n', 8000).pack('n', 8000)."\x03\x01\x22\x00\x02\x11\x01\x03\x11\x01\xFF\xD9"),
            ]);
        } finally {
            ini_set('memory_limit', $limit);
        }

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['photo' => 'This photo has too many pixels to be processed. Try a smaller one.']);
    }

    #[Test]
    public function it_refuses_an_upload_but_still_removes_the_photo_while_file_upload_is_off(): void
    {
        Queue::fake();
        Storage::fake('local');
        $user = $this->userWithAPhoto();

        $user->account->features()->deactivate('file-upload');
        Feature::flushCache();

        Sanctum::actingAs($user);

        $this->json('POST', '/api/v1/me/photo', [
            'photo' => UploadedFile::fake()->image('dwight.jpg', 400, 400),
        ])->assertNotFound();

        $this->json('DELETE', '/api/v1/me/photo')
            ->assertOk()
            ->assertJsonPath('data.attributes.uploads_available', false);
    }

    #[Test]
    public function it_removes_the_photo(): void
    {
        Queue::fake();
        Storage::fake('local');
        $user = $this->userWithAPhoto();

        Sanctum::actingAs($user);

        $response = $this->json('DELETE', '/api/v1/me/photo');

        $response->assertOk();
        $response->assertJsonPath('data.attributes.has_photo', false);
        $response->assertJsonPath('data.links.photo', null);
        $this->assertFalse($user->refresh()->hasPhoto());
    }

    #[Test]
    public function it_answers_the_same_when_there_is_no_photo_to_remove(): void
    {
        Queue::fake();
        Storage::fake('local');

        Sanctum::actingAs(User::factory()->create());

        $this->json('DELETE', '/api/v1/me/photo')
            ->assertOk()
            ->assertJsonPath('data.attributes.has_photo', false);
    }

    private function userWithAPhoto(): User
    {
        Queue::fake();
        $user = User::factory()->create();

        new UpdateUserPhoto(
            user: $user,
            file: UploadedFile::fake()->image('pam.jpg', 400, 400),
        )->execute();

        return $user->refresh();
    }
}
