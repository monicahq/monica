<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Models;

use App\Models\Concerns\HasUuids;
use Carbon\CarbonImmutable;
use Database\Factories\SupportReplyDraftFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class SupportReplyDraft
 *
 * The reply administrators are preparing for one support request, before anybody sends it. A
 * request holds one draft at most, shared by every administrator: saving it again replaces the
 * text and records who saved it last.
 *
 * A draft lives apart from the thread on purpose. Nothing the person who asked can read looks at
 * this table, so a draft cannot reach them by any route until it is sent, at which point it
 * becomes an ordinary reply and the draft is deleted.
 *
 * The author's name is written down with it, so the draft stays signed after the administrator
 * who saved it has given up the role or left the instance.
 *
 * @property int $id
 * @property string $uuid
 * @property int $support_request_id
 * @property int|null $author_user_id
 * @property string $author_name
 * @property string $body
 * @property CarbonImmutable $created_at
 * @property CarbonImmutable $updated_at
 * @property-read SupportRequest $supportRequest
 * @property-read User|null $author
 */
#[Fillable([
    'support_request_id',
    'author_user_id',
    'author_name',
    'body',
])]
class SupportReplyDraft extends Model
{
    /** @use HasFactory<SupportReplyDraftFactory> */
    use HasFactory;

    use HasUuids;

    /**
     * Get the request the reply is prepared for.
     *
     * @return BelongsTo<SupportRequest, $this>
     */
    public function supportRequest(): BelongsTo
    {
        return $this->belongsTo(SupportRequest::class);
    }

    /**
     * Get the administrator who saved it last, while that user exists.
     *
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_user_id');
    }
}
