<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Vaults;

use App\Enums\KeepInTouchViewEnum;
use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\User;
use App\Models\Vault;
use App\ViewModels\Vaults\KeepInTouchRow;
use App\ViewModels\Vaults\VaultKeepInTouchViewModel;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class VaultKeepInTouchViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_counts_every_view_and_lists_the_one_asked_for(): void
    {
        [$user, $vault] = $this->vaultWithRhythms();

        $viewModel = new VaultKeepInTouchViewModel(user: $user, vault: $vault, view: KeepInTouchViewEnum::NeedsAttention);

        $this->assertSame([2, 2, 4], array_column($viewModel->tabs(), 'count'));
        $this->assertSame([true, false, false], array_column($viewModel->tabs(), 'selected'));
        $this->assertSame(['Kevin Malone', 'Oscar Martinez'], $viewModel->rows()->getCollection()->map(fn (KeepInTouchRow $row): string => $row->name())->all());
        $this->assertSame(['2 need attention', '1 upcoming', '1 snoozed'], $viewModel->summary());
    }

    #[Test]
    public function it_leaves_out_the_people_of_another_vault(): void
    {
        [$user, $vault] = $this->vaultWithRhythms();
        $elsewhere = Contact::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id]);
        ContactRhythm::factory()->create(['contact_id' => $elsewhere->id, 'started_on' => '2026-01-01']);

        $viewModel = new VaultKeepInTouchViewModel(user: $user, vault: $vault, view: KeepInTouchViewEnum::All);

        $this->assertSame(4, $viewModel->rows()->total());
    }

    #[Test]
    public function it_tells_somebody_all_caught_up_apart_from_somebody_with_no_rhythm_at_all(): void
    {
        CarbonImmutable::setTestNow('2026-12-07 10:00:00');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $empty = new VaultKeepInTouchViewModel(user: $user, vault: $vault, view: KeepInTouchViewEnum::NeedsAttention);

        $this->assertTrue($empty->holdsNoRhythm());
        $this->assertSame('Nobody to keep in touch with yet', $empty->emptyTitle());

        $toby = Contact::factory()->create(['vault_id' => $vault->id]);
        ContactRhythm::factory()->create(['contact_id' => $toby->id, 'started_on' => '2026-12-01']);

        $caughtUp = new VaultKeepInTouchViewModel(user: $user, vault: $vault, view: KeepInTouchViewEnum::NeedsAttention);

        $this->assertTrue($caughtUp->rows()->isEmpty());
        $this->assertSame('You’re all caught up', $caughtUp->emptyTitle());
    }

    /** @return array{User, Vault} */
    private function vaultWithRhythms(): array
    {
        CarbonImmutable::setTestNow('2026-12-07 10:00:00');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $people = [
            ['Oscar', 'Martinez', '2026-10-20', null],
            ['Kevin', 'Malone', '2026-09-01', null],
            ['Angela', 'Martin', '2026-12-01', null],
            ['Stanley', 'Hudson', '2026-09-01', '2026-12-20'],
        ];

        foreach ($people as [$first, $last, $lastInTouch, $snoozedUntil]) {
            $contact = Contact::factory()->create([
                'vault_id' => $vault->id,
                'first_name' => $first,
                'last_name' => $last,
                'last_interaction_at' => $lastInTouch,
            ]);

            ContactRhythm::factory()->create([
                'contact_id' => $contact->id,
                'started_on' => '2026-01-01',
                'snoozed_until' => $snoozedUntil,
            ]);
        }

        return [$user, $vault];
    }
}
