<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Notifications;

use App\Enums\EmailType;
use App\Models\User;
use App\Notifications\TestimonialSubmitted;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TestimonialSubmittedTest extends TestCase
{
    #[Test]
    public function it_tells_an_administrator_a_testimonial_waits_for_review(): void
    {
        $notification = new TestimonialSubmitted(
            reference: 'TES-1A2B3C4D',
            displayName: 'Pam B.',
            body: 'I keep a note on everyone.',
            isResubmission: false,
            url: 'https://monica.test/admin/testimonials/abc',
        );

        $message = $notification->toMail(new User);
        $rendered = (string) $message->render();

        $this->assertSame('New testimonial TES-1A2B3C4D to review', $message->subject);
        $this->assertSame('https://monica.test/admin/testimonials/abc', $message->actionUrl);
        $this->assertStringContainsString('Pam B.', $rendered);
        $this->assertStringContainsString('I keep a note on everyone.', $rendered);
        $this->assertSame(EmailType::TestimonialSubmitted, $notification->emailType());
    }

    #[Test]
    public function it_says_when_a_testimonial_was_edited_and_sent_again(): void
    {
        $notification = new TestimonialSubmitted('TES-1', 'Pam B.', 'Words', true, 'https://monica.test/x');

        $this->assertStringContainsString('edited and sent again', $notification->toMail(new User)->greeting);
    }
}
