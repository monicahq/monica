<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Jobs;

use App\Jobs\RecordContactVisit;
use App\Models\Contact;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RecordContactVisitTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_takes_the_moment_the_page_was_opened_rather_than_the_moment_the_queue_got_to_it(): void
    {
        $contact = Contact::factory()->create(['first_name' => 'Kevin', 'last_name' => 'Malone', 'last_consulted_at' => null]);
        $openedAt = now()->subMinutes(5)->toImmutable();

        new RecordContactVisit(contact: $contact, visitedAt: $openedAt)->handle();

        $contact->refresh();

        $this->assertEqualsWithDelta($openedAt->timestamp, $contact->last_consulted_at->timestamp, 2);
    }

    #[Test]
    public function it_leaves_the_moment_the_contact_was_edited_alone(): void
    {
        $contact = Contact::factory()->create(['first_name' => 'Kevin', 'last_name' => 'Malone']);
        $editedAt = now()->subWeek();

        Contact::withoutTimestamps(fn () => $contact->forceFill(['updated_at' => $editedAt])->saveQuietly());

        new RecordContactVisit(contact: $contact)->handle();

        $contact->refresh();

        $this->assertInstanceOf(CarbonImmutable::class, $contact->last_consulted_at);
        $this->assertEqualsWithDelta($editedAt->timestamp, $contact->updated_at->timestamp, 2);
    }
}
