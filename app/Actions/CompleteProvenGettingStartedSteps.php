<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\GettingStartedStepEnum;
use App\Enums\ReminderSourceEnum;
use App\Enums\StructureAppliesToEnum;
use App\Enums\UserActionEnum;
use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\KnowledgeNote;
use App\Models\LifeEvent;
use App\Models\LifeEventType;
use App\Models\Log;
use App\Models\Relationship;
use App\Models\Reminder;
use App\Models\StructureVersion;
use App\Models\Template;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * Complete the steps of the getting started guide the account already proves, from the records it
 * holds or from what the user is known to have done. What cannot be proven stays open.
 */
class CompleteProvenGettingStartedSteps
{
    public function __construct(
        private readonly User $user,
    ) {}

    public function execute(): void
    {
        $completed = $this->user->gettingStartedCompletions->pluck('step');

        foreach (GettingStartedStepEnum::cases() as $step) {
            if ($completed->contains($step) || ! $this->isProven($step)) {
                continue;
            }

            new CompleteGettingStartedStep(user: $this->user, step: $step)->execute();
        }
    }

    private function isProven(GettingStartedStepEnum $step): bool
    {
        $accountId = $this->user->account_id;

        return match ($step) {
            GettingStartedStepEnum::FirstContact => Contact::withTrashed()
                ->where('account_id', $accountId)
                ->where('is_me', false)
                ->where('is_partial', false)
                ->exists(),
            GettingStartedStepEnum::FirstRelationship => Relationship::withTrashed()->where('account_id', $accountId)->exists()
                || $this->hasLogged(UserActionEnum::RelationshipCreation),
            GettingStartedStepEnum::FirstLifeEvent => LifeEvent::withTrashed()->where('account_id', $accountId)->exists()
                || $this->hasLogged(UserActionEnum::LifeEventCreation),
            GettingStartedStepEnum::FirstKeepInTouch => ContactRhythm::query()
                ->whereHas('contact', fn (Builder $query): Builder => $query->where('account_id', $accountId))
                ->exists()
                || $this->hasLogged(UserActionEnum::ContactRhythmCreation),
            GettingStartedStepEnum::FirstManualReminder => Reminder::withTrashed()
                ->where('account_id', $accountId)
                ->where('source', ReminderSourceEnum::Manual)
                ->exists(),
            GettingStartedStepEnum::FirstKnowledgeNote => KnowledgeNote::query()
                ->where('account_id', $accountId)
                ->whereNotNull('body')
                ->exists(),
            GettingStartedStepEnum::CustomLifeEventType => LifeEventType::withTrashed()
                ->where('account_id', $accountId)
                ->where('is_system', false)
                ->exists()
                || $this->hasLogged(UserActionEnum::LifeEventTypeCreation),
            GettingStartedStepEnum::CustomContactTemplate => $this->hasPublishedACustomContactTemplate(),
        };
    }

    private function hasLogged(UserActionEnum $action): bool
    {
        return Log::query()
            ->where('user_id', $this->user->id)
            ->where('action', $action->value)
            ->exists();
    }

    private function hasPublishedACustomContactTemplate(): bool
    {
        return StructureVersion::query()
            ->where('account_id', $this->user->account_id)
            ->whereNotNull('published_at')
            ->whereHas('structure', fn (Builder $query): Builder => $query
                ->where('owner_type', new Template()->getMorphClass())
                ->where('applies_to', StructureAppliesToEnum::Contact))
            ->lazyById()
            ->contains(fn (StructureVersion $version): bool => $version->isACustomContactTemplate());
    }
}
