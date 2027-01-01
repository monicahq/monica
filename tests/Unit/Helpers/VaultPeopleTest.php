<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\VaultPeople;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class VaultPeopleTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function only_the_person_of_the_account_has_access_to_its_vault(): void
    {
        $michael = User::factory()->create();
        $jan = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $michael->account_id]);

        $people = new VaultPeople;

        $this->assertSame([$michael->id], $people->in($vault)->pluck('id')->all());
        $this->assertTrue($people->includes($vault, $michael));
        $this->assertFalse($people->includes($vault, $jan));
    }

    #[Test]
    public function it_finds_the_people_named_once_each(): void
    {
        $michael = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $michael->account_id]);

        $people = new VaultPeople;

        $this->assertSame([$michael->id], $people->named($vault, [$michael->id, (string) $michael->id])->pluck('id')->all());
        $this->assertSame([], $people->named($vault, [])->all());
    }

    #[Test]
    public function one_person_without_access_refuses_the_whole_list(): void
    {
        $michael = User::factory()->create();
        $jan = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $michael->account_id]);

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('That person does not exist.');

        new VaultPeople()->named($vault, [$michael->id, $jan->id]);
    }
}
