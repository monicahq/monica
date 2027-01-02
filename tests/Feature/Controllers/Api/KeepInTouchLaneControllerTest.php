<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class KeepInTouchLaneControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<int|string, mixed> */
    private array $jsonStructure = [
        'data' => [
            '*' => ['type', 'id', 'attributes' => ['status', 'frequency', 'days', 'last_in_touch_on', 'next_on'], 'contact' => ['id', 'name', 'links']],
        ],
        'meta' => ['lane', 'page', 'per_page', 'total', 'counts'],
    ];

    #[Test]
    public function it_lists_one_lane_with_the_count_of_every_lane(): void
    {
        [$user, $vault] = $this->vault();
        Sanctum::actingAs($user);

        $this->json('GET', route('api.v1.keepInTouch.lanes.show', ['vault' => $vault, 'lane' => 'weekly']))
            ->assertOk()
            ->assertJsonStructure($this->jsonStructure)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.contact.name', 'Jim Halpert')
            ->assertJsonPath('data.0.attributes.frequency', 'weekly')
            ->assertJsonPath('meta.lane', 'weekly')
            ->assertJsonPath('meta.counts.undecided', 2)
            ->assertJsonPath('meta.counts.weekly', 1)
            ->assertJsonPath('meta.counts.days', 0);
    }

    #[Test]
    public function it_pages_and_filters_a_lane(): void
    {
        [$user, $vault] = $this->vault();
        Sanctum::actingAs($user);

        $this->json('GET', route('api.v1.keepInTouch.lanes.show', ['vault' => $vault, 'lane' => 'undecided', 'per_page' => 1, 'page' => 2]))
            ->assertOk()
            ->assertJsonPath('data.0.contact.name', 'Kevin Malone')
            ->assertJsonPath('data.0.attributes.status', 'disabled')
            ->assertJsonPath('meta.total', 2);

        $this->json('GET', route('api.v1.keepInTouch.lanes.show', ['vault' => $vault, 'lane' => 'undecided', 'query' => 'creed']))
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('meta.counts.weekly', 0);
    }

    #[Test]
    public function it_answers_not_found_for_a_lane_that_does_not_exist(): void
    {
        [$user, $vault] = $this->vault();
        Sanctum::actingAs($user);

        $this->json('GET', route('api.v1.keepInTouch.lanes.show', ['vault' => $vault, 'lane' => 'hourly']))
            ->assertNotFound();
    }

    #[Test]
    public function it_answers_not_found_for_a_vault_of_another_account_and_leaves_its_people_out(): void
    {
        [$user, $vault] = $this->vault();
        [, $otherVault] = $this->vault(name: 'Vance Refrigeration');
        Sanctum::actingAs($user);

        $this->json('GET', route('api.v1.keepInTouch.lanes.show', ['vault' => $otherVault, 'lane' => 'undecided']))
            ->assertNotFound();

        $this->json('GET', route('api.v1.keepInTouch.lanes.show', ['vault' => $vault, 'lane' => 'undecided']))
            ->assertJsonPath('meta.total', 2);
    }

    /** @return array{0: User, 1: Vault} */
    private function vault(string $name = 'Dunder Mifflin'): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id, 'name' => $name]);
        Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Creed', 'last_name' => 'Bratton']);
        Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Kevin', 'last_name' => 'Malone']);
        $jim = Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Jim', 'last_name' => 'Halpert']);
        ContactRhythm::factory()->create(['contact_id' => $jim->id, 'interval_count' => 1, 'interval_unit' => 'week']);

        return [$user, $vault];
    }
}
