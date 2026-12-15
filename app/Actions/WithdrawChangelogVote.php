<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Helpers\ChangelogEntries;
use App\Helpers\ChangelogEntry;
use App\Models\ChangelogVote;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Take back a vote on a change of What's new.
 */
class WithdrawChangelogVote
{
    public function __construct(
        private readonly User $user,
        private readonly string $entryId,
    ) {}

    public function execute(): void
    {
        $this->validate();

        ChangelogVote::query()
            ->where('user_id', $this->user->id)
            ->where('entry_id', $this->entryId)
            ->delete();
    }

    private function validate(): void
    {
        if (! app(ChangelogEntries::class)->find($this->entryId) instanceof ChangelogEntry) {
            throw new ModelNotFoundException('This change does not exist.');
        }
    }
}
