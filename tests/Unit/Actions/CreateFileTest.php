<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\CreateFile;
use App\Enums\UserActionEnum;
use App\Exceptions\NotEnoughStorageLeft;
use App\Jobs\LogUserAction;
use App\Models\File;
use App\Models\StripeOrder;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use GdImage;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\TestCase;

final class CreateFileTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_writes_the_file_and_says_what_it_is(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $file = new CreateFile(
            user: $user,
            upload: UploadedFile::fake()->create('contract.pdf', 4, 'application/pdf'),
            vault: $vault,
        )->execute();

        $this->assertInstanceOf(File::class, $file);
        $this->assertEquals($user->account_id, $file->account_id);
        $this->assertEquals($vault->id, $file->vault_id);
        $this->assertEquals('contract.pdf', $file->original_name);
        $this->assertEquals('application/pdf', $file->mime_type);
        $this->assertEquals(4096, $file->size_in_bytes);
        $this->assertSame(64, mb_strlen($file->checksum));
        $this->assertEquals($user->id, $file->uploaded_by_user_id);

        Storage::disk('local')->assertExists($file->path);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::FileUpload
                && $job->account->id === $user->account_id
                && $job->parameters === ['name' => 'contract.pdf'],
        );
    }

    #[Test]
    public function it_writes_it_under_the_account_and_the_vault(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $file = new CreateFile(
            user: $user,
            upload: UploadedFile::fake()->create('contract.pdf', 1),
            vault: $vault,
        )->execute();

        $this->assertStringStartsWith("accounts/{$user->account_id}/vaults/{$vault->id}/", $file->path);
        $this->assertStringNotContainsString('contract', $file->path);
    }

    #[Test]
    public function it_writes_a_file_of_the_account_under_no_vault(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();

        $file = new CreateFile(user: $user, upload: UploadedFile::fake()->create('scan.pdf', 1))->execute();

        $this->assertNull($file->vault_id);
        $this->assertStringStartsWith("accounts/{$user->account_id}/", $file->path);
    }

    #[Test]
    public function it_counts_the_bytes_against_the_account(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();

        new CreateFile(user: $user, upload: UploadedFile::fake()->create('scan.pdf', 3))->execute();

        $this->assertEquals(3072, $user->account->fresh()->storage_used_in_bytes);
    }

    #[Test]
    public function it_arrives_pointing_at_nothing(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();

        $file = new CreateFile(user: $user, upload: UploadedFile::fake()->create('scan.pdf', 1))->execute();

        $this->assertEquals(0, $file->reference_count);
        $this->assertInstanceOf(CarbonImmutable::class, $file->orphaned_at);
    }

    #[Test]
    public function it_reads_how_big_a_picture_is(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();

        $file = new CreateFile(
            user: $user,
            upload: UploadedFile::fake()->image('photo.jpg', 320, 200),
        )->execute();

        $this->assertEquals(320, $file->width);
        $this->assertEquals(200, $file->height);
    }

    #[Test]
    public function it_leaves_a_document_without_dimensions(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();

        $file = new CreateFile(user: $user, upload: UploadedFile::fake()->create('scan.pdf', 1))->execute();

        $this->assertNull($file->width);
        $this->assertNull($file->height);
    }

    #[Test]
    public function it_shrinks_a_large_photo_into_a_smaller_webp(): void
    {
        Queue::fake();
        Storage::fake('local');
        config(['monica.photo_max_side_in_pixels' => 500]);

        $user = User::factory()->create();
        $upload = UploadedFile::fake()->image('desk.jpg', 1500, 1000);
        $original = (string) file_get_contents($upload->getRealPath());

        $file = new CreateFile(user: $user, upload: $upload, shrinkPhoto: true)->execute();

        $stored = Storage::disk('local')->get($file->path);
        $size = getimagesizefromstring($stored);

        $this->assertSame('image/webp', $file->mime_type);
        $this->assertSame('desk.webp', $file->original_name);
        $this->assertSame(IMAGETYPE_WEBP, $size[2]);
        $this->assertSame(500, $size[0]);
        $this->assertSame(500, $file->width);
        $this->assertSame($size[1], $file->height);
        $this->assertLessThan(strlen($original), strlen($stored));
        $this->assertSame(strlen($stored), $file->size_in_bytes);
        $this->assertSame(hash('sha256', $stored), $file->checksum);
        $this->assertSame(strlen($stored), $user->account->fresh()->storage_used_in_bytes);
    }

    #[Test]
    public function it_shrinks_a_photo_taken_sideways_and_turns_it_upright(): void
    {
        Queue::fake();
        Storage::fake('local');
        config(['monica.photo_max_side_in_pixels' => 500]);

        $file = new CreateFile(
            user: User::factory()->create(),
            upload: $this->photoTakenSideways(width: 1500, height: 750),
            shrinkPhoto: true,
        )->execute();

        $webp = imagecreatefromstring((string) Storage::disk('local')->get($file->path));

        $this->assertNotFalse($webp);
        $this->assertSame(250, imagesx($webp));
        $this->assertSame(500, imagesy($webp));
        $this->assertSame(250, $file->width);
        $this->assertSame(500, $file->height);
        $this->assertSame('red', $this->colourAt($webp, 125, 20));
        $this->assertSame('blue', $this->colourAt($webp, 125, 480));
    }

    #[Test]
    public function it_shrinks_a_photo_taken_sideways_without_holding_two_copies_of_it_in_memory(): void
    {
        Queue::fake();
        Storage::fake('local');
        config(['monica.photo_max_side_in_pixels' => 1000]);

        $user = User::factory()->create();
        $photo = $this->photoTakenSideways(width: 3000, height: 2000);

        gc_collect_cycles();
        memory_reset_peak_usage();
        $before = memory_get_usage();

        $file = new CreateFile(user: $user, upload: $photo, shrinkPhoto: true)->execute();

        $this->assertLessThan(3000 * 2000 * 4 * 2, memory_get_peak_usage() - $before);
        $this->assertSame('image/webp', $file->mime_type);
    }

    #[Test]
    public function it_never_makes_a_photo_larger(): void
    {
        Queue::fake();
        Storage::fake('local');
        config(['monica.photo_max_side_in_pixels' => 190]);

        $image = imagecreatetruecolor(200, 200);

        for ($x = 0; $x < 200; $x++) {
            for ($y = 0; $y < 200; $y++) {
                imagesetpixel($image, $x, $y, (int) imagecolorallocate($image, $x, $y, ($x * $y) % 256));
            }
        }

        ob_start();
        imagewebp($image, null, 1);
        $original = (string) ob_get_clean();

        $file = new CreateFile(
            user: User::factory()->create(),
            upload: UploadedFile::fake()->createWithContent('gradient.webp', $original),
            shrinkPhoto: true,
        )->execute();

        $this->assertSame($original, Storage::disk('local')->get($file->path));
        $this->assertSame('gradient.webp', $file->original_name);
        $this->assertSame(strlen($original), $file->size_in_bytes);
    }

    #[Test]
    public function it_keeps_a_photo_within_the_limit_as_it_was(): void
    {
        Queue::fake();
        Storage::fake('local');
        config(['monica.photo_max_side_in_pixels' => 2560]);

        $upload = UploadedFile::fake()->image('desk.jpg', 1500, 1000);
        $original = (string) file_get_contents($upload->getRealPath());

        $file = new CreateFile(user: User::factory()->create(), upload: $upload, shrinkPhoto: true)->execute();

        $this->assertSame($original, Storage::disk('local')->get($file->path));
        $this->assertSame(hash('sha256', $original), $file->checksum);
        $this->assertSame('desk.jpg', $file->original_name);
        $this->assertSame('image/jpeg', $file->mime_type);
        $this->assertSame(1500, $file->width);
    }

    #[Test]
    public function it_keeps_the_bytes_of_anything_that_is_not_a_photo(): void
    {
        Queue::fake();
        Storage::fake('local');
        config(['monica.photo_max_side_in_pixels' => 500]);

        $upload = UploadedFile::fake()->image('desk.jpg', 1500, 1000);
        $original = (string) file_get_contents($upload->getRealPath());

        $file = new CreateFile(user: User::factory()->create(), upload: $upload)->execute();

        $this->assertSame($original, Storage::disk('local')->get($file->path));
        $this->assertSame('image/jpeg', $file->mime_type);
        $this->assertSame(1500, $file->width);
    }

    #[Test]
    #[DataProvider('unsetLimits')]
    public function it_keeps_a_photo_as_it_was_when_no_limit_is_set(mixed $limit): void
    {
        Queue::fake();
        Storage::fake('local');
        config(['monica.photo_max_side_in_pixels' => $limit]);

        $upload = UploadedFile::fake()->image('desk.jpg', 1500, 1000);
        $original = (string) file_get_contents($upload->getRealPath());

        $file = new CreateFile(user: User::factory()->create(), upload: $upload, shrinkPhoto: true)->execute();

        $this->assertSame($original, Storage::disk('local')->get($file->path));
        $this->assertSame(hash('sha256', $original), $file->checksum);
        $this->assertSame(strlen($original), $file->size_in_bytes);
        $this->assertSame('desk.jpg', $file->original_name);
        $this->assertSame('image/jpeg', $file->mime_type);
    }

    /** @return array<string, array{mixed}> */
    public static function unsetLimits(): array
    {
        return [
            'zero' => [0],
            'empty' => [''],
            'unset' => [null],
        ];
    }

    #[Test]
    public function it_keeps_a_large_photo_as_it_was_on_an_instance_that_sets_nothing(): void
    {
        Queue::fake();
        Storage::fake('local');

        $this->assertSame(0, config('monica.photo_max_side_in_pixels'));

        $upload = UploadedFile::fake()->image('desk.jpg', 3000, 2000);
        $original = (string) file_get_contents($upload->getRealPath());

        $file = new CreateFile(user: User::factory()->create(), upload: $upload, shrinkPhoto: true)->execute();

        $this->assertSame($original, Storage::disk('local')->get($file->path));
        $this->assertSame('image/jpeg', $file->mime_type);
        $this->assertSame(3000, $file->width);
    }

    #[Test]
    public function it_keeps_a_gif_as_it_was(): void
    {
        Queue::fake();
        Storage::fake('local');
        config(['monica.photo_max_side_in_pixels' => 500]);

        $upload = UploadedFile::fake()->image('dance.gif', 1200, 800);
        $original = (string) file_get_contents($upload->getRealPath());

        $file = new CreateFile(user: User::factory()->create(), upload: $upload, shrinkPhoto: true)->execute();

        $this->assertSame($original, Storage::disk('local')->get($file->path));
        $this->assertSame('image/gif', $file->mime_type);
        $this->assertSame(1200, $file->width);
    }

    #[Test]
    public function it_refuses_a_file_the_account_has_no_room_for(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();
        $user->account->update(['storage_limit_in_bytes' => 1024, 'storage_used_in_bytes' => 512]);

        $this->expectException(NotEnoughStorageLeft::class);

        try {
            new CreateFile(user: $user, upload: UploadedFile::fake()->create('scan.pdf', 2))->execute();
        } finally {
            $this->assertEquals(0, File::query()->count());
            $this->assertEquals(512, $user->account->fresh()->storage_used_in_bytes);
        }
    }

    #[Test]
    public function it_measures_the_room_left_after_uploads_that_finished_meanwhile(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();
        $user->account->update(['storage_limit_in_bytes' => 4096, 'storage_used_in_bytes' => 0]);
        DB::table('accounts')->where('id', $user->account_id)->update(['storage_used_in_bytes' => 3072]);

        $this->expectException(NotEnoughStorageLeft::class);

        try {
            new CreateFile(user: $user, upload: UploadedFile::fake()->create('scan.pdf', 2))->execute();
        } finally {
            $this->assertEquals(0, File::query()->count());
            $this->assertSame([], Storage::disk('local')->allFiles());
        }
    }

    #[Test]
    public function it_measures_a_paid_account_against_the_paid_ceiling(): void
    {
        Queue::fake();
        Storage::fake();
        config(['monica.paid_storage_limit_in_bytes' => 3072]);

        $user = User::factory()->create();
        $user->account->update([
            'storage_limit_in_bytes' => 1024,
            'storage_used_in_bytes' => 512,
        ]);
        StripeOrder::factory()->settled()->create(['account_id' => $user->account_id]);

        $file = new CreateFile(user: $user, upload: UploadedFile::fake()->create('scan.pdf', 2))->execute();

        $this->assertInstanceOf(File::class, $file);
        $this->assertEquals(1024, $user->account->fresh()->storage_limit_in_bytes);
        $this->assertEquals(3072, $user->account->fresh()->storageLimitInBytes());
    }

    #[Test]
    public function it_refuses_a_paid_account_past_the_paid_ceiling(): void
    {
        Queue::fake();
        Storage::fake();
        config(['monica.paid_storage_limit_in_bytes' => 3072]);

        $this->expectException(NotEnoughStorageLeft::class);

        $user = User::factory()->create();
        $user->account->update([
            'storage_limit_in_bytes' => 1024,
            'storage_used_in_bytes' => 3000,
        ]);
        StripeOrder::factory()->settled()->create(['account_id' => $user->account_id]);

        try {
            new CreateFile(user: $user, upload: UploadedFile::fake()->create('scan.pdf', 2))->execute();
        } finally {
            $this->assertEquals(0, File::query()->count());
        }
    }

    #[Test]
    public function it_never_meters_an_account_with_no_ceiling(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();
        $user->account->update(['storage_limit_in_bytes' => null]);

        $file = new CreateFile(user: $user, upload: UploadedFile::fake()->create('scan.pdf', 500))->execute();

        $this->assertInstanceOf(File::class, $file);
    }

    #[Test]
    public function it_refuses_a_vault_in_another_account(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();
        $elsewhere = Vault::factory()->create();

        $this->expectException(ModelNotFoundException::class);

        new CreateFile(
            user: $user,
            upload: UploadedFile::fake()->create('scan.pdf', 1),
            vault: $elsewhere,
        )->execute();
    }

    #[Test]
    public function it_removes_the_stored_bytes_when_the_work_around_it_is_rolled_back(): void
    {
        Queue::fake();
        Storage::fake('local');

        $angela = User::factory()->create();

        try {
            DB::transaction(function () use ($angela): never {
                new CreateFile(user: $angela, upload: UploadedFile::fake()->create('party-planning.pdf', 4, 'application/pdf'))->execute();

                throw new RuntimeException('The party planning committee was dissolved.');
            });
        } catch (RuntimeException) {
            $this->assertSame([], Storage::disk('local')->allFiles());
        }
    }

    private function photoTakenSideways(int $width, int $height): UploadedFile
    {
        $image = imagecreatetruecolor($width, $height);
        imagefilledrectangle($image, 0, 0, intdiv($width, 2) - 1, $height - 1, (int) imagecolorallocate($image, 255, 0, 0));
        imagefilledrectangle($image, intdiv($width, 2), 0, $width - 1, $height - 1, (int) imagecolorallocate($image, 0, 0, 255));

        ob_start();
        imagejpeg($image, null, 95);
        $jpeg = (string) ob_get_clean();

        $tiff = "MM\x00\x2A\x00\x00\x00\x08\x00\x01\x01\x12\x00\x03\x00\x00\x00\x01".pack('n', 6)."\x00\x00\x00\x00\x00\x00";
        $exif = "\xFF\xE1".pack('n', strlen($tiff) + 8)."Exif\x00\x00{$tiff}";

        return UploadedFile::fake()->createWithContent('kelly.jpg', substr($jpeg, 0, 2).$exif.substr($jpeg, 2));
    }

    private function colourAt(GdImage $image, int $x, int $y): string
    {
        $rgb = imagecolorat($image, $x, $y);

        return match (true) {
            ($rgb >> 16 & 255) > 200 && ($rgb & 255) < 60 => 'red',
            ($rgb & 255) > 200 && ($rgb >> 16 & 255) < 60 => 'blue',
            default => 'neither',
        };
    }
}
