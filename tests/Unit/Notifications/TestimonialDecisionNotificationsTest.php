<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Notifications;

use App\Enums\EmailType;
use App\Models\User;
use App\Notifications\TestimonialApproved;
use App\Notifications\TestimonialRejected;
use App\Notifications\TestimonialRemovalRequested;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TestimonialDecisionNotificationsTest extends TestCase
{
    #[Test]
    public function it_tells_an_author_the_testimonial_was_approved(): void
    {
        $notification = new TestimonialApproved('TES-1A2B3C4D', 'https://monica.test/settings/testimonials');

        $message = $notification->toMail(new User);

        $this->assertSame('Your testimonial was approved', $message->subject);
        $this->assertSame('https://monica.test/settings/testimonials', $message->actionUrl);
        $this->assertSame(EmailType::TestimonialApproved, $notification->emailType());
    }

    #[Test]
    public function it_gives_an_author_the_reason_it_was_rejected(): void
    {
        $notification = new TestimonialRejected('TES-1A2B3C4D', 'Please say more about reminders.', 'https://monica.test/settings/testimonials');

        $message = $notification->toMail(new User);

        $this->assertStringContainsString('Please say more about reminders.', (string) $message->render());
        $this->assertSame(EmailType::TestimonialRejected, $notification->emailType());
    }

    #[Test]
    public function it_tells_an_administrator_a_testimonial_must_leave_the_website(): void
    {
        $withdrawn = new TestimonialRemovalRequested('TES-1', 'Pam B.', false, 'https://monica.test/admin/testimonials/removals');
        $deleted = new TestimonialRemovalRequested('TES-1', 'Pam B.', true, 'https://monica.test/admin/testimonials/removals');

        $this->assertStringContainsString('withdrew it', (string) $withdrawn->toMail(new User)->render());
        $this->assertStringContainsString('deleted their account', (string) $deleted->toMail(new User)->render());
        $this->assertSame('https://monica.test/admin/testimonials/removals', $withdrawn->toMail(new User)->actionUrl);
        $this->assertSame(EmailType::TestimonialRemovalRequested, $withdrawn->emailType());
    }
}
