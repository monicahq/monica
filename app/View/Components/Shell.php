<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\View\Components;

use App\Enums\DateFormatEnum;
use App\Helpers\AvailableLocales;
use App\Models\Vault;
use App\ViewModels\FullAccessOfferViewModel;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Component;
use Illuminate\View\View;
use Override;

class Shell extends Component
{
    /** The vault the screen is in, whose search the top bar offers; null outside a vault and on the search page itself. */
    public ?Vault $searchVault = null;

    /** Billing and the screens reached from it already make the offer, so the banner stays off there. */
    public ?FullAccessOfferViewModel $fullAccessOffer = null;

    /** The format the signed in person chose for dates, which a date input is drawn in. */
    public string $dateFormat;

    public string $dateExample;

    public function __construct(
        public ?string $title = null,
        public bool $wide = false,
        public bool $fullWidth = false,
    ) {
        $this->wide = $wide || $fullWidth;

        $vault = Route::current()?->parameter('vault');

        if ($vault instanceof Vault && ! Route::is('search.index')) {
            $this->searchVault = $vault;
        }

        $user = auth()->user();

        $this->dateFormat = $user?->date_format->value
            ?? (string) AvailableLocales::details(app()->getLocale())['date_format'];
        $this->dateExample = DateFormatEnum::write(now(), $this->dateFormat);

        if (Route::is('settings.billing*', 'settings.checkout*', 'settings.subscription*', 'settings.invoices.*')) {
            return;
        }

        if ($user?->isOfferedFullAccess()) {
            $this->fullAccessOffer = new FullAccessOfferViewModel(user: $user);
        }
    }

    #[Override]
    public function render(): View
    {
        return view('layouts.shell');
    }
}
