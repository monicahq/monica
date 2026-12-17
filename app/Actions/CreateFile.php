<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\UserActionEnum;
use App\Exceptions\NotEnoughStorageLeft;
use App\Helpers\ImageDecodingMemory;
use App\Jobs\LogUserAction;
use App\Models\Account;
use App\Models\File;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;
use Throwable;

/**
 * Put an uploaded file where it belongs and write down that it is there. A photo larger than the
 * configured side is kept scaled down as WebP, unless it is animated or that would not make it smaller.
 */
class CreateFile
{
    private File $file;

    private string $path;

    public function __construct(
        private readonly User $user,
        private readonly UploadedFile $upload,
        private readonly ?Vault $vault = null,
        private readonly bool $shrinkPhoto = false,
    ) {}

    public function execute(): File
    {
        $this->validate();
        $this->store();
        $this->log();

        return $this->file;
    }

    private function validate(): void
    {
        if ($this->vault !== null && $this->vault->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This vault is in another account.');
        }
    }

    private function store(): void
    {
        $disk = (string) config('filesystems.default');
        $directory = File::directoryFor($this->user->account_id, $this->vault?->id);
        $name = Str::uuid()->toString();

        $shrunk = $this->shrinkPhoto ? $this->shrunk() : null;

        if ($shrunk === null) {
            $this->path = $this->upload->storeAs($directory, $name, ['disk' => $disk]);
        } else {
            $this->path = "{$directory}/{$name}";
            Storage::disk($disk)->put($this->path, $shrunk);
        }

        $size = $shrunk === null ? (int) $this->upload->getSize() : strlen($shrunk);
        $dimensions = $this->dimensions($shrunk);

        DB::transaction(function () use ($disk, $size, $dimensions, $shrunk): void {
            DB::afterRollBack(fn (): bool => Storage::disk($disk)->delete($this->path));

            $account = Account::query()->lockForUpdate()->findOrFail($this->user->account_id);

            if ($account->isMetered() && $account->storage_used_in_bytes + $size > $account->storageLimitInBytes()) {
                throw new NotEnoughStorageLeft(__('This file would take the account past the storage it is allowed.'));
            }

            $this->file = File::query()->create([
                'account_id' => $this->user->account_id,
                'vault_id' => $this->vault?->id,
                'disk' => $disk,
                'path' => $this->path,
                'original_name' => $shrunk === null
                    ? $this->upload->getClientOriginalName()
                    : pathinfo($this->upload->getClientOriginalName(), PATHINFO_FILENAME).'.webp',
                'mime_type' => $shrunk === null ? (string) $this->upload->getMimeType() : 'image/webp',
                'size_in_bytes' => $size,
                'checksum' => $shrunk === null ? (string) hash_file('sha256', (string) $this->upload->getRealPath()) : hash('sha256', $shrunk),
                'width' => $dimensions[0],
                'height' => $dimensions[1],
                'variants' => null,
                'reference_count' => 0,
                'orphaned_at' => now(),
                'uploaded_by_user_id' => $this->user->id,
            ]);

            $account->increment('storage_used_in_bytes', $size);
        });
    }

    private function shrunk(): ?string
    {
        $limit = (int) config('monica.photo_max_side_in_pixels');
        $path = (string) $this->upload->getRealPath();
        $size = @getimagesize($path);

        if ($limit < 1 || $size === false || ! in_array($size[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
            return null;
        }

        $longest = max($size[0], $size[1]);

        if ($longest <= $limit || $longest > ResizeImage::MAX_SIDE_IN_PIXELS) {
            return null;
        }

        $original = (string) file_get_contents($path);

        if ($size[2] !== IMAGETYPE_JPEG && (str_contains($original, 'acTL') || str_contains($original, 'ANIM'))) {
            return null;
        }

        $pixels = $size[0] * $size[1];
        $scaledPixels = (int) ceil($pixels * ($limit / $longest) ** 2);

        if (! ImageDecodingMemory::isAvailableFor($pixels + $scaledPixels)) {
            return null;
        }

        try {
            $webp = ImageManager::usingDriver(Driver::class, autoOrientation: false)
                ->decodePath($path)
                ->scaleDown($limit, $limit)
                ->orient()
                ->encode(new WebpEncoder(quality: ResizeImage::QUALITY))
                ->toString();
        } catch (Throwable) {
            return null;
        }

        return strlen($webp) < strlen($original) ? $webp : null;
    }

    /** @return array{0: int|null, 1: int|null} */
    private function dimensions(?string $shrunk): array
    {
        if ($shrunk === null && ! str_starts_with((string) $this->upload->getMimeType(), 'image/')) {
            return [null, null];
        }

        $size = $shrunk === null
            ? @getimagesize((string) $this->upload->getRealPath())
            : @getimagesizefromstring($shrunk);

        return $size === false ? [null, null] : [$size[0], $size[1]];
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::FileUpload,
            vault: $this->vault,
            parameters: ['name' => $this->file->original_name],
            loggable: $this->file,
        );
    }
}
