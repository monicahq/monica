<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Components;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class LoadMoreTest extends TestCase
{
    #[Test]
    public function it_takes_the_focus_only_when_more_rows_were_asked_for(): void
    {
        $this->askFor('rows more');
        $this->blade('<x-load-more rows-id="rows" footer-id="more" next-page-url="/page-3">Row</x-load-more>')->assertSee('x-autofocus', escape: false);
        $this->blade('<x-load-more rows-id="rows" footer-id="more" :shows-end="true">Row</x-load-more>')->assertSee('x-autofocus', escape: false);

        $this->askFor('timeline');
        $this->blade('<x-load-more rows-id="rows" footer-id="more" next-page-url="/page-3">Row</x-load-more>')->assertDontSee('x-autofocus', escape: false);
        $this->blade('<x-load-more rows-id="rows" footer-id="more" :shows-end="true">Row</x-load-more>')->assertDontSee('x-autofocus', escape: false);
    }

    private function askFor(string $targets): void
    {
        request()->headers->set('X-Alpine-Request', 'true');
        request()->headers->set('X-Alpine-Target', $targets);
    }
}
