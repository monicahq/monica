<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Notifications;

use App\Enums\AccessKindEnum;
use App\Enums\EmailType;
use App\Models\Administrator;
use App\Models\User;
use App\Notifications\AccessUnlocked;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class AccessUnlockedTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_sends_the_reader_to_their_billing_screen(): void
    {
        $michael = User::factory()->create();

        $message = new AccessUnlocked(kind: AccessKindEnum::Lifetime)->toMail($michael);

        $this->assertEquals(route('settings.billing.index'), $message->actionUrl);
    }

    #[Test]
    #[DataProvider('paidKinds')]
    public function it_thanks_the_reader_for_paying(AccessKindEnum $kind, string $whatWasBought): void
    {
        $michael = User::factory()->create();

        $message = new AccessUnlocked(kind: $kind)->toMail($michael);
        $rendered = (string) $message->render();

        $this->assertEquals('Thank you for supporting '.config('app.name').'!', $message->subject);
        $this->assertEquals('Hello,', $message->greeting);
        $this->assertStringContainsString('Thank you for choosing to pay for', $rendered);
        $this->assertStringContainsString('was born from a simple idea', $rendered);
        $this->assertStringContainsString($whatWasBought, $rendered);
        $this->assertStringContainsString('Thank you for being part of the journey,', $rendered);
        $this->assertStringContainsString('The '.config('app.name').' team', $rendered);
        $this->assertStringContainsString('The receipt for this payment comes from Stripe', $rendered);
    }

    /** @return array<string, array{AccessKindEnum, string}> */
    public static function paidKinds(): array
    {
        return [
            'a subscription' => [AccessKindEnum::Subscription, 'Your subscription has started'],
            'lifetime access' => [AccessKindEnum::Lifetime, 'full access is yours for good'],
        ];
    }

    #[Test]
    public function it_links_to_support_when_the_instance_offers_it(): void
    {
        $michael = User::factory()->create();
        $dwight = User::factory()->create();
        Administrator::factory()->create(['user_id' => $dwight->id]);

        $rendered = (string) new AccessUnlocked(kind: AccessKindEnum::Subscription)->toMail($michael)->render();

        $this->assertStringContainsString('Write to our support team', $rendered);
        $this->assertStringContainsString(route('support.requests.new'), $rendered);
    }

    #[Test]
    public function it_leaves_support_out_when_the_instance_switched_it_off(): void
    {
        config(['monica.support_enabled' => false]);
        $michael = User::factory()->create();
        $dwight = User::factory()->create();
        Administrator::factory()->create(['user_id' => $dwight->id]);

        $rendered = (string) new AccessUnlocked(kind: AccessKindEnum::Subscription)->toMail($michael)->render();

        $this->assertStringNotContainsString('Write to our support team', $rendered);
        $this->assertStringNotContainsString(route('support.requests.new'), $rendered);
    }

    #[Test]
    public function it_thanks_nobody_when_access_was_only_restored(): void
    {
        $michael = User::factory()->create();
        $dwight = User::factory()->create();
        Administrator::factory()->create(['user_id' => $dwight->id]);

        $message = new AccessUnlocked(kind: AccessKindEnum::Lifetime, restored: true)->toMail($michael);
        $rendered = (string) $message->render();

        $this->assertEquals('Your '.config('app.name').' account now has full access', $message->subject);
        $this->assertEquals('Full access is yours', $message->greeting);
        $this->assertStringNotContainsString('Thank you for choosing to pay for', $rendered);
        $this->assertStringNotContainsString('Write to our support team', $rendered);
        $this->assertStringNotContainsString('Thank you for being part of the journey,', $rendered);
    }

    #[Test]
    public function it_is_written_in_the_language_of_the_reader(): void
    {
        $michael = User::factory()->create(['locale' => 'fr_FR']);

        $michael->notify(new AccessUnlocked(kind: AccessKindEnum::Subscription));

        $sent = Mail::mailer()->getSymfonyTransport()->messages()[0]->getOriginalMessage();

        $this->assertStringContainsString('Merci de soutenir', $sent->getSubject());
        $this->assertStringContainsString('Merci d’avoir choisi de payer pour', $sent->getTextBody());
    }

    #[Test]
    public function it_goes_out_as_an_email_on_the_high_queue(): void
    {
        $michael = User::factory()->create();
        $notification = new AccessUnlocked(kind: AccessKindEnum::Lifetime);

        $this->assertEquals(['mail'], $notification->via($michael));
        $this->assertEquals('high', $notification->queue);
    }

    #[Test]
    public function it_belongs_in_the_journal_as_access_that_was_unlocked(): void
    {
        $this->assertSame(EmailType::AccessUnlocked, new AccessUnlocked(kind: AccessKindEnum::Lifetime)->emailType());
    }
}
