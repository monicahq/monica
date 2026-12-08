<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Resources;

use App\Enums\KeepInTouchStatusEnum;
use App\Enums\KeepInTouchViewEnum;
use App\Enums\RhythmFrequencyEnum;
use App\Helpers\KeepInTouchSchedule;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/** @mixin Contact */
class ContactRhythmResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        $rhythm = $this->rhythm;
        $schedule = $rhythm === null ? null : KeepInTouchSchedule::for(rhythm: $rhythm->setRelation('contact', $this->resource), user: $request->user());

        return [
            'type' => 'contact_rhythm',
            'id' => $this->uuid,
            'attributes' => [
                'status' => $schedule?->status()->value ?? KeepInTouchStatusEnum::Disabled->value,
                'frequency' => $rhythm?->frequency->value,
                'days' => $rhythm?->frequency === RhythmFrequencyEnum::Days ? $rhythm->interval_count : null,
                'started_on' => $rhythm?->started_on->toDateString(),
                'last_in_touch_on' => $schedule?->lastInTouchOn()?->toDateString() ?? $this->last_interaction_at?->toDateString(),
                'next_on' => $schedule?->nextOn()->toDateString(),
                'effective_on' => $schedule?->effectiveOn()->toDateString(),
                'snoozed_until' => $schedule?->snoozedUntil()?->toDateString(),
                'overdue_days' => $schedule?->overdueDays() ?? 0,
            ],
            'contact' => [
                'id' => $this->uuid,
                'name' => $this->name,
                'links' => [
                    'self' => route('api.v1.contacts.show', [$this->vault, $this->resource]),
                    'web' => route('contacts.show', [$this->vault, $this->resource]),
                ],
            ],
            'links' => [
                'self' => route('api.v1.contacts.rhythm.show', [$this->vault, $this->resource]),
                'web' => route(KeepInTouchViewEnum::NeedsAttention->routeName(), $this->vault),
            ],
        ];
    }
}
