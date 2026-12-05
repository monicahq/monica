<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Jobs;

use Laravel\Scout\Jobs\RemoveFromSearchUniquely;

/**
 * Take records out of the search engine, once the transaction that removed them has committed, so
 * a transaction rolled back never leaves its records missing from search.
 */
class WithdrawRecordsFromSearch extends RemoveFromSearchUniquely
{
    public $afterCommit = true;
}
