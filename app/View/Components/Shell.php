<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\View\Components;

use App\Enums\DateFormatEnum;
use App\Helpers\AvailableLocales;
use Illuminate\View\Component;
use Illuminate\View\View;
use Override;

class Shell extends Component
{
    /** The format the signed in person chose for dates, which a date input is drawn in. */
    public string $dateFormat;

    public string $dateExample;

    public function __construct(
        public ?string $title = null,
        public bool $wide = false,
        public bool $fullWidth = false,
    ) {
        $this->wide = $wide || $fullWidth;

        $user = auth()->user();

        $this->dateFormat = $user?->date_format->value
            ?? (string) AvailableLocales::details(app()->getLocale())['date_format'];
        $this->dateExample = DateFormatEnum::write(now(), $this->dateFormat);
    }

    #[Override]
    public function render(): View
    {
        return view('layouts.shell');
    }
}
