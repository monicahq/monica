<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Notifications;

use App\Enums\EmailType;
use App\Models\User;
use App\Notifications\MarketplaceListingRejected;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class MarketplaceListingRejectedTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_carries_the_reason_the_author_has_to_act_on(): void
    {
        $michael = User::factory()->create();

        $message = $this->notification()->toMail($michael);

        $this->assertStringContainsString('Dundie Awards', (string) $message->render());
    }

    #[Test]
    public function it_goes_out_as_an_email(): void
    {
        $michael = User::factory()->create();

        $this->assertEquals(['mail'], $this->notification()->via($michael));
    }

    #[Test]
    public function it_belongs_in_the_journal_as_a_rejected_listing(): void
    {
        $this->assertSame(EmailType::MarketplaceListingRejected, $this->notification()->emailType());
    }

    private function notification(): MarketplaceListingRejected
    {
        return new MarketplaceListingRejected(
            listingName: 'Dundie Awards',
            versionNumber: 3,
            reason: 'The description does not say what the template is for.',
        );
    }
}
