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
 * Make one photo of a possession the main photo, shown large on its page. The photo that was main
 * joins the others.
 */
class SetMainPossessionPhoto
{
    public function __construct(
        private readonly User $user,
        private readonly Possession $possession,
        private readonly File $file,
    ) {}

    public function execute(): void
    {
        $this->validate();
        $this->update();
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

    private function update(): void
    {
        DB::transaction(function (): void {
            Possession::query()->lockForUpdate()->findOrFail($this->possession->id);

            $this->possession->photos()->newPivotStatement()
                ->where('possession_id', $this->possession->id)
                ->update(['is_main' => false]);

            $this->possession->photos()->updateExistingPivot($this->file->id, ['is_main' => true]);
        });

        $this->possession->unsetRelation('photos');
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::PossessionMainPhotoChange,
            vault: $this->possession->vault,
            parameters: ['name' => $this->possession->name],
            loggable: $this->possession,
        );
    }
}
