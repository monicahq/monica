<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Vaults;

use App\Enums\DateFormatEnum;
use App\Enums\DatePrecisionEnum;
use App\Enums\VaultColourEnum;
use App\Helpers\AvailableLocales;
use App\Helpers\Duration;
use App\Helpers\FieldValueFormatter;
use App\Helpers\FlagState;
use App\Models\Account;
use App\Models\Contact;
use App\Models\FieldValue;
use App\Models\GroupMember;
use App\Models\LifeEvent;
use App\Models\LifeEventParticipant;
use App\Models\Section;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use stdClass;

class ContactTimelineBlock
{
    public const int PER_PAGE = 30;

    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
        private readonly Contact $contact,
        private readonly int $page = 1,
        private readonly ?int $justAddedId = null,
        private readonly ?int $editingId = null,
        private readonly ?int $editedId = null,
        private readonly int $perPage = self::PER_PAGE,
        private readonly ?ContactGroupsBlock $groups = null,
    ) {}

    /** @return array<int, array{year: int, countLabel: string, showsHeading: bool, entries: array<int, array{kind: string, id: int|string, icon: string, tint: string, title: string, date: string, details: array<int, string>, narrative: string|null, with: array<int, array{name: string, url: string|null}>, userWasThere: bool, group: array{name: string, url: string}|null, isJustAdded: bool, isEditing: bool, isEdited: bool, editUrl: string, destroyUrl: string|null, deleteLine: string|null}>}> */
    public function years(): array
    {
        return once(function (): array {
            $continuedYear = $this->previousPageEnd()?->year;
            $dated = [];

            foreach ($this->paginator()->items() as $lifeEvent) {
                $dated[] = ['date' => $lifeEvent->happened_on, 'entry' => $this->entry($lifeEvent)];
            }

            $dated = [...$dated, ...$this->membershipEntries()];

            usort($dated, fn (array $a, array $b): int => $b['date']->toDateString() <=> $a['date']->toDateString());

            $years = [];

            foreach ($dated as $item) {
                $year = $item['date']->year;

                $years[$year] ??= [
                    'year' => $year,
                    'countLabel' => trans_choice(':count entry|:count entries', $this->countIn($year)),
                    'showsHeading' => $year !== $continuedYear,
                    'entries' => [],
                ];

                $years[$year]['entries'][] = $item['entry'];
            }

            return array_values($years);
        });
    }

    public function holdsNothing(): bool
    {
        return $this->page === 1 && $this->paginator()->isEmpty() && $this->membershipEntries() === [];
    }

    /**
     * Whether the life event is drawn on this page, where its edit panel can
     * stand in for it. One further down the timeline is not, and the panel
     * then opens above the list instead.
     */
    public function lists(int $lifeEventId): bool
    {
        return collect($this->paginator()->items())->contains('id', $lifeEventId);
    }

    public function nextPageUrl(): ?string
    {
        return $this->paginator()->nextPageUrl();
    }

    public function emptyTitle(): string
    {
        return __('Nothing on :name’s timeline yet', ['name' => $this->contact->first_name ?? $this->contact->name]);
    }

    public function emptyLine(): string
    {
        return __('Life events, things you did together and changes to :name’s relationships land here, newest first.', ['name' => $this->contact->first_name ?? $this->contact->name]);
    }

    /** @return Paginator<int, stdClass> */
    private function paginator(): Paginator
    {
        return once(function (): Paginator {
            // Keep deleted types for historical labels, but only link live groups.
            $page = $this->query()
                ->join('life_event_types as types', 'types.id', '=', 'life_events.life_event_type_id')
                ->leftJoin('groups as event_groups', 'event_groups.id', '=', 'life_events.group_id')
                ->orderByDesc('life_events.happened_on')
                ->orderByDesc('life_events.id')
                ->toBase()
                ->simplePaginate($this->perPage, [
                    'life_events.id', 'life_events.uuid', 'life_events.happened_on', 'life_events.ended_on', 'life_events.date_precision', 'life_events.title', 'life_events.user_was_there',
                    'life_events.duration_in_minutes', 'life_events.location', 'life_events.narrative',
                    'types.icon', 'types.colour', 'types.name as type_name', 'types.name_translation_key',
                    'event_groups.name as group_name', 'event_groups.deleted_at as group_deleted_at',
                    'event_groups.slug as group_slug', 'event_groups.uuid as group_uuid',
                ], 'timelinePage', $this->page);

            if ($page->isEmpty()) {
                return $page;
            }

            // Only fetch details for visible entries, excluding the pagination lookahead.
            $ids = array_column($page->items(), 'id');
            $people = Contact::query()
                ->join('life_event_participants as p', 'p.participant_id', '=', 'contacts.id')
                ->where('p.participant_type', $this->contact->getMorphClass())
                ->whereIn('p.life_event_id', $ids)
                ->orderBy('p.position')
                ->toBase()
                ->get(['p.life_event_id', 'contacts.id', 'contacts.is_me', 'contacts.slug', 'contacts.uuid',
                    'contacts.is_partial', 'contacts.first_name', 'contacts.middle_name', 'contacts.last_name',
                    'contacts.formatted_name', 'contacts.nickname', 'contacts.maiden_name', 'contacts.name_order'])
                ->groupBy('life_event_id');

            $values = FieldValue::query()
                ->where('valuable_type', (new LifeEvent)->getMorphClass())
                ->whereIn('valuable_id', $ids)
                ->attached()
                ->whereNull('field_value_row_id')
                ->with(['field', 'valueListItem', 'file'])
                ->get()
                ->groupBy('valuable_id');

            foreach ($page->items() as $event) {
                $event->happened_on = CarbonImmutable::parse($event->happened_on);
                $event->people = $people->get($event->id, collect());
                $event->fieldValues = $values->get($event->id, collect());
            }

            return $page;
        });
    }

    /** @return Builder<LifeEvent> */
    private function query(): Builder
    {
        return LifeEvent::query()
            ->where('life_events.account_id', $this->contact->account_id)
            ->where('life_events.vault_id', $this->vault->id)
            ->whereIn('life_events.id', LifeEventParticipant::query()
                ->select('life_event_id')
                ->where('participant_type', $this->contact->getMorphClass())
                ->where('participant_id', $this->contact->id));
    }

    private function countIn(int $year): int
    {
        $memberships = $this->showsMemberships() ? $this->memberships()
            ->filter(fn (GroupMember $membership): bool => $membership->joined_on?->year === $year || $membership->left_on?->year === $year)
            ->sum(fn (GroupMember $membership): int => (int) ($membership->joined_on?->year === $year) + (int) ($membership->left_on?->year === $year)) : 0;

        return $memberships + $this->query()
            ->where('happened_on', '>=', CarbonImmutable::create($year)->toDateString())
            ->where('happened_on', '<', CarbonImmutable::create($year + 1)->toDateString())
            ->count();
    }

    /**
     * A later page carries on the list where the previous one stopped, so a
     * year the previous page was already in does not get its heading twice.
     */
    private function previousPageEnd(): ?CarbonImmutable
    {
        return once(function (): ?CarbonImmutable {
            if ($this->page === 1) {
                return null;
            }

            $date = $this->query()
                ->orderByDesc('happened_on')
                ->orderByDesc('id')
                ->skip(($this->page - 1) * $this->perPage - 1)
                ->toBase()
                ->value('happened_on');

            return $date === null ? null : CarbonImmutable::parse($date);
        });
    }

    /** @return array{kind: string, id: int, icon: string, tint: string, title: string, date: string, details: array<int, string>, narrative: string|null, with: array<int, array{name: string, url: string|null}>, userWasThere: bool, group: array{name: string, url: string}|null, isJustAdded: bool, isEditing: bool, isEdited: bool, editUrl: string, destroyUrl: string, deleteLine: string} */
    private function entry(stdClass $lifeEvent): array
    {
        $icon = $lifeEvent->icon;
        $userWasThere = $lifeEvent->user_was_there && ! $this->contact->is_me;
        $readable = Account::buildsReadableAddressesFor($this->contact->account_id);
        $names = [];
        $others = [];
        $period = $lifeEvent->ended_on === null
            ? null
            : new LifeEventPeriod($this->user, $lifeEvent->happened_on, CarbonImmutable::parse($lifeEvent->ended_on), DatePrecisionEnum::from($lifeEvent->date_precision));

        foreach ($lifeEvent->people as $person) {
            // Let Contact handle name order and unnamed contacts when no first name exists.
            $name = $person->first_name ?? (new Contact)->setRawAttributes((array) $person)->name;
            $names[] = $name;
            if ($person->id === $this->contact->id || ($userWasThere && $person->is_me)) {
                continue;
            }

            $others[] = [
                'name' => $name,
                'url' => $person->is_partial
                    ? null
                    : route('contacts.show', ['vault' => $this->vault, 'contact' => $readable ? $person->slug : $person->uuid]),
            ];
        }

        return [
            'kind' => 'lifeEvent',
            'id' => $lifeEvent->id,
            'icon' => in_array($icon, Section::ICONS, true) ? $icon : Section::DEFAULT_ICON,
            'tint' => VaultColourEnum::tintFor($lifeEvent->colour),
            'title' => $lifeEvent->title ?? $lifeEvent->type_name ?? __((string) $lifeEvent->name_translation_key),
            'date' => $period?->label($this->withoutTheYear($this->dateFormat())) ?? $this->write($lifeEvent->happened_on, $this->withoutTheYear($this->dateFormat())),
            'details' => $this->detailsOf($lifeEvent),
            'narrative' => $lifeEvent->narrative,
            'with' => $others,
            'userWasThere' => $userWasThere,
            'group' => $this->groupOf($lifeEvent, $readable),
            'isJustAdded' => $lifeEvent->id === $this->justAddedId,
            'isEditing' => $lifeEvent->id === $this->editingId,
            'isEdited' => $lifeEvent->id === $this->editedId && $lifeEvent->id !== $this->editingId,
            'editUrl' => route('contacts.lifeEvents.edit', ['vault' => $this->vault, 'contact' => $this->contact, 'lifeEvent' => $lifeEvent->uuid]),
            'destroyUrl' => route('contacts.lifeEvents.destroy', ['vault' => $this->vault, 'contact' => $this->contact, 'lifeEvent' => $lifeEvent->uuid]),
            'deleteLine' => __('It is removed from the timeline of :names and waits 30 days in the trash of this vault, where it can be restored. The people stay.', ['names' => $this->namesOf($names)]),
        ];
    }

    /**
     * The group the life event was recorded on, while that group is still there and groups are
     * offered to the account.
     *
     * @return array{name: string, url: string}|null
     */
    private function groupOf(stdClass $lifeEvent, bool $readable): ?array
    {
        if ($lifeEvent->group_name === null || $lifeEvent->group_deleted_at !== null || ! FlagState::isOn('groups', $this->user->account)) {
            return null;
        }

        return [
            'name' => $lifeEvent->group_name,
            'url' => route('groups.show', ['vault' => $this->vault, 'group' => $readable ? $lifeEvent->group_slug : $lifeEvent->group_uuid]),
        ];
    }

    /**
     * The first names of everybody who was there, the contact whose page this
     * is included, as one list.
     *
     * @param  list<string>  $names
     */
    private function namesOf(array $names): string
    {
        return count($names) > 1
            ? __(':names and :last', ['names' => implode(__(', '), array_slice($names, 0, -1)), 'last' => end($names)])
            : ($names[0] ?? '');
    }

    /**
     * What else was written down about the life event, in the order the form
     * asks for it: how long it lasted, where, then every custom field of its
     * type that holds something.
     *
     * @return array<int, string>
     */
    private function detailsOf(stdClass $lifeEvent): array
    {
        $details = [];

        if ($lifeEvent->duration_in_minutes !== null) {
            $duration = Duration::wording($lifeEvent->duration_in_minutes);

            $details[] = $lifeEvent->ended_on === null ? $duration : __(':label: :value', ['label' => __('Duration'), 'value' => $duration]);
        }

        if ($lifeEvent->location !== null) {
            $details[] = $lifeEvent->location;
        }

        $formatter = new FieldValueFormatter($this->user);

        foreach ($lifeEvent->fieldValues->sortBy(fn (FieldValue $value): int => $value->field->position) as $value) {
            $written = $formatter->format($value);

            if ($written !== null) {
                $details[] = __(':label: :value', ['label' => $value->field->label, 'value' => $written]);
            }
        }

        return $details;
    }

    private function showsMemberships(): bool
    {
        return FlagState::isOn('groups', $this->user->account);
    }

    /**
     * Every membership of the contact with a known date, in a group that still exists.
     *
     * @return Collection<int, GroupMember>
     */
    private function memberships(): Collection
    {
        if ($this->groups !== null) {
            return once(fn (): Collection => $this->groups->records()
                ->filter(fn (GroupMember $member): bool => $member->joined_on !== null || $member->left_on !== null)
                ->sortBy('id'));
        }

        return once(fn (): Collection => GroupMember::query()
            ->where('contact_id', $this->contact->id)
            ->where(fn (Builder $query): Builder => $query->whereNotNull('joined_on')->orWhereNotNull('left_on'))
            ->whereHas('group', fn (Builder $query): Builder => $query->where('vault_id', $this->vault->id))
            ->with('group')
            ->get());
    }

    /**
     * The joins and departures that fall between the dates this page of life events covers. The
     * first page reaches up to today and the last page takes everything older, so every entry is on
     * exactly one page.
     *
     * @return list<array{date: CarbonImmutable, entry: array<string, mixed>}>
     */
    private function membershipEntries(): array
    {
        return once(function (): array {
            if (! $this->showsMemberships()) {
                return [];
            }

            $items = $this->paginator()->items();
            $from = $this->paginator()->hasMorePages() && $items !== [] ? end($items)->happened_on->toDateString() : null;
            $until = $this->previousPageEnd()?->toDateString();
            $period = new GroupPeriod($this->user);
            $entries = [];

            foreach ($this->memberships() as $membership) {
                foreach (['joined' => $membership->joined_on, 'left' => $membership->left_on] as $moment => $date) {
                    if ($date === null) {
                        continue;
                    }

                    if ($from !== null && $date->toDateString() < $from) {
                        continue;
                    }

                    if ($until !== null && $date->toDateString() >= $until) {
                        continue;
                    }

                    $precision = $moment === 'joined' ? $membership->joined_precision : $membership->left_precision;

                    $entries[] = ['date' => $date, 'entry' => [
                        'kind' => 'membership',
                        'id' => "membership-{$membership->id}-{$moment}",
                        'icon' => 'people',
                        'tint' => VaultColourEnum::tintFor(null),
                        'title' => $moment === 'joined'
                            ? __('Joined :group', ['group' => $membership->group->name])
                            : __('Left :group', ['group' => $membership->group->name]),
                        'date' => $precision === DatePrecisionEnum::Day
                            ? $this->write($date, $this->withoutTheYear($this->dateFormat()))
                            : (string) $period->date($date, $precision),
                        'details' => $membership->role === null ? [] : [$membership->role],
                        'narrative' => null,
                        'with' => [],
                        'group' => null,
                        'isJustAdded' => false,
                        'isEditing' => false,
                        'isEdited' => false,
                        'editUrl' => route('groups.members.edit', ['vault' => $this->vault, 'group' => $membership->group, 'membership' => $membership]),
                        'destroyUrl' => null,
                        'deleteLine' => null,
                    ]];
                }
            }

            return $entries;
        });
    }

    private function write(CarbonInterface $date, string $format): string
    {
        return DateFormatEnum::write($date, $format);
    }

    private function dateFormat(): string
    {
        return $this->user->date_format->value
            ?? (string) AvailableLocales::details(app()->getLocale())['date_format'];
    }

    private function withoutTheYear(string $format): string
    {
        return mb_trim((string) preg_replace('#[/.\-\s]*Y[/.\-\s]*#', ' ', $format));
    }
}
