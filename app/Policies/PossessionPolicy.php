<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Policies;

use App\Models\Possession;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PossessionPolicy
{
    public function addPhoto(User $user, Possession $possession): Response
    {
        $count = $possession->relationLoaded('photos')
            ? $possession->photos->count()
            : $possession->photos()->count();

        if ($count >= Possession::MAX_PHOTOS) {
            return Response::deny(trans_choice(
                'This possession holds :count photo, the most it can have. Remove one to add another.|This possession holds :count photos, the most it can have. Remove one to add another.',
                Possession::MAX_PHOTOS,
            ));
        }

        return Response::allow();
    }
}
