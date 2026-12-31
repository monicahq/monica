<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Models\File;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

/**
 * Say that one fewer thing points at a file.
 */
class DetachFile
{
    public function __construct(
        private readonly User $user,
        private readonly File $file,
    ) {}

    public function execute(): File
    {
        $this->validate();
        $this->detach();

        return $this->file;
    }

    private function validate(): void
    {
        if ($this->file->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This file is in another account.');
        }
    }

    private function detach(): void
    {
        DB::transaction(function (): void {
            $file = File::query()->lockForUpdate()->findOrFail($this->file->id);

            if ($file->reference_count > 0) {
                $file->decrement('reference_count');
            }

            if (! $file->isOrphan()) {
                return;
            }

            $file->orphaned_at = now();
            $file->save();
        });

        $this->file->refresh();
    }
}
