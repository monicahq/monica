<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Models;

use App\Models\Concerns\GoesToTheTrashWithItsOwner;
use App\Models\Concerns\HasUuids;
use App\Models\Concerns\ResolvesModelInAccount;
use Carbon\CarbonImmutable;
use Database\Factories\GroupFileFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class GroupFile
 *
 * A file kept with a group: a team photo, a schedule, a registration form. The row is the
 * attachment, and it holds one reference on the file, so the file is only swept up once every
 * group, field and life event pointing at it has let go and its grace period has passed.
 *
 * Removing a file from a group soft deletes this row, which goes to the vault's trash and keeps
 * its reference on the file, so restoring it finds the file intact. Deleting it for good lets go of
 * the reference, and the file is then swept up after its own grace period.
 *
 * @property int $id
 * @property string $uuid
 * @property int $account_id
 * @property int $group_id
 * @property int $file_id
 * @property int|null $added_by_user_id
 * @property CarbonImmutable $created_at
 * @property CarbonImmutable|null $updated_at
 * @property CarbonImmutable|null $deleted_at
 * @property string|null $deleted_with_type
 * @property int|null $deleted_with_id
 * @property-read Account $account
 * @property-read Group $group
 * @property-read File $file
 * @property-read User|null $addedBy
 */
#[RouteKey('uuid')]
#[Fillable([
    'account_id',
    'group_id',
    'file_id',
    'added_by_user_id',
])]
class GroupFile extends Model
{
    use GoesToTheTrashWithItsOwner;

    /** @use HasFactory<GroupFileFactory> */
    use HasFactory;

    use HasUuids;
    use ResolvesModelInAccount;
    use SoftDeletes;

    /**
     * Get the account the attachment belongs to.
     *
     * @return BelongsTo<Account, $this>
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    /**
     * Get the group the file is kept with.
     *
     * @return BelongsTo<Group, $this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * Get the file.
     *
     * @return BelongsTo<File, $this>
     */
    public function file(): BelongsTo
    {
        return $this->belongsTo(File::class);
    }

    /**
     * Get the user who added it.
     *
     * @return BelongsTo<User, $this>
     */
    public function addedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'added_by_user_id');
    }
}
