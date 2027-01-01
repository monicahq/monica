<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Models\User;

/**
 * Reduce the getting started guide to its title and count, or unfold it again. It is how a panel is
 * left on the screen rather than something that happened in the account, so nothing is logged.
 */
class UpdateGettingStartedGuideMinimization
{
    public function __construct(
        private readonly User $user,
        private readonly bool $isMinimized,
    ) {}

    public function execute(): User
    {
        $this->user->is_getting_started_guide_minimized = $this->isMinimized;
        $this->user->save();

        return $this->user;
    }
}
