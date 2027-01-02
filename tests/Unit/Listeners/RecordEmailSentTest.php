<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Listeners;

use App\Enums\EmailType;
use App\Enums\MeasurementEnum;
use App\Helpers\Measurement;
use App\Listeners\RecordEmailSent;
use App\Models\Account;
use App\Models\EmailSent;
use App\Models\User;
use App\Notifications\LoginFailed;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\SentMessage;
use Illuminate\Notifications\Events\NotificationSent;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Symfony\Component\Mailer\Envelope;
use Symfony\Component\Mailer\SentMessage as SymfonySentMessage;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;
use Tests\Fixtures\Notifications\UnrecordedEmail;
use Tests\TestCase;

final class RecordEmailSentTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_writes_an_email_that_went_out_into_the_journal(): void
    {
        $account = Account::factory()->create();
        $michael = User::factory()->create([
            'account_id' => $account->id,
            'email' => 'michael.scott@dundermifflin.com',
        ]);

        $michael->notify(new LoginFailed);

        $this->assertDatabaseHas('emails_sent', [
            'account_id' => $account->id,
            'user_id' => $michael->id,
            'email_type' => EmailType::LoginFailed->value,
            'email_address' => 'michael.scott@dundermifflin.com',
            'uuid' => null,
        ]);

        $this->assertNotNull(EmailSent::query()->latest()->firstOrFail()->sent_at);
        $this->assertSame([['measurement' => MeasurementEnum::EmailSent, 'attributes' => ['type' => EmailType::LoginFailed->value]]], Measurement::counted());
    }

    #[Test]
    public function it_reads_back_the_message_id_resend_gave_it(): void
    {
        $michael = User::factory()->create();

        new RecordEmailSent()->handle(
            new NotificationSent($michael, new LoginFailed, 'mail', $this->sentMessage('resend-uuid-12345')),
        );

        $this->assertDatabaseHas('emails_sent', [
            'user_id' => $michael->id,
            'uuid' => 'resend-uuid-12345',
        ]);
    }

    #[Test]
    public function it_writes_nothing_for_a_notification_that_does_not_belong_in_the_journal(): void
    {
        $michael = User::factory()->unverified()->create();

        $michael->notify(new UnrecordedEmail);

        $this->assertDatabaseCount('emails_sent', 0);
        $this->assertSame([['measurement' => MeasurementEnum::EmailSent, 'attributes' => ['type' => 'other']]], Measurement::counted());
    }

    #[Test]
    public function it_writes_nothing_for_a_channel_that_is_not_email(): void
    {
        $michael = User::factory()->create();

        new RecordEmailSent()->handle(
            new NotificationSent($michael, new LoginFailed, 'database', $this->sentMessage()),
        );

        $this->assertDatabaseCount('emails_sent', 0);
        $this->assertSame([], Measurement::counted());
    }

    #[Test]
    public function it_writes_nothing_when_no_message_came_back(): void
    {
        $michael = User::factory()->create();

        new RecordEmailSent()->handle(
            new NotificationSent($michael, new LoginFailed, 'mail', null),
        );

        $this->assertDatabaseCount('emails_sent', 0);
    }

    #[Test]
    public function it_sends_a_queued_email_once_when_the_journal_cannot_be_written(): void
    {
        Exceptions::fake();
        config(['queue.default' => 'database']);

        $michael = User::factory()->create();
        EmailSent::creating(fn () => throw new RuntimeException('The journal could not be written.'));

        $michael->notify(new LoginFailed);
        Artisan::call('queue:work', ['--tries' => 3, '--stop-when-empty' => true, '--queue' => 'high,default,low']);

        $this->assertCount(1, Mail::mailer()->getSymfonyTransport()->messages());
        $this->assertDatabaseCount('failed_jobs', 0);
        Exceptions::assertReported(fn (RuntimeException $e): bool => $e->getMessage() === 'The journal could not be written.');

        EmailSent::flushEventListeners();
        $michael->notify(new LoginFailed);
        Artisan::call('queue:work', ['--tries' => 3, '--stop-when-empty' => true, '--queue' => 'high,default,low']);

        $this->assertCount(2, Mail::mailer()->getSymfonyTransport()->messages());
        $this->assertDatabaseCount('emails_sent', 1);
    }

    private function sentMessage(?string $resendId = null): SentMessage
    {
        $email = new Email()
            ->from('noreply@monica.test')
            ->to('michael.scott@dundermifflin.com')
            ->subject('Failed sign-in attempt')
            ->html('<p>Somebody tried to sign in.</p>');

        if ($resendId !== null) {
            $email->getHeaders()->addHeader('X-Resend-Email-ID', $resendId);
        }

        return new SentMessage(new SymfonySentMessage(
            $email,
            new Envelope(new Address('noreply@monica.test'), [new Address('michael.scott@dundermifflin.com')]),
        ));
    }
}
