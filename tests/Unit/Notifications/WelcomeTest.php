<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Notifications;

use App\Enums\EmailType;
use App\Models\Administrator;
use App\Models\User;
use App\Notifications\Welcome;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class WelcomeTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_welcomes_the_reader_and_suggests_a_first_step(): void
    {
        $michael = User::factory()->create();

        $message = new Welcome()->toMail($michael);
        $rendered = (string) $message->render();

        $this->assertEquals('Welcome to '.config('app.name').'!', $message->subject);
        $this->assertNull($message->actionUrl);
        $this->assertStringContainsString('Thank you for taking the time to try', $rendered);
        $this->assertStringContainsString('add somebody who matters to you', $rendered);
        $this->assertStringContainsString('your own', $rendered);
        $this->assertStringContainsString('See you soon,', $rendered);
        $this->assertStringContainsString('team', $rendered);
    }

    #[Test]
    public function it_links_to_the_user_guide_of_the_instance(): void
    {
        $michael = User::factory()->create();

        $rendered = (string) new Welcome()->toMail($michael)->render();

        $this->assertStringContainsString(route('docs.portal.index', ['locale' => 'en']), $rendered);
    }

    #[Test]
    public function it_links_to_the_user_guide_in_the_language_of_the_reader(): void
    {
        app()->setLocale('fr_FR');
        $michael = User::factory()->create();

        $rendered = (string) new Welcome()->toMail($michael)->render();

        $this->assertStringContainsString(route('docs.portal.index', ['locale' => 'fr_FR']), $rendered);
        $this->assertStringNotContainsString(route('docs.portal.index', ['locale' => 'en']), $rendered);
        $this->assertStringNotContainsString('en anglais', $rendered);
    }

    #[Test]
    public function it_does_not_tell_an_american_reader_that_the_user_guide_is_in_english(): void
    {
        app()->setLocale('en_US');
        $michael = User::factory()->create();

        $rendered = (string) new Welcome()->toMail($michael)->render();

        $this->assertStringContainsString(route('docs.portal.index', ['locale' => 'en']), $rendered);
        $this->assertStringNotContainsString('(in English)', $rendered);
    }

    #[Test]
    public function it_links_a_canadian_french_reader_to_the_french_guide_without_calling_it_english(): void
    {
        app()->setLocale('fr_CA');
        $michael = User::factory()->create();

        $rendered = (string) new Welcome()->toMail($michael)->render();

        $this->assertStringContainsString(route('docs.portal.index', ['locale' => 'fr_FR']), $rendered);
        $this->assertStringNotContainsString('en anglais', $rendered);
    }

    #[Test]
    public function it_says_the_user_guide_is_in_english_when_it_is_not_written_in_the_language_of_the_reader(): void
    {
        app()->setLocale('xx');
        $michael = User::factory()->create();

        $rendered = (string) new Welcome()->toMail($michael)->render();

        $this->assertStringContainsString(route('docs.portal.index', ['locale' => 'en']), $rendered);
        $this->assertStringContainsString('(in English)', $rendered);
    }

    #[Test]
    public function it_links_to_support_when_the_instance_offers_it(): void
    {
        $michael = User::factory()->create();
        $dwight = User::factory()->create();
        Administrator::factory()->create(['user_id' => $dwight->id]);

        $rendered = (string) new Welcome()->toMail($michael)->render();

        $this->assertStringContainsString('Write to our support team', $rendered);
        $this->assertStringContainsString(route('support.requests.new'), $rendered);
    }

    #[Test]
    public function it_leaves_support_out_when_nobody_answers_it(): void
    {
        $michael = User::factory()->create();

        $rendered = (string) new Welcome()->toMail($michael)->render();

        $this->assertStringNotContainsString('Write to our support team', $rendered);
        $this->assertStringNotContainsString(route('support.requests.new'), $rendered);
    }

    #[Test]
    public function it_leaves_support_out_when_the_instance_switched_it_off(): void
    {
        config(['monica.support_enabled' => false]);
        $michael = User::factory()->create();
        $dwight = User::factory()->create();
        Administrator::factory()->create(['user_id' => $dwight->id]);

        $rendered = (string) new Welcome()->toMail($michael)->render();

        $this->assertStringNotContainsString('Write to our support team', $rendered);
    }

    #[Test]
    public function it_is_written_in_the_language_of_the_reader(): void
    {
        $michael = User::factory()->create(['locale' => 'fr_FR']);

        $michael->notify(new Welcome);

        $sent = Mail::mailer()->getSymfonyTransport()->messages()[0]->getOriginalMessage();

        $this->assertStringContainsString('Bienvenue dans', $sent->getSubject());
        $this->assertStringContainsString('Merci de prendre le temps', $sent->getTextBody());
        $this->assertDatabaseHas('emails_sent', [
            'user_id' => $michael->id,
            'email_type' => 'welcome',
        ]);
    }

    #[Test]
    public function it_goes_out_as_an_email_on_the_high_queue_and_is_dropped_when_the_reader_is_gone(): void
    {
        $michael = User::factory()->create();
        $notification = new Welcome;

        $this->assertEquals(['mail'], $notification->via($michael));
        $this->assertEquals('high', $notification->queue);
        $this->assertTrue($notification->deleteWhenMissingModels);
    }

    #[Test]
    public function it_belongs_in_the_journal_as_a_welcome(): void
    {
        $this->assertSame(EmailType::Welcome, new Welcome()->emailType());
    }
}
