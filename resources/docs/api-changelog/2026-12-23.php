<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'date' => '2026-12-23',
    'entries' => [
        [
            'id' => 'notification-channel-proof-destination',
            'kind' => 'Changed',
            'group' => 'Notification channels',
            'title' => 'A new destination has to be proved before anything is sent to it',
            'summary' => 'Asking for a code with a destination other than the one saved now throws away the proof and switches the channel off. Confirm the code, then switch the channel on again. A request answered with 422 leaves the destination as it was.',
            'why' => 'The destination was saved even when the request was refused, and it kept the proof given for the previous one.',
            'breaking' => false,
            'changes' => [
                ['field' => 'destination', 'change' => 'Changed', 'endpoints' => ['POST /notification-channels/{channel}/proof']],
            ],
        ],
        [
            'id' => 'notification-channel-proof-rate-limit',
            'kind' => 'Changed',
            'group' => 'Notification channels',
            'title' => 'Asking for a proof code has its own rate limit',
            'summary' => 'A user may ask for three codes per minute and ten per day, whatever the destination. A request past either limit answers 429.',
            'why' => 'Removing or changing the destination started the count of codes again, so there was no limit on how many could be sent.',
            'breaking' => false,
            'changes' => [
                ['field' => 'rate limit', 'change' => 'Changed', 'endpoints' => ['POST /notification-channels/{channel}/proof']],
            ],
        ],
    ],
];
