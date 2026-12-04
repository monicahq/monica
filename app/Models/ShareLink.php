<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Models;

use App\Models\Concerns\HasUuids;
use App\Models\Concerns\ResolvesModelInVault;
use Carbon\CarbonImmutable;
use Database\Factories\ShareLinkFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Override;

/**
 * Class ShareLink
 *
 * A private link giving read access to one contact page, the way a document is
 * shared.
 *
 * It is not collaborative access to the application. Whoever opens it needs no
 * account and never becomes a user of the account they are looking into, and
 * sharing brings back none of what the product refused: no fine grained
 * permissions, no editing by several people, no collective ownership. Nothing
 * built on this may ever lead to a write.
 *
 * Everything sensitive is out until the owner says otherwise. Every inclusion
 * here is false to begin with. A section is shown only when its id is in
 * `included_section_ids`, which names sections rather than their placements in
 * one template version, so a section added later, or brought by a merge, stays
 * hidden until the owner ticks it. Life events are tightened one by one with
 * `excluded_life_event_ids`.
 *
 * Only the hash of the token is kept, as for a magic link, so a database dump
 * yields no working link. The plain token exists for the length of the request
 * that mints it, on {@see ShareLink::$plainToken}, and never again.
 *
 * @property int $id
 * @property string $uuid
 * @property int $account_id
 * @property int $vault_id
 * @property string $shareable_type
 * @property int $shareable_id
 * @property string $token
 * @property string $label
 * @property string|null $recipient_hint
 * @property string|null $password_hash
 * @property CarbonImmutable|null $expires_at
 * @property CarbonImmutable|null $revoked_at
 * @property bool $includes_files
 * @property bool $includes_life_events
 * @property bool $includes_life_event_narrative
 * @property bool $includes_day_narrative
 * @property bool $includes_relationships
 * @property bool $includes_groups
 * @property bool $includes_sensitive_fields
 * @property array<array-key, mixed> $included_section_ids
 * @property array<array-key, mixed> $excluded_life_event_ids
 * @property int $view_count
 * @property CarbonImmutable|null $last_viewed_at
 * @property int|null $created_by_user_id
 * @property CarbonImmutable $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read Account $account
 * @property-read Vault $vault
 * @property-read Contact|Vault $shareable
 * @property-read User|null $createdBy
 */
#[RouteKey('uuid')]
#[Fillable([
    'account_id',
    'vault_id',
    'shareable_type',
    'shareable_id',
    'token',
    'label',
    'recipient_hint',
    'password_hash',
    'expires_at',
    'revoked_at',
    'includes_files',
    'includes_life_events',
    'includes_life_event_narrative',
    'includes_day_narrative',
    'includes_relationships',
    'includes_groups',
    'includes_sensitive_fields',
    'included_section_ids',
    'excluded_life_event_ids',
    'view_count',
    'last_viewed_at',
    'created_by_user_id',
])]
class ShareLink extends Model
{
    /** @use HasFactory<ShareLinkFactory> */
    use HasFactory;

    use HasUuids;
    use ResolvesModelInVault;

    /**
     * How long the token in the URL is before it is hashed. It is the only
     * secret protecting what the link opens, so it is long enough that guessing
     * one is not a strategy.
     */
    public const int TOKEN_LENGTH = 64;

    /**
     * The token that goes in the URL, in plain text. It is set the moment the
     * link is made and is never written down, so a link whoever made it fails
     * to copy is lost rather than recoverable.
     */
    public ?string $plainToken = null;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'revoked_at' => 'datetime',
            'includes_files' => 'boolean',
            'includes_life_events' => 'boolean',
            'includes_life_event_narrative' => 'boolean',
            'includes_day_narrative' => 'boolean',
            'includes_relationships' => 'boolean',
            'includes_groups' => 'boolean',
            'includes_sensitive_fields' => 'boolean',
            'included_section_ids' => 'array',
            'excluded_life_event_ids' => 'array',
            'view_count' => 'integer',
            'last_viewed_at' => 'datetime',
        ];
    }

    /**
     * Get the account that created the link.
     *
     * @return BelongsTo<Account, $this>
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    /**
     * Get the vault being shared, or the vault of the contact being shared.
     *
     * @return BelongsTo<Vault, $this>
     */
    public function vault(): BelongsTo
    {
        return $this->belongsTo(Vault::class);
    }

    /**
     * Get what is shared, which is a contact.
     *
     * @return MorphTo<Model, $this>
     */
    public function shareable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get the user who created the link.
     *
     * @return BelongsTo<User, $this>
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    /**
     * Get every opening of the link, newest first. Revoking one keeps them:
     * knowing whether something was read once or forty times is what makes
     * sharing feel safe enough to do.
     *
     * @return HasMany<ShareLinkVisit, $this>
     */
    public function visits(): HasMany
    {
        return $this->hasMany(ShareLinkVisit::class)->latest('viewed_at');
    }

    /**
     * Get whether the link still opens anything.
     */
    public function isUsable(): bool
    {
        if ($this->revoked_at !== null) {
            return false;
        }

        return $this->expires_at === null || $this->expires_at->isFuture();
    }

    /**
     * Get whether a password has to be given before it opens.
     */
    public function isProtectedByAPassword(): bool
    {
        return $this->password_hash !== null;
    }
}
