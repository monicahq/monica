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
use Illuminate\Support\Facades\DB;

/**
 * Remove a photo from a possession. The file waits out the grace period before it is deleted, like
 * any detached file. When it was the main photo, the earliest added of the others takes its place.
 */
class DetachPossessionPhoto
{
    public function __construct(
        private readonly User $user,
        private readonly Possession $possession,
        private readonly File $file,
    ) {}

    public function execute(): void
    {
        $this->validate();
        $this->detach();
        $this->log();
    }

    private function validate(): void
    {
        if ($this->possession->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This possession is in another account.');
        }

        if (! $this->possession->photos()->whereKey($this->file->id)->exists()) {
            throw new ModelNotFoundException('This photo belongs to another possession.');
        }
    }

    private function detach(): void
    {
        DB::transaction(function (): void {
            Possession::query()->lockForUpdate()->findOrFail($this->possession->id);

            $wasMain = $this->possession->photos()->whereKey($this->file->id)->wherePivot('is_main', true)->exists();

            $this->possession->photos()->detach($this->file);

            new DetachFile(user: $this->user, file: $this->file)->execute();

            if (! $wasMain) {
                return;
            }

            $earliest = $this->possession->photos()->reorder()
                ->orderBy('possession_file.created_at')
                ->orderBy('possession_file.id')
                ->first();

            if ($earliest === null) {
                return;
            }

            $this->possession->photos()->updateExistingPivot($earliest->id, ['is_main' => true]);
        });

        $this->possession->unsetRelation('photos');
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::PossessionPhotoRemoval,
            vault: $this->possession->vault,
            parameters: ['name' => $this->possession->name],
            loggable: $this->possession,
        );
    }
}
