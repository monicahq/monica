<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Components;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class StepsTest extends TestCase
{
    #[Test]
    public function it_marks_the_current_step_and_says_which_ones_are_done(): void
    {
        $view = $this->blade('<x-steps :steps="[\'Select animals\', \'Preview\', \'Result\']" :current="2" />');

        $view->assertSeeInOrder(['Select animals', '(done)', 'aria-current="step"', 'Preview', 'Result'], false);
        $view->assertSee('aria-label="Steps"', false);
    }

    #[Test]
    public function it_draws_a_progress_line_with_a_detail_under_each_step(): void
    {
        $view = $this->blade('<x-steps variant="track" :steps="[\'Received\', \'Answered\', \'Shipped\']" :details="[\'3 December\', \'\', \'We will write here\']" :current="2" label="Where this request is" />');

        $view->assertSeeInOrder(['Received', '(done)', '3 December', 'aria-current="step"', 'Answered', 'Shipped', 'We will write here'], false);
        $view->assertSee('aria-label="Where this request is"', false);
    }
}
