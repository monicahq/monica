<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Models;

use App\Enums\RhythmFrequencyEnum;
use App\Enums\RhythmUnitEnum;
use Carbon\CarbonImmutable;
use Database\Factories\ContactRhythmFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Override;

/**
 * Class ContactRhythm
 *
 * How often the user wants to see a contact, which is what Keep in touch is built on. The row exists
 * only while Keep in touch is on for that contact: turning it off deletes it, and turning it on again
 * starts over.
 *
 * It stores what the user chose and nothing that can be worked out. When the user should reconnect is
 * computed every time from the contact's Last in touch, which life events alone maintain, so a life
 * event recorded, edited or deleted moves the suggestion without anything here being written.
 * `started_on` stands in for Last in touch while the contact has none.
 *
 * A snooze hides the suggestion until a day and changes nothing else. Once that day is reached the
 * date is simply ignored, so nothing has to wake up to clear it.
 *
 * The rhythm belongs to its contact and has no address of its own: every route reaches it through the
 * contact, which is already looked up inside the account and the vault.
 *
 * @property int $id
 * @property int $contact_id
 * @property int $interval_count
 * @property RhythmUnitEnum $interval_unit
 * @property CarbonImmutable $started_on
 * @property CarbonImmutable|null $snoozed_until
 * @property CarbonImmutable $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read Contact $contact
 * @property-read RhythmFrequencyEnum $frequency
 */
#[Fillable([
    'contact_id',
    'interval_count',
    'interval_unit',
    'started_on',
    'snoozed_until',
])]
class ContactRhythm extends Model
{
    /** @use HasFactory<ContactRhythmFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'interval_count' => 'integer',
            'interval_unit' => RhythmUnitEnum::class,
            'started_on' => 'date',
            'snoozed_until' => 'date',
        ];
    }

    /**
     * Get the contact the user wants to keep in touch with.
     *
     * @return BelongsTo<Contact, $this>
     */
    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    /**
     * Get the choice the interval was made from: one of the six offered, or a number of days.
     *
     * @return Attribute<RhythmFrequencyEnum, never>
     */
    protected function frequency(): Attribute
    {
        return Attribute::make(
            get: fn (): RhythmFrequencyEnum => RhythmFrequencyEnum::fromInterval($this->interval_count, $this->interval_unit),
        );
    }
}
