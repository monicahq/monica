<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Migrations;

use App\Models\Contact;
use App\Models\Vault;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class BackfillContactVcardUidsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_copies_the_uid_of_a_kept_card(): void
    {
        $contact = $this->contactWithCard("BEGIN:VCARD\r\nVERSION:4.0\r\nUID:jim-halpert-1\r\nFN:Jim Halpert\r\nEND:VCARD\r\n");

        $this->migration()->up();

        $this->assertDatabaseHas('contacts', ['id' => $contact->id, 'vcard_uid' => 'jim-halpert-1']);
    }

    #[Test]
    public function it_unfolds_a_folded_uid_line(): void
    {
        $contact = $this->contactWithCard("BEGIN:VCARD\r\nVERSION:4.0\r\nUID:urn:uuid:5d1f2b7e-\r\n 0000-4000-8000-000000000001\r\nFN:Pam Beesly\r\nEND:VCARD\r\n");

        $this->migration()->up();

        $this->assertDatabaseHas('contacts', ['id' => $contact->id, 'vcard_uid' => 'urn:uuid:5d1f2b7e-0000-4000-8000-000000000001']);
    }

    #[Test]
    public function it_leaves_a_contact_with_no_card_and_a_uid_too_long_to_recognise_empty(): void
    {
        $withoutCard = $this->contactWithCard(null);
        $tooLong = $this->contactWithCard("BEGIN:VCARD\r\nVERSION:4.0\r\nUID:".str_repeat('a', 65)."\r\nFN:Dwight Schrute\r\nEND:VCARD\r\n");

        $this->migration()->up();

        $this->assertNull($withoutCard->refresh()->vcard_uid);
        $this->assertNull($tooLong->refresh()->vcard_uid);
    }

    private function contactWithCard(?string $card): Contact
    {
        $vault = Vault::factory()->create();

        return Contact::factory()->create([
            'account_id' => $vault->account_id,
            'vault_id' => $vault->id,
            'vcard' => $card,
        ]);
    }

    private function migration(): Migration
    {
        return require database_path('migrations/2026_12_09_000001_backfill_contact_vcard_uids.php');
    }
}
