<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Models;

use App\Enums\GettingStartedStepEnum;
use Carbon\CarbonImmutable;
use Database\Factories\GettingStartedCompletionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Override;

/**
 * A step of the getting started guide the user completed, and when. There is at most one per user
 * and step, and it outlives the record that completed it: deleting a first contact does not undo
 * having added one.
 *
 * @property int $id
 * @property int $user_id
 * @property GettingStartedStepEnum $step
 * @property CarbonImmutable $completed_at
 * @property-read User $user
 */
#[Fillable([
    'user_id',
    'step',
    'completed_at',
])]
class GettingStartedCompletion extends Model
{
    /** @use HasFactory<GettingStartedCompletionFactory> */
    use HasFactory;

    public $timestamps = false;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'step' => GettingStartedStepEnum::class,
            'completed_at' => 'datetime',
        ];
    }

    /**
     * Get the user who completed the step.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
