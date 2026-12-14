<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Models;

use App\Enums\TestimonialModerationStatusEnum;
use App\Enums\TestimonialPublicationStatusEnum;
use App\Models\Concerns\HasUuids;
use Carbon\CarbonImmutable;
use Database\Factories\TestimonialFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Override;

/**
 * Class Testimonial
 *
 * One version of what a person wrote about Monica, which the administrators read, approve and
 * add by hand to the marketing website. It is private until an administrator marks it published,
 * and nothing is published without the agreement its author recorded for exactly this version.
 *
 * It belongs to a user and to no account or vault, and keeps no link to the user once the account
 * is deleted, so a published one can wait for its removal from the website without anybody
 * reaching it through a person. The photo lives in a folder of its own, outside the account's
 * files, so deleting the account never takes a photo a removal request still needs.
 *
 * It holds two statuses that move independently: moderation (pending, approved, rejected) and
 * publication (unpublished, published, removal requested).
 *
 * @property int $id
 * @property string $uuid
 * @property int|null $user_id
 * @property string $display_name
 * @property string $body
 * @property string|null $website
 * @property string|null $photo_disk
 * @property string|null $photo_path
 * @property TestimonialModerationStatusEnum $moderation_status
 * @property TestimonialPublicationStatusEnum $publication_status
 * @property TestimonialModerationStatusEnum|null $resubmitted_from
 * @property string|null $rejection_reason
 * @property int $version
 * @property string $consent_destination
 * @property CarbonImmutable $submitted_at
 * @property CarbonImmutable $consented_at
 * @property CarbonImmutable|null $consent_revoked_at
 * @property CarbonImmutable|null $approved_at
 * @property CarbonImmutable|null $rejected_at
 * @property CarbonImmutable|null $published_at
 * @property CarbonImmutable|null $withdrawn_at
 * @property CarbonImmutable|null $author_deleted_at
 * @property CarbonImmutable $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read User|null $user
 * @property-read Collection<int, TestimonialEvent> $events
 * @property-read string $reference
 */
#[RouteKey('uuid')]
#[Fillable([
    'user_id',
    'display_name',
    'body',
    'website',
    'photo_disk',
    'photo_path',
    'moderation_status',
    'publication_status',
    'resubmitted_from',
    'rejection_reason',
    'version',
    'consent_destination',
    'submitted_at',
    'consented_at',
    'consent_revoked_at',
    'approved_at',
    'rejected_at',
    'published_at',
    'withdrawn_at',
    'author_deleted_at',
])]
class Testimonial extends Model
{
    /** @use HasFactory<TestimonialFactory> */
    use HasFactory;

    use HasUuids;

    public const string DESTINATION = 'monicahq.com';

    public const int MAXIMUM_BODY_LENGTH = 1000;

    public const int MAXIMUM_NAME_LENGTH = 100;

    public const int MAXIMUM_PHOTO_SIZE_IN_KILOBYTES = 2048;

    /**
     * Get the author, who is gone once their account is deleted.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get what happened to it, oldest first.
     *
     * @return HasMany<TestimonialEvent, $this>
     */
    public function events(): HasMany
    {
        return $this->hasMany(TestimonialEvent::class)->orderBy('created_at')->orderBy('id');
    }

    /**
     * Get the short number administrators quote, taken from its uuid.
     *
     * @return Attribute<string, never>
     */
    protected function reference(): Attribute
    {
        return Attribute::make(
            get: fn (): string => 'TES-'.Str::upper(Str::substr($this->uuid, 0, 8)),
        );
    }

    /**
     * What the marketing website may show, and nothing else. Nothing about the author's account
     * is ever selected into it.
     *
     * @return array{quote: string, name: string, website: string|null, avatar: string|null}
     */
    public function forTheWebsite(): array
    {
        return [
            'quote' => $this->body,
            'name' => $this->display_name,
            'website' => $this->website,
            'avatar' => $this->photo_path === null ? null : $this->photoFileName(),
        ];
    }

    public function photoFileName(): string
    {
        return Str::slug($this->display_name, '-', null) !== ''
            ? Str::slug($this->display_name).'.webp'
            : 'photo.webp';
    }

    public static function directoryFor(string $uuid): string
    {
        return "testimonials/{$uuid}";
    }

    public function hasPhoto(): bool
    {
        return $this->photo_path !== null;
    }

    public function removePhoto(): void
    {
        if ($this->photo_path === null) {
            return;
        }

        Storage::disk((string) $this->photo_disk)->deleteDirectory(self::directoryFor($this->uuid));
    }

    public function isInTheRemovalQueue(): bool
    {
        return $this->publication_status === TestimonialPublicationStatusEnum::RemovalRequested;
    }

    public function isPublished(): bool
    {
        return $this->publication_status === TestimonialPublicationStatusEnum::Published;
    }

    /** @return array<string, string> */
    #[Override]
    protected function casts(): array
    {
        return [
            'moderation_status' => TestimonialModerationStatusEnum::class,
            'publication_status' => TestimonialPublicationStatusEnum::class,
            'resubmitted_from' => TestimonialModerationStatusEnum::class,
            'version' => 'integer',
            'submitted_at' => 'datetime',
            'consented_at' => 'datetime',
            'consent_revoked_at' => 'datetime',
            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
            'published_at' => 'datetime',
            'withdrawn_at' => 'datetime',
            'author_deleted_at' => 'datetime',
        ];
    }
}
