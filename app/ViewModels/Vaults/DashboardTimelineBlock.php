<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Vaults;

use App\Enums\DateFormatEnum;
use App\Enums\DatePrecisionEnum;
use App\Enums\VaultColourEnum;
use App\Helpers\AvailableLocales;
use App\Helpers\LifeEventTimeline;
use App\Models\Contact;
use App\Models\LifeEvent;
use App\Models\LifeEventType;
use App\Models\Section;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use stdClass;

class DashboardTimelineBlock
{
    public const string OVERVIEW = 'overview';

    public const int PER_PAGE = 100;

    private const int RELATIVE_DAYS = 56;

    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
        private readonly ?string $slice = null,
        private readonly ?string $contact = null,
        private readonly ?string $type = null,
        private readonly int $page = 1,
        private readonly ?int $justAddedId = null,
    ) {}

    public function total(): int
    {
        return $this->timeline()->total();
    }

    public function holdsNothing(): bool
    {
        return $this->total() === 0;
    }

    public function isEmptySlice(): bool
    {
        return ! $this->holdsNothing() && $this->lifeEvents() === [];
    }

    public function page(): int
    {
        return $this->page;
    }

    /** @return list<array{slice: string, label: string, count: int, isCurrent: bool, isYear: bool}> */
    public function index(): array
    {
        $index = [[
            'slice' => self::OVERVIEW,
            'label' => __('Overview'),
            'count' => $this->filteredCount(LifeEventTimeline::UPCOMING) + $this->filteredCount(LifeEventTimeline::PAST),
            'isCurrent' => $this->isOverview(),
            'isYear' => false,
        ]];

        foreach ($this->timeline()->slices() as $slice) {
            $index[] = [
                'slice' => $slice['slice'],
                'label' => $this->labelOf($slice['slice']),
                'count' => $slice['count'],
                'isCurrent' => $slice['slice'] === $this->selectedSlice(),
                'isYear' => ! in_array($slice['slice'], [LifeEventTimeline::UPCOMING, LifeEventTimeline::PAST], true),
            ];
        }

        return $index;
    }

    /**
     * The name of the list the block pages through: the past section in the overview, the
     * selected slice otherwise.
     */
    public function title(): string
    {
        return $this->labelOf($this->mainSlice());
    }

    public function countLabel(): string
    {
        return trans_choice(':count entry|:count entries', $this->filteredCount($this->mainSlice()));
    }

    /** The words a screen reader hears when the timeline changes without a page load. */
    public function announcement(): string
    {
        if (! $this->isOverview()) {
            return $this->title().', '.$this->countLabel();
        }

        $parts = [];
        $upcoming = $this->filteredCount(LifeEventTimeline::UPCOMING);

        if ($upcoming > 0) {
            $parts[] = __('Upcoming').', '.trans_choice(':count entry|:count entries', $upcoming);
        }

        if ($this->overviewShowsPast()) {
            $parts[] = $this->title().', '.$this->countLabel();
        }

        return $parts === [] ? __('Nothing matches here') : implode('. ', $parts);
    }

    /** @return list<array{key: string, label: string, showsHeading: bool, startsOpen: bool, entries: list<array{id: int, icon: string, tint: string, title: string, typeName: string, date: string, dayCount: string|null, relative: string|null, with: list<array{name: string, url: string|null}>, userWasThere: bool, editUrl: string|null, detailsUrl: string, detailsId: string, isJustAdded: bool}>}> */
    public function months(): array
    {
        $main = $this->mainSlice();

        return $this->grouped(
            events: $this->lifeEvents(),
            peopleByEvent: $this->people(),
            isUpcoming: $main === LifeEventTimeline::UPCOMING,
            spansYears: in_array($main, [LifeEventTimeline::UPCOMING, LifeEventTimeline::PAST], true),
            continued: $this->groupThePreviousPageEndedIn(),
            startsOpen: fn (string $key, array $entries): bool => true,
        );
    }

    /**
     * The upcoming section of the overview: the nearest events by month, every month collapsed
     * but the one holding today or the event just added. Null outside the overview, and when
     * nothing upcoming matches the filters.
     *
     * @return array{months: list<array{key: string, label: string, showsHeading: bool, startsOpen: bool, entries: list<array{id: int, icon: string, tint: string, title: string, typeName: string, date: string, dayCount: string|null, relative: string|null, with: list<array{name: string, url: string|null}>, userWasThere: bool, editUrl: string|null, detailsUrl: string, detailsId: string, isJustAdded: bool}>}>, countLabel: string, viewAllUrl: string|null, viewAllLabel: string|null}|null
     */
    public function overviewUpcoming(): ?array
    {
        if (! $this->isOverview()) {
            return null;
        }

        $count = $this->filteredCount(LifeEventTimeline::UPCOMING);

        if ($count === 0) {
            return null;
        }

        $hasMore = $this->upcomingFetched()->count() > self::PER_PAGE;

        return [
            'months' => $this->grouped(
                events: $this->upcomingLifeEvents(),
                peopleByEvent: $this->upcomingPeople(),
                isUpcoming: true,
                spansYears: true,
                continued: null,
                startsOpen: fn (string $key, array $entries): bool => $key === $this->today()->format('Y-m')
                    || in_array(true, array_column($entries, 'isJustAdded'), true),
            ),
            'countLabel' => trans_choice(':count entry|:count entries', $count),
            'viewAllUrl' => $hasMore ? $this->url(slice: LifeEventTimeline::UPCOMING) : null,
            'viewAllLabel' => $hasMore ? trans_choice('[0,*]View all :count upcoming', $count) : null,
        ];
    }

    /** Whether the overview draws a past section under the upcoming one. */
    public function overviewShowsPast(): bool
    {
        return $this->isOverview() && $this->filteredCount(LifeEventTimeline::PAST) > 0;
    }

    public function nextPageUrl(): ?string
    {
        if ($this->fetched()->count() <= self::PER_PAGE + ($this->page > 1 ? 1 : 0)) {
            return null;
        }

        return $this->url(slice: $this->selectedSlice(), page: $this->page + 1);
    }

    /** @return array{label: string, url: string}|null */
    public function newer(): ?array
    {
        if ($this->isOverview()) {
            return null;
        }

        $slices = $this->slicesToPageThrough();
        $position = array_search($this->selectedSlice(), $slices, true);

        if ($position === false || $position === 0) {
            return null;
        }

        return [
            'label' => __('Newer: :slice', ['slice' => $this->labelOf($slices[$position - 1])]),
            'url' => $this->url(slice: $slices[$position - 1]),
        ];
    }

    /** @return array{label: string, url: string}|null */
    public function older(): ?array
    {
        if ($this->isOverview()) {
            return null;
        }

        $slices = $this->slicesToPageThrough();
        $position = array_search($this->selectedSlice(), $slices, true);

        if ($position === false || ! isset($slices[$position + 1])) {
            return null;
        }

        return [
            'label' => __('Older: :slice', ['slice' => $this->labelOf($slices[$position + 1])]),
            'url' => $this->url(slice: $slices[$position + 1]),
        ];
    }

    public function selectedSlice(): string
    {
        return once(fn (): string => match (true) {
            $this->slice === null, $this->slice === self::OVERVIEW => self::OVERVIEW,
            $this->timeline()->holds($this->slice) => $this->slice,
            default => self::OVERVIEW,
        });
    }

    public function isOverview(): bool
    {
        return $this->selectedSlice() === self::OVERVIEW;
    }

    /** @return array{uuid: string, name: string}|null */
    public function contactChoice(): ?array
    {
        $contact = $this->chosenContact();

        return $contact instanceof Contact ? ['uuid' => $contact->uuid, 'name' => $contact->name] : null;
    }

    public function contactSearchUrl(): string
    {
        return route('vaults.timelineContactCandidates.index', ['vault' => $this->vault]);
    }

    public function chosenTypeUuid(): ?string
    {
        return $this->chosenType()?->uuid;
    }

    /** @return list<array{category: string, types: list<array{uuid: string, name: string, isSelected: bool}>}> */
    public function typeOptions(): array
    {
        return $this->types()
            ->groupBy('life_event_category_id')
            ->map(fn (Collection $types): array => [
                'category' => (string) $types->first()?->lifeEventCategory?->name,
                'types' => $types->map(fn (LifeEventType $type): array => [
                    'uuid' => $type->uuid,
                    'name' => $type->name,
                    'isSelected' => $type->uuid === $this->chosenTypeUuid(),
                ])->values()->all(),
            ])
            ->values()
            ->all();
    }

    public function isFiltered(): bool
    {
        return $this->chosenContact() instanceof Contact || $this->chosenType() instanceof LifeEventType;
    }

    public function clearFiltersUrl(): string
    {
        return route('vaults.show', ['vault' => $this->vault, 'slice' => $this->selectedSlice()]);
    }

    public function filterUrl(): string
    {
        return route('vaults.show', ['vault' => $this->vault]);
    }

    private function timeline(): LifeEventTimeline
    {
        return once(fn (): LifeEventTimeline => new LifeEventTimeline(
            vault: $this->vault,
            today: $this->today(),
            type: $this->chosenType(),
            contact: $this->chosenContact(),
        ));
    }

    /**
     * The slice the list below the filters reads: the past in the overview, where the upcoming
     * section has its own read, the selected slice otherwise.
     */
    private function mainSlice(): string
    {
        return $this->isOverview() ? LifeEventTimeline::PAST : $this->selectedSlice();
    }

    /** The count of the slice as the filters leave it. */
    private function filteredCount(string $slice): int
    {
        return collect($this->timeline()->slices())->firstWhere('slice', $slice)['count'] ?? 0;
    }

    private function chosenType(): ?LifeEventType
    {
        if ($this->type === null) {
            return null;
        }

        return $this->types()->firstWhere('uuid', $this->type);
    }

    /** @return Collection<int, LifeEventType> */
    private function types(): Collection
    {
        return once(fn (): Collection => LifeEventTimeline::typesIn($this->vault)->keyBy('id'));
    }

    private function chosenContact(): ?Contact
    {
        if ($this->contact === null) {
            return null;
        }

        return once(fn (): ?Contact => Contact::query()
            ->where('vault_id', $this->vault->id)
            ->where('uuid', $this->contact)
            ->first());
    }

    /**
     * The life events of the page. A later page also fetches the last one of the previous page, to
     * know which month it continues, and every page one more, to know whether another follows.
     *
     * @return SupportCollection<int, DashboardTimelineEvent>
     */
    private function fetched(): SupportCollection
    {
        if ($this->holdsNothing()) {
            return collect();
        }

        return once(fn (): SupportCollection => $this->fetchRows(
            $this->timeline()->query($this->mainSlice()),
            max(0, ($this->page - 1) * self::PER_PAGE - 1),
            self::PER_PAGE + ($this->page > 1 ? 2 : 1),
        ));
    }

    /**
     * The nearest upcoming life events, one more than the overview shows, to know whether the
     * section points to the full upcoming slice.
     *
     * @return SupportCollection<int, DashboardTimelineEvent>
     */
    private function upcomingFetched(): SupportCollection
    {
        if ($this->holdsNothing()) {
            return collect();
        }

        return once(fn (): SupportCollection => $this->fetchRows(
            $this->timeline()->query(LifeEventTimeline::UPCOMING),
            0,
            self::PER_PAGE + 1,
        ));
    }

    /**
     * @param  Builder<LifeEvent>  $query
     * @return SupportCollection<int, DashboardTimelineEvent>
     */
    private function fetchRows(Builder $query, int $offset, int $limit): SupportCollection
    {
        return $query
            ->select(['life_events.id', 'life_events.uuid', 'life_events.life_event_type_id', 'life_events.title', 'life_events.happened_on', 'life_events.ended_on', 'life_events.date_precision', 'life_events.user_was_there'])
            ->offset($offset)
            ->limit($limit)
            ->toBase()
            ->get()
            ->map(fn (stdClass $row): DashboardTimelineEvent => new DashboardTimelineEvent(
                id: (int) $row->id,
                uuid: $row->uuid,
                typeId: (int) $row->life_event_type_id,
                title: $row->title,
                happenedOn: CarbonImmutable::parse($row->happened_on),
                endedOn: $row->ended_on === null ? null : CarbonImmutable::parse($row->ended_on),
                precision: DatePrecisionEnum::from($row->date_precision),
                userWasThere: (bool) $row->user_was_there,
            ));
    }

    /** @return list<DashboardTimelineEvent> */
    private function lifeEvents(): array
    {
        return array_values($this->fetched()->slice($this->page > 1 ? 1 : 0, self::PER_PAGE)->all());
    }

    /** @return list<DashboardTimelineEvent> */
    private function upcomingLifeEvents(): array
    {
        return array_values($this->upcomingFetched()->slice(0, self::PER_PAGE)->all());
    }

    /**
     * Every contact who took part in a life event of the page, in one read, grouped by life event.
     *
     * @return SupportCollection<int|string, Collection<int, Contact>>
     */
    private function people(): SupportCollection
    {
        return once(fn (): SupportCollection => $this->peopleFor(
            array_map(fn (DashboardTimelineEvent $lifeEvent): int => $lifeEvent->id, $this->lifeEvents()),
        ));
    }

    /**
     * Every contact who took part in a life event of the upcoming section, in one read.
     *
     * @return SupportCollection<int|string, Collection<int, Contact>>
     */
    private function upcomingPeople(): SupportCollection
    {
        return once(fn (): SupportCollection => $this->peopleFor(
            array_map(fn (DashboardTimelineEvent $lifeEvent): int => $lifeEvent->id, $this->upcomingLifeEvents()),
        ));
    }

    /**
     * @param  list<int>  $ids
     * @return SupportCollection<int|string, Collection<int, Contact>>
     */
    private function peopleFor(array $ids): SupportCollection
    {
        if ($ids === []) {
            return collect();
        }

        $rows = Contact::query()
            ->join('life_event_participants', 'life_event_participants.participant_id', '=', 'contacts.id')
            ->where('life_event_participants.participant_type', new Contact()->getMorphClass())
            ->whereIn('life_event_participants.life_event_id', $ids)
            ->orderBy('life_event_participants.position')
            ->toBase()
            ->get([
                'life_event_participants.life_event_id',
                'contacts.id', 'contacts.account_id', 'contacts.uuid', 'contacts.slug',
                'contacts.is_me', 'contacts.is_partial', 'contacts.name_order', 'contacts.formatted_name',
                'contacts.first_name', 'contacts.middle_name', 'contacts.last_name', 'contacts.nickname', 'contacts.maiden_name',
            ]);

        // A contact can appear in many entries. Share one model across the page.
        $contacts = [];
        /** @var array<int|string, Collection<int, Contact>> $people */
        $people = [];
        $contact = new Contact;

        foreach ($rows as $row) {
            $eventId = $row->life_event_id;
            unset($row->life_event_id);
            $contacts[$row->id] ??= $contact->newFromBuilder((array) $row);

            if (! isset($people[$eventId])) {
                /** @var Collection<int, Contact> $group */
                $group = new Collection;
                $people[$eventId] = $group;
            }

            $people[$eventId]->push($contacts[$row->id]);
        }

        return collect($people);
    }

    /**
     * Cut life events into month groups, with the years known only to the year placed after the
     * months of their year in the past, before them when upcoming.
     *
     * @param  list<DashboardTimelineEvent>  $events
     * @param  SupportCollection<int|string, Collection<int, Contact>>  $peopleByEvent
     * @param  Closure(string, list<array<string, mixed>>): bool  $startsOpen
     * @return list<array{key: string, label: string, showsHeading: bool, startsOpen: bool, entries: list<array<string, mixed>>}>
     */
    private function grouped(array $events, SupportCollection $peopleByEvent, bool $isUpcoming, bool $spansYears, ?string $continued, Closure $startsOpen): array
    {
        $months = [];
        $imprecise = [];

        foreach ($events as $lifeEvent) {
            $date = $lifeEvent->happenedOn;
            $key = $this->groupOf($lifeEvent);

            if ($key === "{$date->year}-sometime") {
                $imprecise[$date->year] ??= [
                    'key' => $key,
                    'label' => __('Sometime in :year', ['year' => $date->year]),
                    'showsHeading' => $key !== $continued,
                    'entries' => [],
                ];
                $imprecise[$date->year]['entries'][] = $this->entry($lifeEvent, $peopleByEvent);

                continue;
            }

            $months[$key] ??= [
                'key' => $key,
                'label' => DateFormatEnum::write($date, $spansYears ? 'F Y' : 'F'),
                'showsHeading' => $key !== $continued,
                'entries' => [],
            ];
            $months[$key]['entries'][] = $this->entry($lifeEvent, $peopleByEvent);
        }

        $groups = [];

        foreach ($months as $key => $month) {
            $year = (int) substr($key, 0, 4);

            foreach ($imprecise as $impreciseYear => $group) {
                if ($isUpcoming ? $impreciseYear < $year : $impreciseYear > $year) {
                    $groups[] = $group;
                    unset($imprecise[$impreciseYear]);
                }
            }

            $groups[] = $month;
        }

        return array_map(
            fn (array $group): array => [...$group, 'startsOpen' => $startsOpen($group['key'], $group['entries'])],
            [...$groups, ...array_values($imprecise)],
        );
    }

    /**
     * @param  SupportCollection<int|string, Collection<int, Contact>>  $peopleByEvent
     * @return array{id: int, icon: string, tint: string, title: string, typeName: string, date: string, dayCount: string|null, relative: string|null, with: list<array{name: string, url: string|null}>, userWasThere: bool, editUrl: string|null, detailsUrl: string, detailsId: string, isJustAdded: bool}
     */
    private function entry(DashboardTimelineEvent $lifeEvent, SupportCollection $peopleByEvent): array
    {
        $type = $this->types()->get($lifeEvent->typeId);
        $icon = $type?->icon;
        $people = $peopleByEvent->get($lifeEvent->id, new Collection);
        $others = $people->reject(fn (Contact $contact): bool => $lifeEvent->userWasThere && $contact->is_me);
        $period = $lifeEvent->endedOn === null ? null : new LifeEventPeriod($this->user, $lifeEvent->happenedOn, $lifeEvent->endedOn, $lifeEvent->precision);
        $editable = $people->first(fn (Contact $contact): bool => ! $contact->is_partial);

        return [
            'id' => $lifeEvent->id,
            'icon' => in_array($icon, Section::ICONS, true) ? $icon : Section::DEFAULT_ICON,
            'tint' => VaultColourEnum::tintFor($type?->colour),
            'title' => $lifeEvent->title ?? (string) $type?->name,
            'typeName' => (string) $type?->name,
            'date' => $period?->dates($this->dayFormat()) ?? $this->dateOf($lifeEvent),
            'dayCount' => $period?->dayCount(),
            'relative' => $lifeEvent->precision === DatePrecisionEnum::Day ? $this->relative($lifeEvent) : null,
            'with' => $others->map(fn (Contact $contact): array => [
                'name' => $contact->name,
                'url' => $contact->is_partial ? null : route('contacts.show', ['vault' => $this->vault, 'contact' => $contact]),
            ])->values()->all(),
            'userWasThere' => $lifeEvent->userWasThere,
            'editUrl' => $editable === null
                ? null
                : route('contacts.lifeEvents.edit', ['vault' => $this->vault, 'contact' => $editable, 'lifeEvent' => $lifeEvent->uuid]),
            'detailsUrl' => route('vaults.lifeEvents.show', ['vault' => $this->vault, 'lifeEvent' => $lifeEvent->uuid]),
            'detailsId' => "life-event-details-{$lifeEvent->uuid}",
            'isJustAdded' => $lifeEvent->id === $this->justAddedId,
        ];
    }

    private function dateOf(DashboardTimelineEvent $lifeEvent): string
    {
        $day = $lifeEvent->happenedOn;

        return match ($lifeEvent->precision) {
            DatePrecisionEnum::Day => DateFormatEnum::write($day, $this->dayFormat()),
            DatePrecisionEnum::Month => DateFormatEnum::write($day, 'F'),
            DatePrecisionEnum::Year => (string) $day->year,
            DatePrecisionEnum::Decade => __('Between :start and :end', ['start' => intdiv($day->year, 10) * 10, 'end' => intdiv($day->year, 10) * 10 + 9]),
            DatePrecisionEnum::Unknown => __('Date unknown'),
        };
    }

    private function relative(DashboardTimelineEvent $lifeEvent): ?string
    {
        $today = $this->today()->toDateString();
        $lastDay = $lifeEvent->endedOn ?? $lifeEvent->happenedOn;

        if ($lifeEvent->endedOn !== null && $lifeEvent->happenedOn->toDateString() <= $today && $lastDay->toDateString() >= $today) {
            return __('Happening now');
        }

        $day = $lastDay->toDateString() < $today ? $lastDay : $lifeEvent->happenedOn;

        // The stored day has no time zone: read it as that day where the reader is, not as midnight UTC.
        $day = $day->shiftTimezone($this->user->timezone)->startOfDay();
        $days = (int) $this->today()->diffInDays($day, false);

        if (abs($days) > self::RELATIVE_DAYS) {
            return null;
        }

        return match (true) {
            $day->isSameDay($this->today()) => __('Today'),
            $day->isSameDay($this->today()->addDay()) => __('Tomorrow'),
            $day->isSameDay($this->today()->subDay()) => __('Yesterday'),
            $days > 0 && $days < 14 => trans_choice('in :count day|in :count days', $days),
            $days > 0 => trans_choice('in :count week|in :count weeks', (int) round($days / 7)),
            $days > -14 => trans_choice(':count day ago|:count days ago', -$days),
            default => trans_choice(':count week ago|:count weeks ago', (int) round(-$days / 7)),
        };
    }

    private function groupThePreviousPageEndedIn(): ?string
    {
        if ($this->page === 1) {
            return null;
        }

        $last = $this->fetched()->first();

        return $last instanceof DashboardTimelineEvent ? $this->groupOf($last) : null;
    }

    private function groupOf(DashboardTimelineEvent $lifeEvent): string
    {
        return in_array($lifeEvent->precision, [DatePrecisionEnum::Day, DatePrecisionEnum::Month], true)
            ? $lifeEvent->happenedOn->format('Y-m')
            : "{$lifeEvent->happenedOn->year}-sometime";
    }

    /** @return list<string> */
    private function slicesToPageThrough(): array
    {
        if ($this->selectedSlice() === LifeEventTimeline::PAST) {
            return [LifeEventTimeline::UPCOMING, LifeEventTimeline::PAST];
        }

        $slices = array_column($this->timeline()->slices(), 'slice');

        return array_values(array_diff($slices, [LifeEventTimeline::PAST]));
    }

    private function labelOf(string $slice): string
    {
        return match ($slice) {
            LifeEventTimeline::UPCOMING => __('Upcoming'),
            LifeEventTimeline::PAST => __('Past'),
            default => $slice,
        };
    }

    private function url(string $slice, int $page = 1): string
    {
        return route('vaults.show', array_filter([
            'vault' => $this->vault,
            'slice' => $slice,
            'contact' => $this->chosenContact()?->uuid,
            'type' => $this->chosenType()?->uuid,
            'page' => $page > 1 ? $page : null,
        ], fn (mixed $value): bool => $value !== null));
    }

    private function dayFormat(): string
    {
        $format = $this->user->date_format->value
            ?? (string) AvailableLocales::details(app()->getLocale())['date_format'];

        return mb_trim((string) preg_replace('#[/.\-\s]*Y[/.\-\s]*#', ' ', $format));
    }

    private function today(): CarbonImmutable
    {
        return CarbonImmutable::now($this->user->timezone)->startOfDay();
    }
}
