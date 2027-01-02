<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Resources;

use App\Helpers\ReminderSchedule;
use App\Helpers\VaultPeople;
use App\Models\Contact;
use App\Models\Entity;
use App\Models\Group;
use App\Models\Reminder;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/** @mixin Reminder */
class ReminderResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        $record = $this->remindable;
        $next = $this->is_active ? ReminderSchedule::nextDate($this->resource) : null;

        return [
            'type' => 'reminder',
            'id' => $this->uuid,
            'attributes' => [
                'name' => $this->name,
                'source' => $this->source->value,
                'starts_on' => $this->starts_on?->format('Y-m-d'),
                'field' => $this->field === null ? null : [
                    'key' => $this->field->key,
                    'label' => $this->field->label,
                ],
                'contact' => $record instanceof Contact ? [
                    'id' => $record->uuid,
                    'name' => $record->name,
                ] : null,
                'entity' => $record instanceof Entity ? [
                    'id' => $record->uuid,
                    'name' => $record->name,
                ] : null,
                'group' => $record instanceof Group ? [
                    'id' => $record->uuid,
                    'name' => $record->name,
                ] : null,
                'task' => $record instanceof Task ? [
                    'id' => $record->uuid,
                    'name' => $record->name,
                ] : null,
                'recipients' => $record instanceof Task ? $this->people($this->recipients) : [],
                'notifies_assignees' => $this->notifies_assignees,
                'requires_action' => $this->requires_action_from !== null,
                'task_assignees' => $this->people($this->taskAssignees),
                'cadence' => $this->cadence->value,
                'interval' => $this->frequency_interval,
                'time' => mb_substr($this->time_of_day, 0, 5),
                'timezone' => $this->timezone,
                'is_active' => $this->is_active,
                'inactive_reason' => $this->inactive_reason?->value,
                'next_date' => $next?->format('Y-m-d'),
                'created_at' => $this->created_at->timestamp,
            ],
            'links' => [
                'self' => match (true) {
                    $record instanceof Contact => route('api.v1.contacts.reminders.show', [$this->vault, $record, $this->resource]),
                    $record instanceof Group => route('api.v1.groups.reminders.show', [$this->vault, $record->uuid, $this->resource]),
                    $record instanceof Task => route('api.v1.tasks.reminders.show', [$this->vault, $record, $this->resource]),
                    default => null,
                },
            ],
        ];
    }

    /**
     * @param  Collection<int, User>  $people
     * @return list<array{id: string, name: string}>
     */
    private function people(Collection $people): array
    {
        return $people
            ->filter(fn (User $person): bool => app(VaultPeople::class)->includes($this->vault, $person))
            ->map(fn (User $person): array => ['id' => (string) $person->id, 'name' => $person->name])
            ->values()
            ->all();
    }
}
