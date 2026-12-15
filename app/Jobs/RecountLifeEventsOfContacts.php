<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Jobs;

use App\Actions\RecountsLifeEvents;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Work the count of life events, the latest one and Last in touch out again for a list of contacts,
 * after their participations were changed outside an action. It is on a queue because a backfill can
 * reach every contact of an instance, and it is safe to run twice since it only reads the records.
 */
class RecountLifeEventsOfContacts implements ShouldQueue
{
    use Queueable;
    use RecountsLifeEvents;

    /** @param  array<int, int>  $contactIds */
    public function __construct(
        public readonly array $contactIds,
    ) {}

    public function handle(): void
    {
        collect($this->contactIds)
            ->unique()
            ->chunk(200)
            ->each(fn ($contactIds) => $this->recountLifeEventsOf($contactIds->values()->all()));
    }
}
