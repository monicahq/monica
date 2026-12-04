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

class GuestLayout extends Component
{
    public function __construct(
        public ?string $title = null,
        public bool $error = false,
    ) {}

    #[Override]
    public function render(): View
    {
        return view('layouts.guest');
    }
}
