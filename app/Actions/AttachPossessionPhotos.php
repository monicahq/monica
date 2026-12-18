<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\File;
use App\Models\Possession;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * Add photos to a possession, up to ten in all. Each photo is scaled down and written as WebP, without
 * its EXIF data, with a square preview beside it; the original is not kept. The first photo of a
 * possession that has none becomes its main photo. When anything fails, the files already written are
 * destroyed and their bytes given back to the account.
 */
class AttachPossessionPhotos
{
    public const array ALLOWED_MIME_TYPES = [
        'image/jpeg',
        'image/png',
        'image/webp',
    ];

    private const string SCRATCH_DIRECTORY = 'tmp/possession-photos';

    /** @var Collection<int, File> */
    private Collection $files;

    /**
     * @param  list<UploadedFile>  $uploads
     */
    public function __construct(
        private readonly User $user,
        private readonly Possession $possession,
        private readonly array $uploads,
    ) {}

    /** @return Collection<int, File> */
    public function execute(): Collection
    {
        $this->validate();

        $this->files = collect();

        try {
            $this->store();
            $this->attach();
        } catch (Throwable $e) {
            $this->discard();

            throw $e;
        }

        $this->log();

        return $this->files;
    }

    private function validate(): void
    {
        if ($this->possession->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This possession is in another account.');
        }

        $this->user->authorize('addPhoto', $this->possession);

        foreach ($this->uploads as $upload) {
            if (! in_array($upload->getMimeType(), self::ALLOWED_MIME_TYPES, true)) {
                throw ValidationException::withMessages([
                    'photos' => __('A photo must be a JPEG, PNG or WebP image.'),
                ]);
            }
        }

        $this->refuseIfOverTheLimit($this->possession->photos()->count());
    }

    private function store(): void
    {
        foreach ($this->uploads as $upload) {
            $this->storeOne($upload);
        }
    }

    private function storeOne(UploadedFile $upload): void
    {
        $scratch = new ResizeImage(
            file: $upload,
            width: Possession::PHOTO_MAX_SIDE_IN_PIXELS,
            height: Possession::PHOTO_MAX_SIDE_IN_PIXELS,
            path: self::SCRATCH_DIRECTORY,
            name: Str::uuid()->toString().'.webp',
            disk: 'local',
            crop: false,
        )->execute();

        try {
            $file = new CreateFile(
                user: $this->user,
                upload: new UploadedFile(
                    path: Storage::disk('local')->path($scratch),
                    originalName: pathinfo($upload->getClientOriginalName(), PATHINFO_FILENAME).'.webp',
                    mimeType: 'image/webp',
                    test: true,
                ),
                vault: $this->possession->vault,
            )->execute();
        } finally {
            Storage::disk('local')->delete($scratch);
        }

        $pixels = Possession::PHOTO_PREVIEW_PIXELS;
        $suffix = "_{$pixels}";

        $file->variants = [['suffix' => $suffix, 'pixels' => $pixels]];
        $file->save();

        $this->files->push($file);

        new ResizeImage(
            file: $upload,
            width: $pixels,
            height: $pixels,
            path: dirname($file->path),
            name: basename($file->path).$suffix,
            disk: $file->disk,
        )->execute();
    }

    private function attach(): void
    {
        DB::transaction(function (): void {
            $possession = Possession::query()->lockForUpdate()->findOrFail($this->possession->id);

            $this->refuseIfOverTheLimit($possession->photos()->count());

            $needsMain = ! $possession->photos()->wherePivot('is_main', true)->exists();

            foreach ($this->files as $index => $file) {
                $possession->photos()->attach($file, ['is_main' => $needsMain && $index === 0]);

                new AttachFile(user: $this->user, file: $file)->execute();
            }
        });

        $this->possession->unsetRelation('photos');
    }

    private function refuseIfOverTheLimit(int $count): void
    {
        $room = Possession::MAX_PHOTOS - $count;

        if (count($this->uploads) <= $room) {
            return;
        }

        throw ValidationException::withMessages([
            'photos' => trans_choice('This possession can take :count more photo.|This possession can take :count more photos.', $room),
        ]);
    }

    private function discard(): void
    {
        foreach ($this->files as $file) {
            new DestroyFile(account: $this->user->account, file: $file->refresh(), user: $this->user)->execute();
        }
    }

    private function log(): void
    {
        $this->files->each(function (): void {
            LogUserAction::dispatch(
                account: $this->user->account,
                user: $this->user,
                action: UserActionEnum::PossessionPhotoAddition,
                vault: $this->possession->vault,
                parameters: ['name' => $this->possession->name],
                loggable: $this->possession,
            );
        });
    }
}
