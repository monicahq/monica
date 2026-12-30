<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Models;

use App\Models\ContactDuplicateCandidate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactDuplicateCandidateTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_knows_whether_it_was_ruled_out(): void
    {
        $user = User::factory()->create();

        $this->assertFalse(ContactDuplicateCandidate::factory()->create()->isDismissed());
        $this->assertTrue(ContactDuplicateCandidate::factory()->dismissedBy($user)->create()->isDismissed());
    }

    #[Test]
    public function it_offers_only_the_pairs_nobody_ruled_out(): void
    {
        $user = User::factory()->create();
        ContactDuplicateCandidate::factory()->create();
        ContactDuplicateCandidate::factory()->dismissedBy($user)->create();

        $this->assertEquals(1, ContactDuplicateCandidate::query()->standing()->count());
        $this->assertEquals(2, ContactDuplicateCandidate::query()->count());
    }

    #[Test]
    public function it_offers_only_the_pairs_whose_two_contacts_are_still_there(): void
    {
        ContactDuplicateCandidate::factory()->create();
        $gone = ContactDuplicateCandidate::factory()->create();
        $gone->otherContact->delete();

        $this->assertEquals(1, ContactDuplicateCandidate::query()->whereBothContactsExist()->count());
        $this->assertEquals(2, ContactDuplicateCandidate::query()->count());
    }

    #[Test]
    public function it_knows_whether_both_its_contacts_are_still_there(): void
    {
        $candidate = ContactDuplicateCandidate::factory()->create();

        $this->assertTrue($candidate->hasBothContacts());

        $candidate->otherContact->delete();

        $this->assertFalse($candidate->fresh()->hasBothContacts());
    }

    #[Test]
    public function it_reads_its_reasons_as_a_list(): void
    {
        $candidate = ContactDuplicateCandidate::factory()->sharingAValue()->create();

        $this->assertEquals('field', $candidate->reasons[0]['kind']);
        $this->assertEquals('email', $candidate->reasons[0]['field_key']);
        $this->assertEquals(95, $candidate->score);
    }
}
