<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\View\Components;

use App\ViewModels\Admin\AdminNavigationViewModel;
use Illuminate\View\Component;
use Illuminate\View\View;
use Override;

class AdminLayout extends Component
{
    public function __construct(
        public ?string $title = null,
    ) {}

    #[Override]
    public function render(): View
    {
        return view('layouts.admin', [
            'navigation' => new AdminNavigationViewModel,
        ]);
    }
}
