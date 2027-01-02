<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\View\Components;

use App\Models\Vault;
use App\ViewModels\GettingStarted\GettingStartedGuideViewModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;
use Illuminate\View\View;
use Override;

/**
 * The guide is drawn by the layouts of the signed in screens, and no screen passes it anything. It
 * is a class so the vault its links lead to can be read from the address being shown.
 */
class GettingStarted extends Component
{
    public ?GettingStartedGuideViewModel $viewModel = null;

    public function __construct(
        public bool $raised = false,
    ) {
        $user = Auth::user();
        $vault = request()->route('vault');

        $this->viewModel = $user === null ? null : new GettingStartedGuideViewModel(
            user: $user,
            vault: $vault instanceof Vault ? $vault : null,
        );
    }

    #[Override]
    public function shouldRender(): bool
    {
        return $this->viewModel !== null;
    }

    #[Override]
    public function render(): View
    {
        return view('components.getting-started.index');
    }
}
