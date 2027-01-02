<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\UserActionEnum;
use App\Helpers\VaultPeople;
use App\Jobs\LogUserAction;
use App\Models\Reminder;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Say whether a reminder creates a task each time it falls due, and who those tasks are assigned to,
 * which is nobody unless somebody is named. Only the dates falling due from now on create one.
 */
class SetReminderTaskGeneration
{
    /** @var Collection<int, User> */
    private Collection $people;

    private bool $hasChanged = false;

    /** @param  list<int|string>  $assignees  ids of the people */
    public function __construct(
        private readonly User $user,
        private readonly Reminder $reminder,
        private readonly bool $requiresAction,
        private readonly array $assignees = [],
    ) {}

    public function execute(): Reminder
    {
        $this->validate();

        DB::transaction(function (): void {
            $this->switch();
            $this->assign();
        });

        $this->log();

        return $this->reminder;
    }

    private function validate(): void
    {
        if ($this->reminder->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This reminder is in another account.');
        }

        if ($this->reminder->remindable_type === new Task()->getMorphClass()) {
            throw ValidationException::withMessages(['requires_action' => __('A reminder about a task cannot create another one.')]);
        }

        $this->people = app(VaultPeople::class)->named($this->reminder->vault, $this->requiresAction ? $this->assignees : []);
    }

    private function switch(): void
    {
        if ($this->requiresAction === ($this->reminder->requires_action_from !== null)) {
            return;
        }

        $this->reminder->requires_action_from = $this->requiresAction ? now() : null;
        $this->reminder->save();
        $this->hasChanged = true;
    }

    private function assign(): void
    {
        $changes = $this->reminder->taskAssignees()->sync($this->people->pluck('id')->all());
        $this->reminder->unsetRelation('taskAssignees');

        $this->hasChanged = $this->hasChanged || $changes['attached'] !== [] || $changes['detached'] !== [];
    }

    private function log(): void
    {
        if (! $this->hasChanged) {
            return;
        }

        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::ReminderUpdate,
            vault: $this->reminder->vault,
            parameters: ['label' => $this->reminder->field->label ?? $this->reminder->name, 'name' => $this->reminder->remindable?->name],
            loggable: $this->reminder,
        );
    }
}
