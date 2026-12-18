<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\KeepInTouchStatusEnum;
use App\Enums\KeepInTouchViewEnum;
use App\Models\ContactRhythm;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;

/**
 * The contacts a user keeps in touch with, in a vault or across the account, each with its schedule
 * worked out, filtered to one Keep in touch view of the dashboard and put in its order.
 *
 * The suggested date depends on calendar months, which no SQL shared by every supported database can
 * add, so the rhythms are read in one query and the rest happens here. A vault holds a few hundred at
 * most, and a thousand is still a single query and a sort.
 *
 * Who can be listed is the same rule `ContactPolicy::keepInTouch()` answers for one contact: not the
 * user's own contact, nobody archived, partial, deceased or in the trash. It is written as a query here because
 * a policy answers one record at a time.
 */
class KeepInTouchList
{
    public function __construct(
        private readonly User $user,
    ) {}

    /** @return Collection<int, KeepInTouchSchedule> */
    public function schedules(?Vault $vault = null): Collection
    {
        return $this->rhythms($vault)
            ->with($vault === null ? ['contact.vault', 'contact.avatar'] : ['contact.avatar'])
            ->get()
            ->map(function (ContactRhythm $rhythm) use ($vault): KeepInTouchSchedule {
                if ($vault !== null) {
                    $rhythm->contact->setRelation('vault', $vault);
                }

                return KeepInTouchSchedule::for(rhythm: $rhythm, user: $this->user);
            })
            ->values();
    }

    public function hasRhythms(Vault $vault): bool
    {
        return $this->rhythms($vault)->exists();
    }

    /** @return Builder<ContactRhythm> */
    private function rhythms(?Vault $vault): Builder
    {
        return ContactRhythm::query()
            ->whereHas('contact', function (Builder $query) use ($vault): void {
                $query->where('account_id', $this->user->account_id)
                    ->when($vault !== null, fn (Builder $query): Builder => $query->where('vault_id', $vault?->id))
                    ->where('is_me', false)
                    ->where('is_archived', false)
                    ->where('is_partial', false)
                    ->where('is_deceased', false);
            });
    }

    /**
     * @param  Collection<int, KeepInTouchSchedule>  $schedules
     * @return Collection<int, KeepInTouchSchedule>
     */
    public static function view(Collection $schedules, KeepInTouchViewEnum $view): Collection
    {
        $byName = fn (KeepInTouchSchedule $schedule): string => $schedule->rhythm()->contact->sort_key ?? '';

        $listed = match ($view) {
            KeepInTouchViewEnum::NeedsAttention => $schedules
                ->filter(fn (KeepInTouchSchedule $schedule): bool => $schedule->status()->needsAttention())
                ->sortBy([
                    fn (KeepInTouchSchedule $a, KeepInTouchSchedule $b): int => $a->nextOn() <=> $b->nextOn(),
                    fn (KeepInTouchSchedule $a, KeepInTouchSchedule $b): int => $byName($a) <=> $byName($b),
                ]),
            KeepInTouchViewEnum::Upcoming => $schedules
                ->filter(fn (KeepInTouchSchedule $schedule): bool => in_array($schedule->status(), [KeepInTouchStatusEnum::Upcoming, KeepInTouchStatusEnum::Snoozed], true))
                ->sortBy([
                    fn (KeepInTouchSchedule $a, KeepInTouchSchedule $b): int => $a->effectiveOn() <=> $b->effectiveOn(),
                    fn (KeepInTouchSchedule $a, KeepInTouchSchedule $b): int => $byName($a) <=> $byName($b),
                ]),
            KeepInTouchViewEnum::All => $schedules->sortBy([
                fn (KeepInTouchSchedule $a, KeepInTouchSchedule $b): int => $byName($a) <=> $byName($b),
                fn (KeepInTouchSchedule $a, KeepInTouchSchedule $b): int => $a->rhythm()->contact_id <=> $b->rhythm()->contact_id,
            ]),
        };

        return $listed->values();
    }

    /**
     * @param  Collection<int, KeepInTouchSchedule>  $schedules
     * @return LengthAwarePaginator<int, KeepInTouchSchedule>
     */
    public static function page(Collection $schedules, int $perPage, ?int $page = null): LengthAwarePaginator
    {
        $perPage = max(1, $perPage);
        $lastPage = max(1, (int) ceil($schedules->count() / $perPage));
        $page = min(max(1, $page ?? Paginator::resolveCurrentPage()), $lastPage);

        return new LengthAwarePaginator(
            items: $schedules->forPage($page, $perPage)->values(),
            total: $schedules->count(),
            perPage: $perPage,
            currentPage: $page,
            options: ['path' => Paginator::resolveCurrentPath(), 'query' => request()->query()],
        );
    }
}
