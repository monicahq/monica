<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels;

use App\Helpers\AccountUsage;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/**
 * What the offer of full access shows: how many people and vaults the account
 * holds against what the free plan allows, and how close each is.
 *
 * It is built only for a user who is offered full access, which is an account
 * on the free plan, so both limits are always a number here.
 */
class FullAccessOfferViewModel
{
    public function __construct(
        private readonly User $user,
    ) {}

    /**
     * The offer for the screen being drawn, or null when the person is not
     * offered full access, or is on billing and the screens reached from it,
     * which already make the offer.
     */
    public static function forScreen(?User $user): ?self
    {
        if (Route::is('settings.billing*', 'settings.checkout*', 'settings.subscription*', 'settings.invoices.*')) {
            return null;
        }

        if ($user?->isOfferedFullAccess() !== true) {
            return null;
        }

        return new self(user: $user);
    }

    /** @return list<array{label: string, used: int, limit: int, percent: int, tone: string, description: string}> */
    public function meters(): array
    {
        $account = $this->user->account;
        $usage = AccountUsage::for($account);

        return [
            $this->meter(__('People'), $usage->contactCount(), (int) $account->contactLimit()),
            $this->meter(__('Vaults'), $usage->vaultCount(), (int) $account->vaultLimit()),
        ];
    }

    /** @return array{label: string, used: int, limit: int, percent: int, tone: string, description: string} */
    private function meter(string $label, int $used, int $limit): array
    {
        $percent = $limit === 0 ? 100 : min(100, (int) round($used / $limit * 100));

        $tone = match (true) {
            $limit === 0, $used >= $limit => 'danger',
            $used * 5 >= $limit * 4 => 'warning',
            default => 'neutral',
        };

        $description = match ($tone) {
            'danger' => __(':used of :limit, the limit is reached', ['used' => $used, 'limit' => $limit]),
            'warning' => __(':used of :limit, close to the limit', ['used' => $used, 'limit' => $limit]),
            default => __(':used of :limit', ['used' => $used, 'limit' => $limit]),
        };

        return ['label' => $label, 'used' => $used, 'limit' => $limit, 'percent' => $percent, 'tone' => $tone, 'description' => $description];
    }
}
