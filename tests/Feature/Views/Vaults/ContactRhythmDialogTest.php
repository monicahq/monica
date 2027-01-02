<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Vaults;

use App\Models\Contact;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactRhythmDialogTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function the_number_of_days_is_chosen_by_a_click_or_an_edit_and_never_by_focus_alone(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Jim', 'last_name' => 'Halpert']);

        $html = (string) $this->actingAs($user)
            ->get(route('contacts.show', ['vault' => $vault, 'contact' => $jim]))
            ->assertOk()
            ->getContent();

        $this->assertSame(1, preg_match('/<input\b[^>]*\bname="days"[^>]*>/', $html, $matches));
        $this->assertStringContainsString("@click=\"frequency = 'days'\"", $matches[0]);
        $this->assertStringContainsString("@input=\"frequency = 'days'\"", $matches[0]);
        $this->assertStringNotContainsString('@focus', $matches[0]);
    }
}
