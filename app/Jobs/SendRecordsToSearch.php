<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Jobs;

use Laravel\Scout\Jobs\MakeSearchableUniquely;

/**
 * Send records to the search engine, once the transaction that changed them has committed. Sent
 * earlier, a worker can read the records before they exist, index nothing, and release the lock
 * that absorbed every later sync of the same records. Sending a chunk twice writes the same
 * documents, so a queue that delivers it a second time may run it again instead of dropping it.
 */
class SendRecordsToSearch extends MakeSearchableUniquely
{
    public $afterCommit = true;

    public $tries = 3;
}
