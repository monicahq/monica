<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\User;

/**
 * Show the getting started guide to the user, or hide it until they ask for it again. Showing it
 * first completes the steps the account already proves, so nobody is asked for what they have done.
 */
class UpdateGettingStartedGuideVisibility
{
    public function __construct(
        private readonly User $user,
        private readonly bool $showsGuide,
    ) {}

    public function execute(): User
    {
        $this->update();
        $this->completeTheProvenSteps();
        $this->log();

        return $this->user;
    }

    private function update(): void
    {
        $this->user->shows_getting_started_guide = $this->showsGuide;
        $this->user->save();
    }

    private function completeTheProvenSteps(): void
    {
        if (! $this->showsGuide) {
            return;
        }

        new CompleteProvenGettingStartedSteps(user: $this->user)->execute();
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::GettingStartedGuideVisibilityUpdate,
        );
    }
}
