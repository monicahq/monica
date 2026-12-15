<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\ShareLinkVisitFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Override;

/**
 * Class ShareLinkVisit
 *
 * One opening of a private link. Every link is journalled with its creation,
 * its last consultation and its revocation, and the first and the last of those
 * are columns on the link itself. This is the middle one, kept in detail.
 *
 * "Last viewed" answers almost nothing on its own. Somebody who shares a page
 * wants to know whether it was opened once or forty times, and roughly when,
 * and that is the question these rows answer.
 *
 * The visitor is never identified. There is no account behind them and none is
 * created, so what is kept is coarse: roughly when, roughly from where, and
 * whether a password had to be given. A failed attempt is written down too,
 * since it is the only signal the owner has that a link may have leaked.
 *
 * The address and the browser are personal data about somebody who never
 * agreed to anything. An instance that sets
 * `monica.share_link_visit_retention_in_days` has the visits older than that
 * pruned by the daily `model:prune`. Without it every visit is kept. The count
 * of openings is a column of the link, which the pruning never touches.
 *
 * @property int $id
 * @property int $account_id
 * @property int $share_link_id
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property string|null $country
 * @property bool $password_was_required
 * @property bool $password_failed
 * @property CarbonImmutable $viewed_at
 * @property CarbonImmutable $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read Account $account
 * @property-read ShareLink $shareLink
 */
#[Fillable([
    'account_id',
    'share_link_id',
    'ip_address',
    'user_agent',
    'country',
    'password_was_required',
    'password_failed',
    'viewed_at',
])]
class ShareLinkVisit extends Model
{
    /** @use HasFactory<ShareLinkVisitFactory> */
    use HasFactory;

    use MassPrunable;

    /**
     * How much of the browser announcement is kept. Anything longer than this
     * is somebody being creative rather than a browser, and the column would
     * refuse it.
     */
    public const int USER_AGENT_LENGTH = 512;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'password_was_required' => 'boolean',
            'password_failed' => 'boolean',
            'viewed_at' => 'datetime',
        ];
    }

    /**
     * Get the account the link belongs to.
     *
     * @return BelongsTo<Account, $this>
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    /**
     * Get the link that was opened.
     *
     * @return BelongsTo<ShareLink, $this>
     */
    public function shareLink(): BelongsTo
    {
        return $this->belongsTo(ShareLink::class);
    }

    public static function retentionDays(): ?int
    {
        $days = config('monica.share_link_visit_retention_in_days');

        if (is_string($days)) {
            $days = trim($days);
            $days = ctype_digit($days) ? filter_var(ltrim($days, '0'), FILTER_VALIDATE_INT) : false;
        }

        return is_int($days) && $days > 0 ? $days : null;
    }

    /**
     * The visits old enough to be removed under the retention policy.
     *
     * @return Builder<static>
     */
    public function prunable(): Builder
    {
        $days = self::retentionDays();
        $now = now();
        // MySQL timestamps cannot predate the Unix epoch. Check before subtracting to avoid date overflow.
        $earliest = CarbonImmutable::createFromTimestampUTC(0);

        if ($days === null || $days > $earliest->diffInDays($now)) {
            return static::query()->whereRaw('1 = 0');
        }

        return static::query()->where('viewed_at', '<', $now->subDays($days));
    }
}
