<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Resources;

use App\Helpers\FieldValueFormatter;
use App\Helpers\FieldValueInput;
use App\Models\Contact;
use App\Models\Entity;
use App\Models\FieldValue;
use App\Models\LifeEvent;
use App\Models\LifeEventParticipant;
use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;
use Override;

/** @mixin LifeEvent */
class LifeEventResource extends JsonResource
{
    /** @var list<string> */
    public const array RELATIONS = [
        'vault',
        'lifeEventType',
        'group',
        'participants.participant',
        'fieldValues.field.parent',
        'fieldValues.valueListItem',
        'fieldValues.file',
        'fieldValues.relatedContact',
        'fieldValues.relatedEntity',
    ];

    public bool $withSensitive = false;

    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        $reader = $request->user() ?? Auth::user();

        if (! $reader instanceof User) {
            throw new AuthenticationException;
        }

        $formatter = new FieldValueFormatter($reader);

        return [
            'type' => 'life_event',
            'id' => $this->uuid,
            'attributes' => [
                'name' => $this->name,
                'title' => $this->title,
                'life_event_type' => [
                    'id' => $this->lifeEventType->uuid,
                    'name' => $this->lifeEventType->name,
                ],
                'group' => $this->group === null || $this->group->trashed() ? null : [
                    'id' => $this->group->uuid,
                    'name' => $this->group->name,
                ],
                'happened_on' => $this->happened_on->format('Y-m-d'),
                'date_precision' => $this->date_precision->value,
                'ended_on' => $this->ended_on?->format('Y-m-d'),
                'happened_at_time' => $this->happened_at_time === null ? null : mb_substr($this->happened_at_time, 0, 5),
                'timezone' => $this->timezone,
                'duration_in_minutes' => $this->duration_in_minutes,
                'narrative' => $this->narrative,
                'location' => $this->location,
                'user_was_there' => $this->user_was_there,
                'is_in_person' => $this->is_in_person,
                'participants' => $this->participants
                    ->filter(fn (LifeEventParticipant $participation): bool => $participation->participant instanceof Contact)
                    ->map(fn (LifeEventParticipant $participation): array => [
                        'id' => $participation->participant->uuid,
                        'name' => $participation->participant->name,
                        'position' => $participation->position,
                        'role' => $participation->role,
                        'notes' => $participation->notes,
                    ])
                    ->values()
                    ->all(),
                'entity_participants' => $this->participants
                    ->filter(fn (LifeEventParticipant $participation): bool => $participation->participant instanceof Entity)
                    ->map(fn (LifeEventParticipant $participation): array => [
                        'id' => $participation->participant->uuid,
                        'name' => $participation->participant->name,
                        'position' => $participation->position,
                        'role' => $participation->role,
                        'notes' => $participation->notes,
                    ])
                    ->values()
                    ->all(),
                'fields' => $this->fieldValues
                    ->reject(fn (FieldValue $value): bool => $value->is_detached)
                    ->map(fn (FieldValue $value): array => [
                        'field_id' => (string) $value->field_id,
                        'key' => $value->field->key,
                        'label' => $value->field->label,
                        'type' => $value->field->type->value,
                        'row' => $value->field_value_row_id,
                        'value' => $value->field->holdsSensitiveValues() && ! $this->withSensitive ? null : $formatter->format($value),
                        'input' => $value->field->holdsSensitiveValues() && ! $this->withSensitive ? null : FieldValueInput::of($value, $reader->timezone),
                        'is_hidden' => $value->field->holdsSensitiveValues() && ! $this->withSensitive,
                        'file' => $value->field->holdsSensitiveValues() && ! $this->withSensitive ? null : $this->file($value),
                    ])
                    ->values()
                    ->all(),
                'created_from' => $this->created_from->value,
                'deleted_at' => $this->deleted_at?->timestamp,
                'created_at' => $this->created_at->timestamp,
                'updated_at' => $this->updated_at?->timestamp,
            ],
            'links' => [
                'self' => route('api.v1.lifeEvents.show', [$this->vault, $this->resource]),
                'web' => $this->webLocation(),
            ],
        ];
    }

    /** @return array{id: string, name: string, url: string, mime_type: string, size: int, content: string}|null */
    private function file(FieldValue $value): ?array
    {
        $file = $value->file;

        if ($file === null || ! $value->field->type->holdsAFile()) {
            return null;
        }

        return [
            'id' => $file->uuid,
            'name' => $file->original_name,
            'url' => route('files.show', ['vault' => $this->vault, 'file' => $file]),
            'mime_type' => $file->mime_type,
            'size' => $file->size_in_bytes,
            'content' => route('api.v1.lifeEvents.files.content.show', [$this->vault, $this->resource, $file->uuid]),
        ];
    }

    /** A life event has no page of its own: it is read on the timeline of the contact it is recorded for. */
    private function webLocation(): ?string
    {
        $subject = $this->participants->first()?->participant;

        if (! $subject instanceof Contact) {
            return null;
        }

        return route('contacts.show', [$this->vault, $subject]);
    }
}
