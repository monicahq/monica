<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\KeepInTouchLaneEnum;
use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * Every person of a vault who can be kept in touch with, put in the lane of their rhythm and in the
 * order of that lane: the most overdue first and the snoozed last in a rhythm lane, by name in Not
 * decided yet.
 *
 * Who is on the board follows `KeepInTouchList`: not the user's own contact, nobody archived, partial
 * or in the trash. The contacts are read in one query and grouped here, for the reason that class
 * gives.
 */
class KeepInTouchBoard
{
    public const int PER_PAGE = 20;

    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
        private readonly string $query = '',
    ) {}

    /** @return Collection<int, Contact> */
    public function lane(KeepInTouchLaneEnum $lane): Collection
    {
        return $this->lanes()->get($lane->value, collect());
    }

    public function count(KeepInTouchLaneEnum $lane): int
    {
        return $this->lane($lane)->count();
    }

    /** @return LengthAwarePaginator<int, Contact> */
    public function page(KeepInTouchLaneEnum $lane, int $page = 1, int $perPage = self::PER_PAGE): LengthAwarePaginator
    {
        $contacts = $this->lane($lane);
        $page = max(1, $page);

        return new LengthAwarePaginator(
            items: $contacts->forPage($page, $perPage)->values(),
            total: $contacts->count(),
            perPage: $perPage,
            currentPage: $page,
        );
    }

    /** @return Collection<string, Collection<int, Contact>> */
    private function lanes(): Collection
    {
        return once(function (): Collection {
            $contacts = Contact::query()
                ->where('account_id', $this->user->account_id)
                ->where('vault_id', $this->vault->id)
                ->where('is_me', false)
                ->where('is_deceased', false)
                ->listed()
                ->matchingSearch($this->query)
                ->with(['rhythm', 'avatar'])
                ->get();

            foreach ($contacts as $contact) {
                $contact->setRelation('vault', $this->vault);
                $contact->rhythm?->setRelation('contact', $contact);
            }

            return $contacts
                ->groupBy(fn (Contact $contact): string => KeepInTouchLaneEnum::fromRhythm($contact->rhythm)->value)
                ->map(fn (Collection $lane, string $value): Collection => $this->sort($lane, KeepInTouchLaneEnum::from($value)));
        });
    }

    /**
     * @param  Collection<int, Contact>  $contacts
     * @return Collection<int, Contact>
     */
    private function sort(Collection $contacts, KeepInTouchLaneEnum $lane): Collection
    {
        if ($lane === KeepInTouchLaneEnum::Undecided) {
            return $contacts->sortBy(fn (Contact $contact): string => $contact->sort_key)->values();
        }

        return $contacts->sortBy(function (Contact $contact): array {
            /** @var ContactRhythm $rhythm */
            $rhythm = $contact->rhythm;
            $schedule = KeepInTouchSchedule::for(rhythm: $rhythm, user: $this->user);

            return [$schedule->snoozedUntil() === null ? 0 : 1, $schedule->effectiveOn()->toDateString(), $contact->sort_key];
        })->values();
    }
}
