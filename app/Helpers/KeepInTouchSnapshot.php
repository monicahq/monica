<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Models\Contact;

/**
 * A contact's rhythm as it stood before a move on the Keep in touch board, kept so the move can be
 * undone exactly: the rhythm, the day it started and its snooze, or that there was none.
 */
class KeepInTouchSnapshot
{
    public function __construct(
        public readonly int $contactId,
        public readonly ?string $frequency,
        public readonly ?int $intervalCount,
        public readonly ?string $startedOn,
        public readonly ?string $snoozedUntil,
    ) {}

    public static function of(Contact $contact): self
    {
        $rhythm = $contact->rhythm;

        return new self(
            contactId: $contact->id,
            frequency: $rhythm?->frequency->value,
            intervalCount: $rhythm?->interval_count,
            startedOn: $rhythm?->started_on->toDateString(),
            snoozedUntil: $rhythm?->snoozed_until?->toDateString(),
        );
    }

    /** @param  array{contact_id: int, frequency: string|null, interval_count: int|null, started_on: string|null, snoozed_until: string|null}  $values */
    public static function fromArray(array $values): self
    {
        return new self(
            contactId: $values['contact_id'],
            frequency: $values['frequency'],
            intervalCount: $values['interval_count'],
            startedOn: $values['started_on'],
            snoozedUntil: $values['snoozed_until'],
        );
    }

    /** @return array{contact_id: int, frequency: string|null, interval_count: int|null, started_on: string|null, snoozed_until: string|null} */
    public function toArray(): array
    {
        return [
            'contact_id' => $this->contactId,
            'frequency' => $this->frequency,
            'interval_count' => $this->intervalCount,
            'started_on' => $this->startedOn,
            'snoozed_until' => $this->snoozedUntil,
        ];
    }
}
