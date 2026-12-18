<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Vaults;

use App\Enums\KeepInTouchLaneEnum;
use App\Helpers\KeepInTouchBoard;
use App\Models\Contact;
use App\Models\User;
use App\Models\Vault;

class KeepInTouchBoardViewModel
{
    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
        private readonly string $query = '',
        private readonly ?int $movedContactId = null,
        private readonly bool $undone = false,
    ) {}

    public function user(): User
    {
        return $this->user;
    }

    public function vault(): Vault
    {
        return $this->vault;
    }

    public function title(): string
    {
        return __('Keep in touch');
    }

    public function query(): string
    {
        return $this->query;
    }

    public function boardUrl(): string
    {
        return route('vaults.keepInTouch.index', $this->vault);
    }

    public function undoUrl(): string
    {
        return route('vaults.keepInTouch.undo', $this->vault);
    }

    /**
     * Whether the vault holds no contact at all, in which case the board gives way to the steps that
     * fill it. The user's own contact does not count, since there is nobody to reconnect with there.
     */
    public function holdsNoContact(): bool
    {
        return once(fn (): bool => ! Contact::query()
            ->where('account_id', $this->user->account_id)
            ->where('vault_id', $this->vault->id)
            ->where('is_me', false)
            ->exists());
    }

    public function newContactUrl(): string
    {
        return route('contacts.new', $this->vault);
    }

    /**
     * What the free offer allows, said only when the account is at it, so the way to add somebody
     * stays on the screen and says why it is refused.
     */
    public function ceilingMessage(): ?string
    {
        $response = $this->user->inspect('create', Contact::class);

        return $response->denied() ? (string) $response->message() : null;
    }

    /**
     * Whether the vault holds nobody to sort yet, as opposed to nobody matching the filter.
     */
    private function holdsNobody(): bool
    {
        if ($this->query !== '') {
            return false;
        }

        foreach (KeepInTouchLaneEnum::cases() as $lane) {
            if ($this->board()->count($lane) > 0) {
                return false;
            }
        }

        return true;
    }

    /** @return list<array{lane: KeepInTouchLaneEnum, title: string, line: string|null, count: int, cards: list<KeepInTouchCard>, nextPageUrl: string|null, hint: string, accepts: bool, empty: string}> */
    public function lanes(): array
    {
        return array_map(fn (KeepInTouchLaneEnum $lane): array => $this->lane($lane), KeepInTouchLaneEnum::cases());
    }

    /** @return array{lane: KeepInTouchLaneEnum, title: string, line: string|null, count: int, cards: list<KeepInTouchCard>, nextPageUrl: string|null, hint: string, accepts: bool, empty: string} */
    public function lane(KeepInTouchLaneEnum $lane, int $page = 1): array
    {
        $contacts = $this->board()->page($lane, $page);

        return [
            'lane' => $lane,
            'title' => __($lane->label()),
            'line' => $lane->line() === null ? null : __($lane->line()),
            'count' => $contacts->total(),
            'cards' => $contacts->getCollection()->map(fn (Contact $contact): KeepInTouchCard => new KeepInTouchCard(contact: $contact, user: $this->user))->values()->all(),
            'nextPageUrl' => $contacts->hasMorePages()
                ? route('vaults.keepInTouch.lanes.show', ['vault' => $this->vault, 'lane' => $lane->value, 'page' => $page + 1, 'query' => $this->query === '' ? null : $this->query])
                : null,
            'hint' => match ($lane) {
                KeepInTouchLaneEnum::Undecided => __('Drop here to stop suggesting a moment to reconnect.'),
                KeepInTouchLaneEnum::Days => __('A number of days is chosen on the person’s page. Drop them in another column, or open their page.'),
                default => __('Drop here to keep in touch at the rhythm “:frequency”.', ['frequency' => __($lane->label())]),
            },
            'accepts' => $lane->acceptsCards(),
            'empty' => $this->emptyLane($lane),
        ];
    }

    /**
     * What an empty lane says in place of its people, so it reads as a place to put somebody.
     */
    private function emptyLane(KeepInTouchLaneEnum $lane): string
    {
        if ($this->query !== '') {
            return __('Nobody here matches your search.');
        }

        return match ($lane) {
            KeepInTouchLaneEnum::Undecided => $this->holdsNobody()
                ? __('Nobody in this vault yet.')
                : __('Everybody has a rhythm.'),
            KeepInTouchLaneEnum::Days => __('Nobody yet. Set a number of days on a person’s page.'),
            default => __('Nobody yet. Drag someone here to give them this rhythm.'),
        };
    }

    /**
     * The lanes a person can be moved to from the board, in the order of the board.
     *
     * @return list<array{value: string, label: string}>
     */
    public function moveTargets(): array
    {
        return array_values(array_map(
            fn (KeepInTouchLaneEnum $lane): array => ['value' => $lane->value, 'label' => __($lane->label())],
            array_filter(KeepInTouchLaneEnum::cases(), fn (KeepInTouchLaneEnum $lane): bool => $lane->acceptsCards()),
        ));
    }

    /**
     * What the last move left the person with, said above the board with the way to undo it.
     *
     * @return array{sentence: string, contactId: int, lane: string, undoable: bool}|null
     */
    public function status(): ?array
    {
        if ($this->movedContactId === null) {
            return null;
        }

        $contact = Contact::query()
            ->where('account_id', $this->user->account_id)
            ->where('vault_id', $this->vault->id)
            ->with('rhythm')
            ->find($this->movedContactId);

        if ($contact === null) {
            return null;
        }

        $contact->setRelation('vault', $this->vault);
        $contact->rhythm?->setRelation('contact', $contact);

        return [
            'sentence' => $this->undone
                ? __('The move of :name is undone.', ['name' => $contact->name])
                : new KeepInTouchCard(contact: $contact, user: $this->user)->movedSentence(),
            'contactId' => $contact->id,
            'lane' => KeepInTouchLaneEnum::fromRhythm($contact->rhythm)->value,
            'undoable' => ! $this->undone,
        ];
    }

    private function board(): KeepInTouchBoard
    {
        return once(fn (): KeepInTouchBoard => new KeepInTouchBoard(user: $this->user, vault: $this->vault, query: $this->query));
    }
}
