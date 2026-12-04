<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Models;

use App\Models\Concerns\HasUuids;
use Carbon\CarbonImmutable;
use Database\Factories\SupportIssueLinkFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Override;

/**
 * Class SupportIssueLink
 *
 * One GitHub issue or pull request a support request waits on, linked by an administrator so they
 * know whom to write back to when it ships. Monica keeps the reference only and never asks GitHub
 * anything about it.
 *
 * Unlinking does not delete the row: it records when and by whom, so the request's history can
 * still say the issue was linked and then unlinked. A link counts while `unlinked_at` is empty, and
 * linking the same issue again writes a new row. The names of both administrators are written down
 * with it, so the history still reads after they have gone.
 *
 * The person who asked sees the active links on their request, never who linked them.
 *
 * @property int $id
 * @property string $uuid
 * @property int $support_request_id
 * @property string $owner
 * @property string $repository
 * @property int $number
 * @property int|null $user_id
 * @property string $user_name
 * @property CarbonImmutable|null $unlinked_at
 * @property int|null $unlinked_by_user_id
 * @property string|null $unlinked_by_name
 * @property CarbonImmutable $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read string $reference
 * @property-read string $url
 * @property-read SupportRequest $supportRequest
 * @property-read User|null $user
 * @property-read User|null $unlinkedBy
 */
#[RouteKey('uuid')]
#[Fillable([
    'support_request_id',
    'owner',
    'repository',
    'number',
    'user_id',
    'user_name',
    'unlinked_at',
    'unlinked_by_user_id',
    'unlinked_by_name',
])]
class SupportIssueLink extends Model
{
    /** @use HasFactory<SupportIssueLinkFactory> */
    use HasFactory;

    use HasUuids;

    /**
     * Get the request that waits on the issue.
     *
     * @return BelongsTo<SupportRequest, $this>
     */
    public function supportRequest(): BelongsTo
    {
        return $this->belongsTo(SupportRequest::class);
    }

    /**
     * Get the administrator who linked it, while that user exists.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the administrator who unlinked it, while that user exists.
     *
     * @return BelongsTo<User, $this>
     */
    public function unlinkedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'unlinked_by_user_id');
    }

    /**
     * Get the issue as GitHub writes it, `owner/repository#number`.
     *
     * @return Attribute<string, never>
     */
    protected function reference(): Attribute
    {
        return Attribute::make(
            get: fn (): string => "{$this->owner}/{$this->repository}#{$this->number}",
        );
    }

    /**
     * Get the address of the issue on GitHub. GitHub sends an issue number that is a pull request
     * on to the pull request.
     *
     * @return Attribute<string, never>
     */
    protected function url(): Attribute
    {
        return Attribute::make(
            get: fn (): string => "https://github.com/{$this->owner}/{$this->repository}/issues/{$this->number}",
        );
    }

    /** @return array<string, string> */
    #[Override]
    protected function casts(): array
    {
        return [
            'number' => 'integer',
            'unlinked_at' => 'datetime',
        ];
    }
}
