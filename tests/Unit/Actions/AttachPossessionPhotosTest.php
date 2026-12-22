<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\AttachPossessionPhotos;
use App\Enums\UserActionEnum;
use App\Exceptions\NotEnoughStorageLeft;
use App\Jobs\LogUserAction;
use App\Models\File;
use App\Models\Possession;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class AttachPossessionPhotosTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_scales_the_photo_down_to_webp_and_makes_the_first_one_main(): void
    {
        Queue::fake();
        Storage::fake('local');

        $dwight = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $dwight->account_id]);
        $car = Possession::factory()->create(['vault_id' => $vault->id, 'name' => 'Ford Crown Victoria']);

        $photos = new AttachPossessionPhotos(
            user: $dwight,
            possession: $car,
            uploads: [UploadedFile::fake()->image('front.jpg', 4000, 3000)],
        )->execute();

        $photo = $photos->first();

        $this->assertInstanceOf(File::class, $photo);
        $this->assertDatabaseHas('possession_file', [
            'possession_id' => $car->id,
            'file_id' => $photo->id,
            'is_main' => true,
        ]);
        $this->assertDatabaseHas('files', [
            'id' => $photo->id,
            'vault_id' => $vault->id,
            'original_name' => 'front.webp',
            'mime_type' => 'image/webp',
            'width' => 2048,
            'height' => 1536,
            'reference_count' => 1,
            'orphaned_at' => null,
        ]);

        $stored = getimagesizefromstring((string) Storage::disk('local')->get($photo->path));
        $preview = getimagesizefromstring((string) Storage::disk('local')->get((string) $photo->variantPath(256)));

        $this->assertEquals([2048, 1536, 'image/webp'], [$stored[0], $stored[1], $stored['mime']]);
        $this->assertEquals([256, 256, 'image/webp'], [$preview[0], $preview[1], $preview['mime']]);
        $this->assertEquals($photo->size_in_bytes, $dwight->account->fresh()->storage_used_in_bytes);
        $this->assertEquals([], Storage::disk('local')->allFiles('tmp/possession-photos'));

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::PossessionPhotoAddition
                && $job->parameters === ['name' => 'Ford Crown Victoria']
                && $job->isAbout($car),
        );
    }

    #[Test]
    public function it_adds_several_photos_at_once_after_the_main_one(): void
    {
        Queue::fake();
        Storage::fake('local');

        $dwight = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $dwight->account_id]);
        $car = Possession::factory()->create(['vault_id' => $vault->id]);

        new AttachPossessionPhotos(user: $dwight, possession: $car, uploads: [UploadedFile::fake()->image('front.jpg', 400, 300)])->execute();

        $added = new AttachPossessionPhotos(
            user: $dwight,
            possession: $car,
            uploads: [
                UploadedFile::fake()->image('dashboard.png', 400, 300),
                UploadedFile::fake()->image('scratch.webp', 400, 300),
            ],
        )->execute();

        $this->assertCount(2, $added);
        $this->assertEquals(['front.webp', 'dashboard.webp', 'scratch.webp'], $car->photos()->pluck('original_name')->all());
        $this->assertEquals(1, $car->photos()->wherePivot('is_main', true)->count());

        $this->assertCount(3, Queue::pushed(LogUserAction::class, fn (LogUserAction $job): bool => $job->action === UserActionEnum::PossessionPhotoAddition));
    }

    #[Test]
    public function it_refuses_photos_that_would_take_the_possession_past_ten(): void
    {
        Storage::fake('local');

        $dwight = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $dwight->account_id]);
        $car = Possession::factory()->create(['vault_id' => $vault->id]);
        $car->photos()->attach(File::factory()->image()->count(8)->create(['account_id' => $dwight->account_id, 'vault_id' => $vault->id])->pluck('id')->all());

        try {
            new AttachPossessionPhotos(
                user: $dwight,
                possession: $car,
                uploads: [
                    UploadedFile::fake()->image('a.jpg', 40, 30),
                    UploadedFile::fake()->image('b.jpg', 40, 30),
                    UploadedFile::fake()->image('c.jpg', 40, 30),
                ],
            )->execute();

            $this->fail('Three photos were added to a possession that had room for two.');
        } catch (ValidationException $e) {
            $this->assertEquals(['photos' => ['This possession can take 2 more photos.']], $e->errors());
        }

        $this->assertEquals(8, $car->photos()->count());
    }

    #[Test]
    public function it_destroys_the_photos_already_written_when_one_fails(): void
    {
        Queue::fake();
        Storage::fake('local');

        $dwight = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $dwight->account_id]);
        $car = Possession::factory()->create(['vault_id' => $vault->id]);
        $desk = Possession::factory()->create(['vault_id' => $vault->id]);

        $kept = new AttachPossessionPhotos(user: $dwight, possession: $desk, uploads: [UploadedFile::fake()->image('desk.jpg', 400, 300)])->execute()->first();
        $used = $kept->size_in_bytes;
        $dwight->account->update(['storage_limit_in_bytes' => $used * 2 + intdiv($used, 2)]);

        try {
            new AttachPossessionPhotos(
                user: $dwight,
                possession: $car,
                uploads: [
                    UploadedFile::fake()->image('front.jpg', 400, 300),
                    UploadedFile::fake()->image('back.jpg', 400, 300),
                ],
            )->execute();

            $this->fail('A photo was added past the storage the account is allowed.');
        } catch (NotEnoughStorageLeft) {
            $this->assertEquals(0, $car->photos()->count());
        }

        $this->assertEquals([$kept->id], File::query()->pluck('id')->all());
        $this->assertEquals($used, $dwight->account->fresh()->storage_used_in_bytes);
        $this->assertEqualsCanonicalizing(
            [$kept->path, (string) $kept->variantPath(256)],
            Storage::disk('local')->allFiles(),
        );
    }

    #[Test]
    public function it_refuses_a_photo_when_the_possession_already_holds_ten(): void
    {
        $dwight = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $dwight->account_id]);
        $car = Possession::factory()->create(['vault_id' => $vault->id]);
        $car->photos()->attach(File::factory()->image()->count(10)->create(['account_id' => $dwight->account_id, 'vault_id' => $vault->id])->pluck('id')->all());

        $this->expectException(AuthorizationException::class);

        new AttachPossessionPhotos(user: $dwight, possession: $car, uploads: [UploadedFile::fake()->image('a.jpg', 40, 30)])->execute();
    }

    #[Test]
    public function it_refuses_a_file_that_is_not_a_jpeg_png_or_webp(): void
    {
        Storage::fake('local');

        $dwight = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $dwight->account_id]);
        $car = Possession::factory()->create(['vault_id' => $vault->id]);

        try {
            new AttachPossessionPhotos(
                user: $dwight,
                possession: $car,
                uploads: [UploadedFile::fake()->create('registration.pdf', 4, 'application/pdf')],
            )->execute();

            $this->fail('A PDF was added as a photo.');
        } catch (ValidationException $e) {
            $this->assertEquals(['photos' => ['A photo must be a JPEG, PNG or WebP image.']], $e->errors());
        }

        $this->assertEquals(0, File::query()->count());
    }

    #[Test]
    public function it_refuses_a_possession_of_another_account(): void
    {
        $dwight = User::factory()->create();
        $car = Possession::factory()->create();

        $this->expectException(ModelNotFoundException::class);

        new AttachPossessionPhotos(user: $dwight, possession: $car, uploads: [UploadedFile::fake()->image('a.jpg', 40, 30)])->execute();
    }
}
