<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class TestimonialAvailability
{
    public static function isEnabled(): bool
    {
        return (bool) config('monica.testimonials_enabled');
    }

    public static function isOffered(): bool
    {
        if (! self::isEnabled()) {
            return false;
        }

        return app(InstanceAdministrators::class)->exist();
    }

    /**
     * The people who read testimonials on this instance, by name.
     *
     * @return Collection<int, User>
     */
    public static function administrators(): Collection
    {
        return self::administratorQuery()
            ->orderBy('first_name')
            ->orderBy('id')
            ->get();
    }

    /** @return Builder<User> */
    private static function administratorQuery(): Builder
    {
        return User::query()
            ->where('is_active', true)
            ->whereHas('administrator');
    }
}
