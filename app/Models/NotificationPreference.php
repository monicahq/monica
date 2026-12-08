<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Models;

use App\Enums\KeepInTouchDigestEnum;
use App\Enums\NotificationDeliveryModeEnum;
use Carbon\CarbonImmutable;
use Database\Factories\NotificationPreferenceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Override;

/**
 * How the account wants to be told things.
 *
 * Section 10.4 puts this at the account level and names exactly what it holds:
 * the channels that are on, the hours during which nothing may disturb, and
 * whether things arrive at once or folded into a daily summary. It is one row
 * rather than a handful of columns scattered over the account, because delivery
 * reads all of it together on every single send.
 *
 * It adds no lead time. A reminder is told on its day and at its rule's hour,
 * and nothing here moves a notification earlier than that.
 *
 * Which channels are switched on is not here. That is one row per channel in
 * `notification_channels`, because a channel carries a destination, a
 * credential and a state of its own, and because adding a channel to the
 * product must not mean adding a column here.
 *
 * Turning every channel off is allowed. Somebody who wants silence should not
 * have to go and disable every rule they ever made to get it.
 *
 * The keep in touch email is the one exception to folding: it is a list worked out
 * at the hour it is sent rather than notifications waiting to be told, so it has
 * its own choice here, off by default, and reads the digest hour and zone above.
 *
 * @property int $id
 * @property int $account_id
 * @property bool $quiet_hours_are_enabled
 * @property string|null $quiet_hours_start
 * @property string|null $quiet_hours_end
 * @property NotificationDeliveryModeEnum $delivery_mode
 * @property string|null $digest_time
 * @property array<array-key, mixed>|null $digest_weekdays
 * @property string $timezone
 * @property array<array-key, mixed>|null $type_overrides
 * @property KeepInTouchDigestEnum $keep_in_touch_digest
 * @property CarbonImmutable $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read Account $account
 */
#[Fillable([
    'account_id',
    'quiet_hours_are_enabled',
    'quiet_hours_start',
    'quiet_hours_end',
    'delivery_mode',
    'digest_time',
    'digest_weekdays',
    'timezone',
    'type_overrides',
    'keep_in_touch_digest',
])]
class NotificationPreference extends Model
{
    /** @use HasFactory<NotificationPreferenceFactory> */
    use HasFactory;

    /**
     * The hour a daily summary goes out when nobody has said otherwise. Six in
     * the evening is when somebody reads a list of what is coming, rather than
     * the hour they are still working through the day.
     */
    public const string DEFAULT_DIGEST_TIME = '18:00';

    /**
     * The values a row holds before the database gives it its defaults.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'keep_in_touch_digest' => 'off',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'quiet_hours_are_enabled' => 'boolean',
            'delivery_mode' => NotificationDeliveryModeEnum::class,
            'digest_weekdays' => 'array',
            'type_overrides' => 'array',
            'keep_in_touch_digest' => KeepInTouchDigestEnum::class,
        ];
    }

    /**
     * Get the start of the quiet hours as hours and minutes. MySQL and
     * PostgreSQL return a time column with its seconds, which the rule for a
     * time of day refuses when the value is sent back unchanged.
     *
     * @return Attribute<string|null, string|null>
     */
    protected function quietHoursStart(): Attribute
    {
        return Attribute::get(fn (?string $value): ?string => $value === null ? null : mb_substr($value, 0, 5));
    }

    /**
     * Get the end of the quiet hours as hours and minutes.
     *
     * @return Attribute<string|null, string|null>
     */
    protected function quietHoursEnd(): Attribute
    {
        return Attribute::get(fn (?string $value): ?string => $value === null ? null : mb_substr($value, 0, 5));
    }

    /**
     * Get the time the daily summary is sent as hours and minutes.
     *
     * @return Attribute<string|null, string|null>
     */
    protected function digestTime(): Attribute
    {
        return Attribute::get(fn (?string $value): ?string => $value === null ? null : mb_substr($value, 0, 5));
    }

    /**
     * Get the account the preferences belong to.
     *
     * @return BelongsTo<Account, $this>
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    /**
     * Whether everything is folded into one summary rather than arriving on its
     * own.
     */
    public function foldsIntoADigest(): bool
    {
        return $this->delivery_mode === NotificationDeliveryModeEnum::Digest;
    }
}
