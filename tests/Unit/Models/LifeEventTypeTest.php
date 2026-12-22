<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Models;

use App\Models\LifeEventType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class LifeEventTypeTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_reads_in_the_language_of_whoever_is_looking_until_it_is_renamed(): void
    {
        $supplied = LifeEventType::factory()->supplied()->create();

        $this->assertEquals(__('Call'), $supplied->name);
    }
}
