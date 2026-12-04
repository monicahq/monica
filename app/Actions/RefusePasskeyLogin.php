<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\MeasurementEnum;
use App\Helpers\Measurement;
use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/**
 * Decide whether the person behind a passkey may sign in at all.
 */
class RefusePasskeyLogin
{
    public function __construct(
        private readonly ?Authenticatable $candidate,
    ) {}

    public function execute(): User
    {
        if (! $this->candidate instanceof User) {
            $this->fail();
        }

        if (! $this->candidate->is_active) {
            $this->fail();
        }

        return $this->candidate;
    }

    public static function refuse(): never
    {
        if (! Auth::guard('web')->check()) {
            Measurement::count(MeasurementEnum::SignIn, ['method' => 'passkey', 'outcome' => 'refused']);
        }

        throw ValidationException::withMessages([
            'passkey' => __('These credentials do not match our records.'),
        ]);
    }

    private function fail(): never
    {
        self::refuse();
    }
}
