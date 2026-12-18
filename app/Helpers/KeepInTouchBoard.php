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
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * Every person of a vault who can be kept in touch with, put in the lane of their rhythm and in the
 * order of that lane: the most overdue first and the snoozed last in a rhythm lane, by name in Not
 * decided yet.
 *
 * Who is on the board follows `KeepInTouchList`: not the user's own contact, nobody archived, partial
 * or in the trash. The database can page Not decided yet by name. Only contacts with a rhythm
 * need calendar calculations in PHP, as in KeepInTouchList.
 */
class KeepInTouchBoard
{
    public const int PER_PAGE = 20;

    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
        private readonly string $query = '',
    ) {}

    public function count(KeepInTouchLaneEnum $lane): int
    {
        if ($lane === KeepInTouchLaneEnum::Undecided) {
            return once(fn (): int => $this->undecided()->count());
        }

        return $this->scheduledLanes()->get($lane->value)?->count() ?? 0;
    }

    /** @return LengthAwarePaginator<int, Contact> */
    public function page(KeepInTouchLaneEnum $lane, int $page = 1, int $perPage = self::PER_PAGE): LengthAwarePaginator
    {
        $page = max(1, $page);

        if ($lane === KeepInTouchLaneEnum::Undecided) {
            $contacts = $this->undecided()
                ->with('avatar')
                ->orderBy('sort_key')
                ->orderBy('id')
                ->paginate(perPage: $perPage, page: $page, total: $this->count($lane));

            foreach ($contacts as $contact) {
                $contact->setRelation('vault', $this->vault);
                $contact->setRelation('rhythm', null);
            }

            return $contacts;
        }

        $contacts = $this->sort($this->scheduledLanes()->get($lane->value, collect()));

        return new LengthAwarePaginator(
            items: $contacts->forPage($page, $perPage)->values(),
            total: $contacts->count(),
            perPage: $perPage,
            currentPage: $page,
        );
    }

    /** @return Builder<Contact> */
    private function contacts(): Builder
    {
        return Contact::query()
            ->where('account_id', $this->user->account_id)
            ->where('vault_id', $this->vault->id)
            ->where('is_me', false)
            ->where('is_deceased', false)
            ->listed()
            ->matchingSearch($this->query);
    }

    /** @return Builder<Contact> */
    private function undecided(): Builder
    {
        return $this->contacts()->doesntHave('rhythm');
    }

    /** @return Collection<int|string, Collection<int, Contact>> */
    private function scheduledLanes(): Collection
    {
        return once(function (): Collection {
            $contacts = $this->contacts()
                ->has('rhythm')
                ->with(['rhythm', 'avatar'])
                ->get();

            foreach ($contacts as $contact) {
                $contact->setRelation('vault', $this->vault);
                $contact->rhythm?->setRelation('contact', $contact);
            }

            return $contacts->toBase()->groupBy(fn (Contact $contact): string => KeepInTouchLaneEnum::fromRhythm($contact->rhythm)->value);
        });
    }

    /**
     * @param  Collection<int, Contact>  $contacts
     * @return Collection<int, Contact>
     */
    private function sort(Collection $contacts): Collection
    {
        return $contacts->sortBy(function (Contact $contact): array {
            /** @var ContactRhythm $rhythm */
            $rhythm = $contact->rhythm;
            $schedule = KeepInTouchSchedule::for(rhythm: $rhythm, user: $this->user);

            return [$schedule->snoozedUntil() === null ? 0 : 1, $schedule->effectiveOn()->toDateString(), $contact->sort_key];
        })->values();
    }
}
