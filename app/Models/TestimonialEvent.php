<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Models;

use App\Enums\TestimonialEventKindEnum;
use Carbon\CarbonImmutable;
use Database\Factories\TestimonialEventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Override;

/**
 * Class TestimonialEvent
 *
 * One thing that happened to a testimonial: it was submitted, approved, rejected, published or
 * withdrawn. A row is written once and never changed. The name of the administrator is written
 * down with it, so the history still reads after that administrator has gone.
 *
 * @property int $id
 * @property int $testimonial_id
 * @property TestimonialEventKindEnum $kind
 * @property string|null $actor_name
 * @property CarbonImmutable $created_at
 * @property-read Testimonial $testimonial
 */
#[Fillable([
    'testimonial_id',
    'kind',
    'actor_name',
])]
class TestimonialEvent extends Model
{
    /** @use HasFactory<TestimonialEventFactory> */
    use HasFactory;

    public const null UPDATED_AT = null;

    /**
     * Get the testimonial it happened to.
     *
     * @return BelongsTo<Testimonial, $this>
     */
    public function testimonial(): BelongsTo
    {
        return $this->belongsTo(Testimonial::class);
    }

    /** @return array<string, string> */
    #[Override]
    protected function casts(): array
    {
        return [
            'kind' => TestimonialEventKindEnum::class,
        ];
    }
}
