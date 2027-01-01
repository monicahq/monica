<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\GettingStartedStepEnum;
use App\Models\GettingStartedCompletion;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Record that the user completed a step of the getting started guide, once the work that completed
 * it is committed. The first completion is the one that stays.
 */
class CompleteGettingStartedStep
{
    public function __construct(
        private readonly User $user,
        private readonly GettingStartedStepEnum $step,
    ) {}

    public function execute(): void
    {
        DB::afterCommit(function (): void {
            $this->complete();
        });
    }

    private function complete(): void
    {
        // The relation is read once per user, so an import writing thousands of contacts asks once.
        if ($this->user->gettingStartedCompletions->contains('step', $this->step)) {
            return;
        }

        GettingStartedCompletion::query()->insertOrIgnore([
            'user_id' => $this->user->id,
            'step' => $this->step->value,
            'completed_at' => now(),
        ]);

        $this->user->unsetRelation('gettingStartedCompletions');
    }
}
