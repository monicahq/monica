<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;
use Override;

class MarketplaceLayout extends Component
{
    public function __construct(
        public ?string $title = null,
        public ?string $description = null,
    ) {}

    public function registrationIsEnabled(): bool
    {
        return (bool) config('monica.registration_enabled');
    }

    #[Override]
    public function render(): View
    {
        return view('layouts.marketplace');
    }
}
