<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Policies;

use App\Models\File;
use App\Models\Possession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PossessionPolicyTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_allows_adding_a_photo_to_a_possession_holding_fewer_than_ten(): void
    {
        $dwight = User::factory()->create(['first_name' => 'Dwight', 'last_name' => 'Schrute']);
        $car = Possession::factory()->create(['account_id' => $dwight->account_id, 'name' => 'Ford Crown Victoria']);
        $this->attachPhotos(possession: $car, count: 9);

        $this->assertTrue(Gate::forUser($dwight)->allows('addPhoto', $car));
    }

    #[Test]
    public function it_refuses_adding_a_photo_to_a_possession_holding_ten(): void
    {
        $dwight = User::factory()->create(['first_name' => 'Dwight', 'last_name' => 'Schrute']);
        $car = Possession::factory()->create(['account_id' => $dwight->account_id, 'name' => 'Ford Crown Victoria']);
        $this->attachPhotos(possession: $car, count: 10);

        $response = Gate::forUser($dwight)->inspect('addPhoto', $car);

        $this->assertTrue($response->denied());
        $this->assertSame('This possession holds 10 photos, the most it can have. Remove one to add another.', $response->message());
    }

    #[Test]
    public function it_refuses_adding_a_photo_when_nobody_is_signed_in(): void
    {
        $car = Possession::factory()->create(['name' => 'Ford Crown Victoria']);

        $this->assertTrue(Gate::inspect('addPhoto', $car)->denied());
    }

    private function attachPhotos(Possession $possession, int $count): void
    {
        $files = File::factory()->image()->count($count)->create([
            'account_id' => $possession->account_id,
            'vault_id' => $possession->vault_id,
        ]);

        $possession->photos()->attach($files->pluck('id')->all());
    }
}
