<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\TestimonialModerationStatusEnum;
use App\Enums\TestimonialPublicationStatusEnum;
use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Builder;

/**
 * The testimonials the administrators work through, one view at a time, oldest first, and the count
 * of every view. The admin screen, the API and the MCP server all read the queue through it, so they
 * always agree on which testimonial belongs to which view.
 */
class TestimonialQueue
{
    public const string PENDING = 'pending';

    public const string APPROVED = 'approved';

    public const string PUBLISHED = 'published';

    public const string REJECTED = 'rejected';

    public const string REMOVALS = 'removals';

    public const array VIEWS = [self::PENDING, self::APPROVED, self::PUBLISHED, self::REJECTED, self::REMOVALS];

    public readonly string $view;

    public function __construct(string $view = '')
    {
        $this->view = in_array($view, self::VIEWS, true) ? $view : self::PENDING;
    }

    /** @return Builder<Testimonial> */
    public function query(): Builder
    {
        return self::viewQuery($this->view)->oldest('submitted_at')->oldest('id');
    }

    /**
     * What waits for an administrator: the pending ones plus the outstanding removal requests.
     */
    public static function waitingCount(): int
    {
        return self::viewQuery(self::PENDING)->count() + self::viewQuery(self::REMOVALS)->count();
    }

    public function count(string $view): int
    {
        return self::viewQuery($view)->count();
    }

    /** @return array<string, int> */
    public function counts(): array
    {
        $counts = [];

        foreach (self::VIEWS as $view) {
            $counts[$view] = $this->count($view);
        }

        return $counts;
    }

    public function contains(Testimonial $testimonial): bool
    {
        return self::viewQuery($this->view)->whereKey($testimonial->id)->exists();
    }

    /** @return Builder<Testimonial> */
    public static function viewQuery(string $view): Builder
    {
        $query = Testimonial::query();

        return match ($view) {
            self::APPROVED => $query
                ->where('moderation_status', TestimonialModerationStatusEnum::Approved)
                ->where('publication_status', TestimonialPublicationStatusEnum::Unpublished),
            self::PUBLISHED => $query->where('publication_status', TestimonialPublicationStatusEnum::Published),
            self::REJECTED => $query
                ->where('moderation_status', TestimonialModerationStatusEnum::Rejected)
                ->where('publication_status', TestimonialPublicationStatusEnum::Unpublished),
            self::REMOVALS => $query->where('publication_status', TestimonialPublicationStatusEnum::RemovalRequested),
            default => $query
                ->where('moderation_status', TestimonialModerationStatusEnum::Pending)
                ->where('publication_status', TestimonialPublicationStatusEnum::Unpublished),
        };
    }
}
