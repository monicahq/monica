<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Auth;

use App\Helpers\AvailableLocales;

abstract class GuestViewModel
{
    /** @return array<int, array{code: string, label: string, region: string, flag: string}> */
    public function locales(): array
    {
        return collect(AvailableLocales::all())
            ->map(fn (array $locale, string $code): array => [
                'code' => $code,
                'label' => $locale['label'],
                'region' => $locale['region'],
                'flag' => $locale['flag'],
            ])
            ->sortByCollator('label')
            ->all();
    }

    public function currentLocale(): string
    {
        return app()->getLocale();
    }
}
