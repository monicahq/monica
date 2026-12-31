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
        File::query()
            ->whereKey($this->file->id)
            ->where('reference_count', '>', 0)
            ->decrement('reference_count');

        File::query()
            ->whereKey($this->file->id)
            ->where('reference_count', 0)
            ->update(['orphaned_at' => now()]);

        $this->file->refresh();
    }
}
