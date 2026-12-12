<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\View\Components\NavDrawer;

use App\ViewModels\FullAccessOfferViewModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;
use Illuminate\View\View;
use Override;

/**
 * The plan card at the foot of a column of links. No screen passes it anything,
 * so it is a class: deciding whether the reader is offered full access on this
 * screen asks the database, which an anonymous component may not do.
 */
class FullAccessOffer extends Component
{
    public ?FullAccessOfferViewModel $viewModel;

    public function __construct()
    {
        $this->viewModel = FullAccessOfferViewModel::forScreen(Auth::user());
    }

    #[Override]
    public function shouldRender(): bool
    {
        return $this->viewModel !== null;
    }

    #[Override]
    public function render(): View
    {
        return view('components.nav-drawer.full-access-offer');
    }
}
