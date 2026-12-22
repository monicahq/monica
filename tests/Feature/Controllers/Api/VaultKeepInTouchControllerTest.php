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
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class VaultKeepInTouchControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_lists_the_people_who_need_attention_the_longest_waiting_first(): void
    {
        [$user, $vault] = $this->vaultWithRhythms();
        Sanctum::actingAs($user);

        $this->json('GET', route('api.v1.keepInTouch', $vault))
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.contact.name', 'Kevin Malone')
            ->assertJsonPath('data.1.contact.name', 'Oscar Martinez')
            ->assertJsonPath('meta.view', 'needs_attention')
            ->assertJsonPath('meta.total', 2);
    }

    #[Test]
    public function it_lists_every_rhythm_in_the_all_view(): void
    {
        [$user, $vault] = $this->vaultWithRhythms();
        Sanctum::actingAs($user);

        $this->json('GET', route('api.v1.keepInTouch', ['vault' => $vault, 'view' => 'all', 'per_page' => 2]))
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('meta.total', 3);
    }

    #[Test]
    public function it_refuses_a_view_it_does_not_offer(): void
    {
        [$user, $vault] = $this->vaultWithRhythms();
        Sanctum::actingAs($user);

        $this->json('GET', route('api.v1.keepInTouch', ['vault' => $vault, 'view' => 'overdue']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('view');
    }

    #[Test]
    public function it_does_not_list_the_vault_of_another_account(): void
    {
        [, $vault] = $this->vaultWithRhythms();
        Sanctum::actingAs(User::factory()->create());

        $this->json('GET', route('api.v1.keepInTouch', $vault))->assertNotFound();
    }

    /** @return array{User, Vault} */
    private function vaultWithRhythms(): array
    {
        CarbonImmutable::setTestNow('2026-12-07 10:00:00');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        foreach ([['Oscar', 'Martinez', '2026-10-20'], ['Kevin', 'Malone', '2026-09-01'], ['Angela', 'Martin', '2026-12-01']] as [$first, $last, $lastInTouch]) {
            $contact = Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => $first, 'last_name' => $last, 'last_interaction_at' => $lastInTouch]);
            ContactRhythm::factory()->create(['contact_id' => $contact->id]);
        }

        return [$user, $vault];
    }
}
