<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Vaults;

use App\Models\Contact;
use App\Models\User;
use App\Models\Vault;
use App\ViewModels\Vaults\LifeEventFormBlock;
use App\ViewModels\Vaults\VaultLifeEventFormViewModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class VaultLifeEventFormViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_opens_the_form_without_choosing_the_person(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Michael', 'is_me' => true]);

        $form = new VaultLifeEventFormViewModel(user: $user, vault: $vault)->lifeEventForm();

        $this->assertInstanceOf(LifeEventFormBlock::class, $form);
        $this->assertTrue($form->choosesSubject());
        $this->assertTrue($form->projection()['open']);
        $this->assertNull($form->projection()['subject']);
    }

    #[Test]
    public function it_offers_no_form_in_a_vault_without_the_signed_in_person(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->assertNull(new VaultLifeEventFormViewModel(user: $user, vault: $vault)->lifeEventForm());
    }
}
