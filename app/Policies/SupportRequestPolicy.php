<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Policies;

use App\Enums\SupportRequestStatusEnum;
use App\Models\SupportRequest;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SupportRequestPolicy
{
    public function solve(User $user, SupportRequest $supportRequest): Response
    {
        if ($supportRequest->status === SupportRequestStatusEnum::Solved) {
            return Response::deny(__('This request is already solved.'));
        }

        return Response::allow();
    }
}
