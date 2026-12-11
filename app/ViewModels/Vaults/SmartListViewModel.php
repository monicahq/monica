<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Vaults;

use App\Enums\ContactListColumnSourceEnum;
use App\Enums\ContactSortEnum;
use App\Enums\SortDirectionEnum;
use App\Exceptions\FilterTimedOut;
use App\Helpers\ContactListCatalogue;
use App\Helpers\ContactListCells;
use App\Helpers\FilterDefinition;
use App\Helpers\FilterQuery;
use App\Helpers\PageSize;
use App\Models\Contact;
use App\Models\ContactListColumn;
use App\Models\SmartList;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * The people a smart list holds, on the table People draws: the same rows, search, order and
 * pagination, less the columns the list hides. A list on hold, or one that took too long to
 * compute, holds nobody and says why.
 */
class SmartListViewModel
{
    public const int PER_PAGE = 50;

    private ?FilterDefinition $definition = null;

    /** @var LengthAwarePaginator<int, Contact>|null */
    private ?LengthAwarePaginator $contacts = null;

    /** @var list<ContactListColumn>|null */
    private ?array $columns = null;

    private ?int $headcount = null;

    private bool $timedOut = false;

    /**
     * @param  array{category: string|null, changed: int, unchanged: list<string>, previous: array<string, list<int>>}|null  $categoryChange
     */
    public function __construct(
        private readonly User $user,
        private readonly SmartList $smartList,
        private readonly string $query = '',
        private readonly ?ContactSortEnum $sort = null,
        private readonly ?SortDirectionEnum $direction = null,
        private readonly int|string $size = self::PER_PAGE,
        private readonly ?array $categoryChange = null,
    ) {}

    public function vault(): Vault
    {
        return $this->smartList->vault;
    }

    public function user(): User
    {
        return $this->user;
    }

    public function smartList(): SmartList
    {
        return $this->smartList;
    }

    public function title(): string
    {
        return $this->smartList->name;
    }

    public function description(): ?string
    {
        return $this->smartList->description;
    }

    public function isOnHold(): bool
    {
        return $this->definition()->isOnHold();
    }

    /** @return list<string> */
    public function onHoldReasons(): array
    {
        return array_values(array_unique(array_column(
            array_filter($this->definition()->issues(), fn (array $issue): bool => $issue['kind'] === 'invalid'),
            'reason',
        )));
    }

    public function timedOut(): bool
    {
        $this->headcount();

        return $this->timedOut;
    }

    /** Everybody the list holds, before a search narrows it. */
    public function headcount(): int
    {
        if ($this->headcount !== null) {
            return $this->headcount;
        }

        if ($this->isOnHold()) {
            return $this->headcount = 0;
        }

        try {
            return $this->headcount = FilterQuery::withinTimeLimit(fn (): int => $this->members()->count());
        } catch (FilterTimedOut) {
            $this->timedOut = true;

            return $this->headcount = 0;
        }
    }

    public function countLine(): string
    {
        if ($this->isOnHold() || $this->timedOut()) {
            return '';
        }

        if ($this->headcount() === 0) {
            return __('Nobody matches these conditions right now.');
        }

        return trans_choice(':count person matches.|:count people match.', $this->headcount());
    }

    /**
     * Whether nobody shows, which a search can cause on its own.
     */
    public function holdsNobody(): bool
    {
        return $this->isOnHold() || $this->timedOut() || $this->contacts()->total() === 0;
    }

    /**
     * @return list<array{label: string, url: string|null, ariaSort: string|null}>
     */
    public function headings(): array
    {
        $headings = [$this->heading(__('Name'), ContactSortEnum::Name)];

        foreach ($this->columns() as $column) {
            $headings[] = $this->heading($this->catalogue()->headingOf($column), $column->source->sort());
        }

        return $headings;
    }

    /**
     * The people on this page, in a single run with no heading, the shape People draws.
     *
     * @return list<array{label: string|null, count: int|null, people: list<array{uuid: string, name: string, isFavourite: bool, isArchived: bool, showsStar: bool, avatarUrl: string|null, url: string, cells: list<array{values: list<string>, whenEmpty: string, moreLabel: string|null}>}>}>
     */
    public function groups(): array
    {
        $contacts = $this->contacts()->items();

        if ($contacts === []) {
            return [];
        }

        $cells = new ContactListCells(
            user: $this->user,
            vault: $this->vault(),
            columns: $this->columns(),
            contacts: $contacts,
        );

        $people = [];

        foreach ($contacts as $contact) {
            $people[] = [
                'uuid' => $contact->uuid,
                'name' => $contact->name,
                'isFavourite' => $contact->is_favourite,
                'isArchived' => $contact->is_archived,
                'showsStar' => $contact->is_favourite,
                'avatarUrl' => $contact->avatar === null
                    ? null
                    : route('files.variants.show', ['vault' => $this->vault(), 'file' => $contact->avatar, 'size' => Contact::AVATAR_THUMBNAIL_PIXELS]),
                'url' => route('contacts.show', ['vault' => $this->vault(), 'contact' => $contact]),
                'cells' => array_map(fn (array $values, ContactListColumn $column): array => [
                    'values' => $values,
                    'whenEmpty' => $column->source === ContactListColumnSourceEnum::LastSpoke ? __('Not yet') : '—',
                    'moreLabel' => count($values) > 1 ? trans_choice('Show :count more|Show :count more', count($values) - 1) : null,
                ], $cells->for($contact), $this->columns()),
            ];
        }

        return [['label' => null, 'count' => null, 'people' => $people]];
    }

    /** @return LengthAwarePaginator<int, Contact> */
    public function contacts(): LengthAwarePaginator
    {
        if ($this->contacts !== null) {
            return $this->contacts;
        }

        if ($this->isOnHold() || $this->timedOut()) {
            return $this->contacts = new LengthAwarePaginator([], 0, self::PER_PAGE);
        }

        try {
            return $this->contacts = FilterQuery::withinTimeLimit(fn (): LengthAwarePaginator => PageSize::paginate(
                $this->members()
                    ->matchingSearch($this->query)
                    ->sortedBy($this->currentSort(), $this->currentDirection())
                    ->with(['structureVersion.structure.owner', 'avatar']),
                $this->size,
            ));
        } catch (FilterTimedOut) {
            $this->timedOut = true;

            return $this->contacts = new LengthAwarePaginator([], 0, self::PER_PAGE);
        }
    }

    /**
     * The vault's columns, less those no template supplies any more and those this list hides.
     *
     * @return list<ContactListColumn>
     */
    public function columns(): array
    {
        $hidden = $this->smartList->hidden_column_ids ?? [];

        return $this->columns ??= array_values(array_filter(
            $this->catalogue()->shownColumnsOf($this->vault()),
            fn (ContactListColumn $column): bool => ! in_array($column->id, $hidden, true),
        ));
    }

    /**
     * Every column of the vault, with whether this list shows it.
     *
     * @return list<array{id: int, label: string, isShown: bool}>
     */
    public function columnChoices(): array
    {
        $hidden = $this->smartList->hidden_column_ids ?? [];

        return array_map(fn (ContactListColumn $column): array => [
            'id' => $column->id,
            'label' => $this->catalogue()->headingOf($column),
            'isShown' => ! in_array($column->id, $hidden, true),
        ], $this->catalogue()->shownColumnsOf($this->vault()));
    }

    public function query(): string
    {
        return $this->query;
    }

    public function sort(): string
    {
        return $this->currentSort()->value;
    }

    public function direction(): string
    {
        return $this->currentDirection()->value;
    }

    public function size(): int|string
    {
        return $this->size;
    }

    public function defaultSize(): int
    {
        return self::PER_PAGE;
    }

    public function searchUrl(): string
    {
        return route('smartLists.show', ['vault' => $this->vault(), 'smartList' => $this->smartList]);
    }

    public function editUrl(): string
    {
        return route('smartLists.edit', ['vault' => $this->vault(), 'smartList' => $this->smartList]);
    }

    public function duplicateUrl(): string
    {
        return route('smartLists.duplicate.create', ['vault' => $this->vault(), 'smartList' => $this->smartList]);
    }

    public function destroyUrl(): string
    {
        return route('smartLists.destroy', ['vault' => $this->vault(), 'smartList' => $this->smartList]);
    }

    public function viewUrl(): string
    {
        return route('smartLists.view.update', ['vault' => $this->vault(), 'smartList' => $this->smartList]);
    }

    /**
     * What the bulk actions of People need, borrowed from People so both screens act the same.
     */
    public function people(): ContactsViewModel
    {
        return once(fn (): ContactsViewModel => new ContactsViewModel(
            user: $this->user,
            vault: $this->vault(),
            categoryChange: $this->categoryChange,
        ));
    }

    /** @return Builder<Contact> */
    private function members(): Builder
    {
        return new FilterQuery(definition: $this->definition())->contacts();
    }

    private function definition(): FilterDefinition
    {
        return $this->definition ??= $this->smartList->definitionFor($this->user);
    }

    private function currentSort(): ContactSortEnum
    {
        return $this->sort
            ?? $this->smartList->sort
            ?? ContactSortEnum::tryFrom((string) $this->user->contact_list_sort)
            ?? ContactSortEnum::Name;
    }

    private function currentDirection(): SortDirectionEnum
    {
        if ($this->sort !== null) {
            return $this->direction ?? SortDirectionEnum::Ascending;
        }

        return $this->smartList->direction
            ?? SortDirectionEnum::tryFrom((string) $this->user->contact_list_direction)
            ?? SortDirectionEnum::Ascending;
    }

    /** @return array{label: string, url: string|null, ariaSort: string|null} */
    private function heading(string $label, ?ContactSortEnum $sort): array
    {
        if ($sort === null) {
            return ['label' => $label, 'url' => null, 'ariaSort' => null];
        }

        $isCurrent = $sort === $this->currentSort();
        $firstWay = $sort->isChronological() ? SortDirectionEnum::Descending : SortDirectionEnum::Ascending;
        $otherWay = $this->currentDirection() === SortDirectionEnum::Ascending ? SortDirectionEnum::Descending : SortDirectionEnum::Ascending;

        return [
            'label' => $label,
            'url' => route('smartLists.show', [
                'vault' => $this->vault(),
                'smartList' => $this->smartList,
                'query' => $this->query === '' ? null : $this->query,
                'sort' => $sort->value,
                'direction' => ($isCurrent ? $otherWay : $firstWay)->value,
                'size' => $this->size === self::PER_PAGE ? null : $this->size,
            ]),
            'ariaSort' => $isCurrent ? ($this->currentDirection() === SortDirectionEnum::Ascending ? 'ascending' : 'descending') : null,
        ];
    }

    private function catalogue(): ContactListCatalogue
    {
        return once(fn (): ContactListCatalogue => new ContactListCatalogue($this->vault()->account));
    }
}
