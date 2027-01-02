<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Vaults;

use App\Enums\DatePrecisionEnum;
use App\Enums\VaultColourEnum;
use App\Helpers\MeetingMode;
use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\LifeEvent;
use App\Models\LifeEventCategory;
use App\Models\LifeEventType;
use App\Models\Section;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\Collection;

class LifeEventFormBlock
{
    public const int SUGGESTED_TYPE_LIMIT = 6;

    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
        private readonly Contact $contact,
        private readonly ?LifeEvent $lifeEvent = null,
        private readonly bool $isAskedFor = false,
        private readonly bool $choosesSubject = false,
    ) {}

    /**
     * Whether the page carries the panel. It is fetched when the reader asks
     * for it, so the catalogue of types is loaded only by the page that shows
     * it: the one asked for, the one correcting a life event, and the one a
     * refused form comes back to.
     */
    public function isRendered(): bool
    {
        return $this->isAskedFor || $this->isEditing() || $this->oldType() instanceof LifeEventType;
    }

    /**
     * Whether the reader picks who the life event happened to, as on the vault
     * dashboard, rather than recording it for the contact whose page this is.
     */
    public function choosesSubject(): bool
    {
        return $this->choosesSubject;
    }

    public function isEditing(): bool
    {
        return $this->lifeEvent instanceof LifeEvent;
    }

    public function editingId(): ?int
    {
        return $this->lifeEvent?->id;
    }

    public function title(): string
    {
        return $this->isEditing() ? __('Edit life event') : __('Add a life event');
    }

    /** @return array{pick: string, details: string} */
    public function captions(): array
    {
        return $this->isEditing()
            ? ['pick' => __('Choose a different type'), 'details' => __('Change anything, then save')]
            : ['pick' => __('Step 1 of 2 · Choose what happened'), 'details' => __('Step 2 of 2 · Fill in the details')];
    }

    public function submitLabel(): string
    {
        return $this->isEditing() ? __('Save changes') : __('Add to the timeline');
    }

    public function method(): string
    {
        return $this->isEditing() ? 'put' : 'post';
    }

    public function action(): string
    {
        if ($this->lifeEvent instanceof LifeEvent) {
            return route('contacts.lifeEvents.update', ['vault' => $this->vault, 'contact' => $this->contact, 'lifeEvent' => $this->lifeEvent]);
        }

        return $this->createUrl();
    }

    public function cancelUrl(): ?string
    {
        return $this->isEditing() ? route('contacts.show', ['vault' => $this->vault, 'contact' => $this->contact]) : null;
    }

    /**
     * What one of the pieces every life event carries holds: what was typed a
     * moment ago when the form came back refused, else what is stored.
     */
    public function pieceValue(string $piece): ?string
    {
        $stored = $this->lifeEvent?->getAttribute($piece);

        $value = old($piece, $stored === null ? null : (string) $stored);

        return $value === null ? null : (string) $value;
    }

    /** @return array<int, array{id: int, name: string, typeCount: int, types: array<int, array{id: int, name: string, categoryName: string, icon: string, colour: ?string, wasThere: bool, inPerson: string, fieldsUrl: string}>}> */
    public function categories(): array
    {
        return once(fn (): array => LifeEventCategory::query()
            ->where('account_id', $this->user->account_id)
            ->where('is_active', true)
            ->with(['lifeEventTypes' => fn ($query) => $query
                ->where('is_active', true)
                ->orderBy('position')])
            ->orderBy('position')
            ->get()
            ->map(fn (LifeEventCategory $category): array => [
                'id' => $category->id,
                'name' => $category->name,
                'typeCount' => $category->lifeEventTypes->count(),
                'types' => $category->lifeEventTypes
                    ->map(fn (LifeEventType $type): array => $this->typeRow($type, $category))
                    ->all(),
            ])
            ->all());
    }

    public function typeCount(): int
    {
        return array_sum(array_column($this->categories(), 'typeCount'));
    }

    /**
     * The types offered first: the first ones in the order chosen in the
     * settings, so reordering the types there changes them. Nothing is
     * suggested when every type already fits in the suggestion.
     *
     * @return list<array{id: int, name: string, categoryName: string, icon: string, colour: ?string, wasThere: bool, inPerson: string, fieldsUrl: string}>
     */
    public function suggestedTypes(): array
    {
        if ($this->typeCount() <= self::SUGGESTED_TYPE_LIMIT) {
            return [];
        }

        return collect($this->categories())
            ->flatMap(fn (array $category): array => $category['types'])
            ->take(self::SUGGESTED_TYPE_LIMIT)
            ->values()
            ->all();
    }

    /**
     * The heading over the search results, worded for every number of results
     * the search can find. The reader filters the rendered types without a
     * request, so the wording for each count is written here, where the rules
     * of the reader's language are known.
     *
     * @return array<int, string>
     */
    public function resultHeadings(): array
    {
        $headings = [];

        for ($count = 1; $count <= $this->typeCount(); $count++) {
            $headings[$count] = trans_choice(':count type|:count types', $count);
        }

        return $headings;
    }

    public function createUrl(): string
    {
        if ($this->choosesSubject) {
            return route('vaults.lifeEvents.create', $this->vault);
        }

        return route('contacts.lifeEvents.create', ['vault' => $this->vault, 'contact' => $this->contact]);
    }

    public function newUrl(): string
    {
        return route('contacts.lifeEvents.new', ['vault' => $this->vault, 'contact' => $this->contact]);
    }

    public function candidatesUrl(): string
    {
        if ($this->choosesSubject) {
            return route('vaults.lifeEventCandidates.index', $this->vault);
        }

        return route('contacts.lifeEventCandidates.index', ['vault' => $this->vault, 'contact' => $this->contact]);
    }

    public function settingsUrl(): string
    {
        return route('settings.lifeEventTypes.index');
    }

    public function today(): string
    {
        return now($this->user->timezone)->toDateString();
    }

    /**
     * Who the life event is recorded for: the contact the block is built on,
     * or, where the reader picks, the person chosen before the form came back
     * refused, and nobody until then.
     */
    public function subject(): ?Contact
    {
        return once(function (): ?Contact {
            if (! $this->choosesSubject) {
                return $this->contact;
            }

            $id = old('contact_id');

            if (! is_numeric($id)) {
                return null;
            }

            return Contact::query()
                ->where('vault_id', $this->vault->id)
                ->find((int) $id);
        });
    }

    public function contactName(): string
    {
        $subject = $this->subject();

        if (! $subject instanceof Contact) {
            return '';
        }

        return $subject->first_name ?? $subject->name;
    }

    /**
     * Whether the switch saying the user was there starts on: what was sent
     * a moment ago when the form came back refused, else what is stored, and
     * off for a new life event until its type is picked, which then suggests it.
     */
    public function userWasThere(): bool
    {
        if ($this->presenceRefusal() !== null) {
            return true;
        }

        if (old('life_event_type_id') !== null) {
            return (bool) old('user_was_there');
        }

        return $this->lifeEvent->user_was_there ?? false;
    }

    /**
     * Why the switch cannot be turned off, when the life event is about the
     * user's own contact, and null when it can.
     */
    public function presenceRefusal(): ?string
    {
        return once(function (): ?string {
            $firstParticipantId = $this->lifeEvent?->participants()
                ->where('participant_type', Contact::class)
                ->orderBy('position')
                ->value('participant_id');

            $subjects = collect([$this->subject(), $firstParticipantId === null ? null : Contact::query()->find($firstParticipantId)])
                ->filter(fn (?Contact $contact): bool => $contact instanceof Contact);

            foreach ($subjects as $subject) {
                $response = $this->user->inspect('recordAbsence', $subject);

                if ($response->denied()) {
                    return $response->message();
                }
            }

            return null;
        });
    }

    /**
     * The details every life event can carry, each with its label and the
     * line under it, in the order the form offers them.
     *
     * @return array<string, array{label: string, hint: string|null}>
     */
    public function pieces(): array
    {
        return [
            'title' => ['label' => __('Summary'), 'hint' => __('The title on the timeline')],
            'narrative' => ['label' => __('Description'), 'hint' => null],
            'location' => ['label' => __('Place'), 'hint' => null],
            'duration_in_minutes' => ['label' => __('Duration'), 'hint' => null],
        ];
    }

    public function vault(): Vault
    {
        return $this->vault;
    }

    /**
     * The type the reader had chosen when the form came back refused, so the
     * panel opens where they were rather than at the start.
     */
    public function oldType(): ?LifeEventType
    {
        return once(function (): ?LifeEventType {
            $id = old('life_event_type_id');

            if (! is_numeric($id)) {
                return $this->lifeEvent?->lifeEventType->load('lifeEventCategory');
            }

            return LifeEventType::query()
                ->where('account_id', $this->user->account_id)
                ->with('lifeEventCategory')
                ->find((int) $id);
        });
    }

    /** @return array<int, array{id: int, name: string}> */
    public function oldParticipants(): array
    {
        $ids = old('life_event_type_id') === null && $this->lifeEvent instanceof LifeEvent
            ? $this->lifeEvent->participants()->where('participant_type', Contact::class)->pluck('participant_id')->all()
            : array_filter((array) old('participants', []), is_numeric(...));

        if ($ids === []) {
            return [];
        }

        return Contact::query()
            ->where('vault_id', $this->vault->id)
            ->whereKeyNot($this->subject()->id ?? 0)
            ->where('is_me', false)
            ->whereIn('id', $ids)
            ->get()
            ->sortBy(fn (Contact $contact): int|false => array_search($contact->id, array_values($ids)))
            ->map(fn (Contact $contact): array => ['id' => $contact->id, 'name' => $contact->name])
            ->values()
            ->all();
    }

    /**
     * The custom fields a type asks for, in the order its structure places
     * them. A value refused a moment ago is written back into its field; a file
     * cannot be, so it has to be chosen again.
     *
     * @return array<int, array{id: int, label: string, field: Field, rawValue: FieldValue|null, hasOldValue: bool}>
     */
    public function fieldsOf(LifeEventType $lifeEventType): array
    {
        $ownType = $this->lifeEvent?->life_event_type_id === $lifeEventType->id;

        $version = $ownType ? $this->lifeEvent?->structureVersion : $lifeEventType->structure?->publishedVersion;

        $stored = $ownType ? $this->storedValues() : new Collection;

        return ($version?->inputFields() ?? new Collection)
            ->map(fn (Field $field): array => [
                'id' => $field->id,
                'label' => $field->label,
                'field' => $field,
                'rawValue' => $this->oldValueFor($field) ?? $stored->get($field->id),
                'hasOldValue' => old("fields.{$field->id}") !== null || $stored->has($field->id),
            ])
            ->values()
            ->all();
    }

    /** The last day the form opens on: what was sent a moment ago when it came back refused, else what is stored. */
    public function endDate(): string
    {
        if (old('life_event_type_id') !== null) {
            return (string) old('ended_on');
        }

        return (string) $this->lifeEvent?->ended_on?->toDateString();
    }

    /** @return array<string, mixed> */
    public function projection(): array
    {
        $oldType = $this->oldType();

        $defaultDate = $this->lifeEvent?->happened_on->toDateString() ?? $this->today();

        $categories = $this->isRendered() ? $this->categories() : [];

        return [
            'step' => $oldType instanceof LifeEventType ? 'details' : 'pick',
            'open' => $this->isAskedFor || $oldType instanceof LifeEventType,
            'newUrl' => $this->isRendered() ? null : $this->newUrl(),
            'category' => $oldType->life_event_category_id ?? ($categories[0]['id'] ?? null),
            'type' => $oldType instanceof LifeEventType ? [
                'id' => $oldType->id,
                'name' => $oldType->name,
                'categoryName' => $oldType->lifeEventCategory->name,
                'faintTint' => VaultColourEnum::faintTintFor($oldType->colour),
                'ink' => VaultColourEnum::inkFor($oldType->colour),
            ] : null,
            'subject' => $this->subject() instanceof Contact ? ['id' => $this->subject()->id, 'name' => $this->contactName()] : null,
            'userWasThere' => $this->userWasThere(),
            'presenceTouched' => $this->isEditing() || old('life_event_type_id') !== null,
            'subjectIsMe' => $this->presenceRefusal() !== null,
            'meeting' => MeetingMode::projection(
                editing: $this->isEditing(),
                saved: $this->lifeEvent?->is_in_person,
                suggestions: collect($categories)->flatMap(fn (array $category): array => $category['types'])->pluck('inPerson', 'id')->all(),
                typeId: $oldType?->id,
            ),
            'duration' => $this->duration(),
            'people' => $this->oldParticipants(),
            'date' => (string) old('happened_on', $defaultDate),
            'period' => LifeEventPeriod::projection(
                endDate: $this->endDate(),
                isOffered: $this->endDate() !== '' || ($this->lifeEvent->date_precision ?? DatePrecisionEnum::Day) === DatePrecisionEnum::Day,
            ),
            'today' => $this->today(),
            'types' => collect($categories)->flatMap(fn (array $category): array => $category['types'])
                ->map(fn (array $type): array => [
                    'id' => $type['id'],
                    'name' => $type['name'],
                    'categoryName' => $type['categoryName'],
                    'faintTint' => VaultColourEnum::faintTintFor($type['colour']),
                    'ink' => VaultColourEnum::inkFor($type['colour']),
                    'wasThere' => $type['wasThere'],
                ])
                ->values()
                ->all(),
            'openPieces' => [
                ...array_values(array_filter(
                    ['title', 'narrative', 'location', 'duration_in_minutes'],
                    fn (string $piece): bool => $this->pieceValue($piece) !== null,
                )),
                ...collect($oldType instanceof LifeEventType ? $this->fieldsOf($oldType) : [])
                    ->filter(fn (array $field): bool => $field['hasOldValue'])
                    ->map(fn (array $field): string => "field-{$field['id']}")
                    ->values()
                    ->all(),
            ],
            'candidatesUrl' => $this->candidatesUrl(),
            'cancelUrl' => $this->cancelUrl(),
            'resultHeadings' => $this->isRendered() ? $this->resultHeadings() : [],
            'copy' => [
                'noMatch' => __('No type matches “:query”'),
                'keep' => __('The date and the people stay as they are.'),
                'drop' => __('If the new type does not ask for :fields, what you wrote there is dropped.'),
                'or' => __(' or '),
                'remove' => __('Remove :name'),
                'tookPart' => __('Yes, I took part in this :type'),
                'toldAbout' => __('No, someone told me about it'),
            ],
        ];
    }

    /**
     * How long it lasted, in the largest unit that holds it whole: days, hours
     * or minutes, and in hours for nothing yet.
     *
     * @return array{unit: string, amount: string}
     */
    private function duration(): array
    {
        $minutes = $this->pieceValue('duration_in_minutes');

        if ($minutes === null || ! is_numeric($minutes)) {
            return ['unit' => 'hours', 'amount' => ''];
        }

        if ((int) $minutes % 1440 === 0) {
            return ['unit' => 'days', 'amount' => (string) intdiv((int) $minutes, 1440)];
        }

        if ((int) $minutes % 60 === 0) {
            return ['unit' => 'hours', 'amount' => (string) intdiv((int) $minutes, 60)];
        }

        return ['unit' => 'minutes', 'amount' => (string) (int) $minutes];
    }

    /** @return array{id: int, name: string, categoryName: string, icon: string, colour: ?string, wasThere: bool, inPerson: string, fieldsUrl: string} */
    private function typeRow(LifeEventType $type, LifeEventCategory $category): array
    {
        return [
            'id' => $type->id,
            'name' => $type->name,
            'categoryName' => $category->name,
            'icon' => in_array($type->icon, Section::ICONS, true) ? (string) $type->icon : Section::DEFAULT_ICON,
            'colour' => $type->colour,
            'wasThere' => $type->updates_last_in_touch,
            'inPerson' => MeetingMode::key($type->is_in_person),
            'fieldsUrl' => route('contacts.lifeEventFields.index', [
                'vault' => $this->vault,
                'contact' => $this->contact,
                'lifeEventType' => $type,
                'lifeEvent' => $this->lifeEvent?->uuid,
            ]),
        ];
    }

    /** @return Collection<int, FieldValue> */
    private function storedValues(): Collection
    {
        if (! $this->lifeEvent instanceof LifeEvent) {
            return new Collection;
        }

        return $this->lifeEvent->fieldValues()
            ->attached()
            ->whereNull('field_value_row_id')
            ->with(['field', 'valueListItem', 'file', 'relatedContact', 'relatedEntity'])
            ->get()
            ->keyBy('field_id');
    }

    private function oldValueFor(Field $field): ?FieldValue
    {
        $old = old("fields.{$field->id}");
        $column = $field->type->valueColumn();

        if ($old === null || $column === null || $field->type->holdsAFile() || $field->type->isRepeater()) {
            return null;
        }

        if ($column === 'value_list_item_id') {
            return new FieldValue([$column => is_numeric($old) ? (int) $old : null]);
        }

        return new FieldValue([$column => $old]);
    }
}
