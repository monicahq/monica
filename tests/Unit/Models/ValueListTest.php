<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Models;

use App\Enums\ValueListEnum;
use App\Models\ValueList;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ValueListTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_falls_back_to_its_translation_key_while_it_has_no_name(): void
    {
        $list = ValueList::factory()->supplied(ValueListEnum::PhoneLabels)->create();

        $this->assertNull($list->getRawOriginal('name'));
    }

    #[Test]
    public function it_reads_a_supplied_name_in_the_language_of_whoever_is_looking(): void
    {
        $list = ValueList::factory()->supplied(ValueListEnum::PhoneLabels)->create();

        $this->app->setLocale('fr_FR');

        $this->assertEquals('Étiquettes de téléphone', $list->name);
    }
}
