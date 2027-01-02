<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Settings\Account\Logs;

use App\Models\EmailSent;
use App\Models\User;
use Illuminate\Contracts\Pagination\CursorPaginator;

class EmailsSentViewModel
{
    private const int PER_PAGE = 10;

    /** @var CursorPaginator<int, EmailSent>|null */
    private ?CursorPaginator $emailsSent = null;

    public function __construct(
        private readonly User $user,
    ) {}

    /** @return CursorPaginator<int, EmailSent> */
    public function emailsSent(): CursorPaginator
    {
        return $this->emailsSent ??= $this->user->emailsSent()
            ->latest('sent_at')
            ->latest('id')
            ->cursorPaginate(self::PER_PAGE);
    }

    public function user(): User
    {
        return $this->user;
    }
}
