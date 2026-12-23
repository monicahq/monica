<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Exceptions\CannotAbsorbTheMeContact;
use App\Exceptions\CannotMergeAContactWithItself;
use App\Exceptions\VaultIsBeingImportedInto;
use App\Models\Contact;
use App\Models\ContactNameRepresentation;
use App\Models\FieldValue;
use App\Models\FieldValueRow;
use App\Models\GroupMember;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Work out what merging one contact into another would do, without doing any of it.
 *
 * Whatever it answers is what the merge is then allowed to write. The fingerprint covers both
 * contacts and every value they carry, so a merge confirmed after somebody edited either of them
 * underneath the preview is refused.
 */
class PreviewContactMerge
{
    public const string AVATAR_KEY = '@avatar';

    public const string DISPLAY_NAME_KEY = '@display_name';

    /** @var Collection<int, FieldValue>|null */
    private ?Collection $values = null;

    /** @var Collection<int, FieldValueRow>|null */
    private ?Collection $rows = null;

    /** @var Collection<int, GroupMember>|null */
    private ?Collection $memberships = null;

    /** @var array<int, Collection<int, ContactNameRepresentation>> */
    private array $nameRepresentations = [];

    public function __construct(
        private readonly User $user,
        private readonly Contact $kept,
        private readonly Contact $absorbed,
    ) {}

    /**
     * @return array{
     *     kept: array{uuid: string, name: string},
     *     other: array{uuid: string, name: string},
     *     conflicts: list<array{field_key: string, field_id: int|null, label: string, row: int|null, kept_value: string, other_value: string}>,
     *     moves: list<array{kind: string, count: int}>,
     *     collisions: list<array{kind: string, field_key: string, row: int}>,
     *     set_aside: list<array{field_key: string, label: string, reason: string}>,
     *     folds: list<array{group: string, name: string}>,
     *     fingerprint: string,
     * }
     */
    public function execute(): array
    {
        $this->validate();

        return [
            'kept' => ['uuid' => $this->kept->uuid, 'name' => $this->kept->name],
            'other' => ['uuid' => $this->absorbed->uuid, 'name' => $this->absorbed->name],
            'conflicts' => $this->conflicts(),
            'moves' => $this->moves(),
            'collisions' => $this->collisions(),
            'set_aside' => $this->setAside(),
            'folds' => $this->folds(),
            'fingerprint' => $this->fingerprint(),
        ];
    }

    private function validate(): void
    {
        if ($this->kept->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This contact is in another account.');
        }

        if ($this->absorbed->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This contact is in another account.');
        }

        if ($this->kept->vault_id !== $this->absorbed->vault_id) {
            throw new ModelNotFoundException('These two contacts are in different vaults.');
        }

        if ($this->kept->id === $this->absorbed->id) {
            throw new CannotMergeAContactWithItself('A contact cannot be merged with itself.');
        }

        if ($this->absorbed->is_me) {
            throw new CannotAbsorbTheMeContact('The contact representing you cannot be absorbed into another.');
        }

        if ($this->kept->vault->isBeingImportedInto()) {
            throw new VaultIsBeingImportedInto(__('An import is writing into this vault. Merge these contacts once it has finished.'));
        }
    }

    /** @return list<array{field_key: string, field_id: int|null, label: string, row: int|null, kept_value: string, other_value: string}> */
    private function conflicts(): array
    {
        $conflicts = [];

        if ($this->kept->avatar_file_id !== null && $this->absorbed->avatar_file_id !== null) {
            $conflicts[] = [
                'field_key' => self::AVATAR_KEY,
                'field_id' => null,
                'label' => __('Photo'),
                'row' => null,
                'kept_value' => __('the photo it has now'),
                'other_value' => __('the photo of :name', ['name' => $this->absorbed->name]),
            ];
        }

        if ($this->kept->display_name_representation_id !== null
            && $this->absorbed->display_name_representation_id !== null
            && $this->kept->name !== $this->absorbed->name) {
            $conflicts[] = [
                'field_key' => self::DISPLAY_NAME_KEY,
                'field_id' => null,
                'label' => __('Name shown'),
                'row' => null,
                'kept_value' => $this->kept->name,
                'other_value' => $this->absorbed->name,
            ];
        }

        $mine = $this->singleValues($this->kept);

        foreach ($this->singleValues($this->absorbed) as $fieldId => $theirs) {
            if (! isset($mine[$fieldId])) {
                continue;
            }

            if ($this->reads($mine[$fieldId]) === $this->reads($theirs)) {
                continue;
            }

            $conflicts[] = [
                'field_key' => $theirs->field_key,
                'field_id' => $fieldId,
                'label' => $theirs->field->label,
                'row' => null,
                'kept_value' => $this->reads($mine[$fieldId]),
                'other_value' => $this->reads($theirs),
            ];
        }

        return $conflicts;
    }

    /** @return list<array{kind: string, count: int}> */
    private function moves(): array
    {
        $carried = $this->fieldsTheSurvivorCarries();
        $mine = $this->singleValues($this->kept);

        $values = $this->attachedValues($this->absorbed)
            ->filter(fn (FieldValue $value): bool => in_array($value->field_id, $carried, true))
            ->reject(fn (FieldValue $value): bool => $value->field_value_row_id === null && isset($mine[$value->field_id]))
            ->count();

        $kept = $this->nameRepresentations($this->kept)->map->toComparable()->all();
        $names = $this->nameRepresentations($this->absorbed)
            ->reject(fn (ContactNameRepresentation $representation): bool => in_array($representation->toComparable(), $kept, true))
            ->count();

        $moves = [
            ['kind' => 'name_representation', 'count' => $names],
            ['kind' => 'field_value', 'count' => $values],
            ['kind' => 'field_value_row', 'count' => $this->rows($this->absorbed)->count()],
            ['kind' => 'reminder', 'count' => $this->absorbed->reminders()->count()],
            ['kind' => 'share_link', 'count' => $this->absorbed->shareLinks()->count()],
            ['kind' => 'group_membership', 'count' => $this->memberships($this->absorbed)->count() - count($this->folds())],
            ['kind' => 'relation_pointer', 'count' => FieldValue::query()
                ->where('related_contact_id', $this->absorbed->id)
                ->count()],
        ];

        return array_values(array_filter($moves, fn (array $move): bool => $move['count'] > 0));
    }

    /** @return list<array{kind: string, field_key: string, row: int}> */
    private function collisions(): array
    {
        $mine = $this->rows($this->kept)
            ->mapWithKeys(fn (FieldValueRow $row): array => [$this->rowReads($row) => true])
            ->all();

        return $this->rows($this->absorbed)
            ->filter(fn (FieldValueRow $row): bool => isset($mine[$this->rowReads($row)]))
            ->map(fn (FieldValueRow $row): array => [
                'kind' => 'field_value_row',
                'field_key' => $row->field->key,
                'row' => $row->id,
            ])
            ->values()
            ->all();
    }

    /** @return list<array{field_key: string, label: string, reason: string}> */
    private function setAside(): array
    {
        $carried = $this->fieldsTheSurvivorCarries();

        return $this->attachedValues($this->absorbed)
            ->reject(fn (FieldValue $value): bool => in_array($value->field_id, $carried, true))
            ->map(fn (FieldValue $value): array => [
                'field_key' => $value->field_key,
                'label' => $value->field->label,
                'reason' => __('no such field on the surviving structure'),
            ])
            ->unique('field_key')
            ->values()
            ->all();
    }

    /** @return list<array{group: string, name: string}> */
    private function folds(): array
    {
        return once(function (): array {
            $mine = $this->memberships($this->kept)
                ->filter(fn (GroupMember $membership): bool => $membership->isCurrent())
                ->keyBy('group_id');

            return $this->memberships($this->absorbed)
                ->filter(fn (GroupMember $membership): bool => $membership->isCurrent() && $mine->has($membership->group_id))
                ->map(fn (GroupMember $membership): array => [
                    'group' => $membership->group->uuid,
                    'name' => $membership->group->name,
                ])
                ->values()
                ->all();
        });
    }

    private function fingerprint(): string
    {
        $parts = [];

        foreach ([$this->kept, $this->absorbed] as $contact) {
            $parts[] = "{$contact->id}:{$contact->sort_name}:{$contact->avatar_file_id}:{$contact->structure_version_id}:{$contact->display_name_representation_id}";

            foreach ($this->nameRepresentations($contact) as $representation) {
                $parts[] = "{$representation->uuid}=".json_encode($representation->toComparable());
            }

            foreach ($this->attachedValues($contact)->sortBy('id') as $value) {
                $parts[] = "{$value->id}={$this->reads($value)}";
            }

            foreach ($this->memberships($contact) as $membership) {
                $parts[] = "{$membership->uuid}={$membership->group_id}:{$membership->left_on?->toDateString()}";
            }
        }

        return hash_hmac('sha256', implode('|', $parts), (string) config('app.key'));
    }

    /** @return list<int> */
    private function fieldsTheSurvivorCarries(): array
    {
        return once(fn (): array => $this->kept->structureVersion->assembly
            ->flatMap(fn ($row): array => $row->sectionVersion->fields->pluck('id')->all())
            ->all());
    }

    /** @return Collection<int, FieldValue> */
    private function attachedValues(Contact $contact): Collection
    {
        return $this->values()
            ->where('valuable_id', $contact->id)
            ->where('is_detached', false)
            ->values();
    }

    /** @return array<int, FieldValue> */
    private function singleValues(Contact $contact): array
    {
        return $this->attachedValues($contact)
            ->filter(fn (FieldValue $value): bool => $value->field_value_row_id === null)
            ->keyBy('field_id')
            ->all();
    }

    /** @return Collection<int, FieldValueRow> */
    private function rows(Contact $contact): Collection
    {
        $this->rows ??= FieldValueRow::query()
            ->where('valuable_type', $contact->getMorphClass())
            ->whereIn('valuable_id', [$this->kept->id, $this->absorbed->id])
            ->with('field')
            ->get();

        return $this->rows->where('valuable_id', $contact->id)->values();
    }

    /** @return Collection<int, FieldValue> */
    private function values(): Collection
    {
        return $this->values ??= FieldValue::query()
            ->where('valuable_type', $this->kept->getMorphClass())
            ->whereIn('valuable_id', [$this->kept->id, $this->absorbed->id])
            ->with('field')
            ->get();
    }

    /** @return Collection<int, GroupMember> */
    private function memberships(Contact $contact): Collection
    {
        $this->memberships ??= GroupMember::query()
            ->whereIn('contact_id', [$this->kept->id, $this->absorbed->id])
            ->with(['group' => fn ($query) => $query->withTrashed()])
            ->orderBy('id')
            ->get();

        return $this->memberships->where('contact_id', $contact->id)->values();
    }

    /** @return Collection<int, ContactNameRepresentation> */
    private function nameRepresentations(Contact $contact): Collection
    {
        return $this->nameRepresentations[$contact->id] ??= $contact->nameRepresentations()->get();
    }

    private function reads(FieldValue $value): string
    {
        $read = $value->value;

        if (! is_array($read)) {
            return (string) $read;
        }

        return json_encode($read) ?: '';
    }

    private function rowReads(FieldValueRow $row): string
    {
        return $row->field_id.':'.$this->values()
            ->where('field_value_row_id', $row->id)
            ->sortBy('field_id')
            ->map(fn (FieldValue $value): string => $value->field_id.'='.$this->reads($value))
            ->implode(',');
    }
}
