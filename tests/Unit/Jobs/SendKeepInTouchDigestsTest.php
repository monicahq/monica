<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Jobs;

use App\Enums\EmailType;
use App\Jobs\SendKeepInTouchDigests;
use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\EmailSent;
use App\Models\NotificationPreference;
use App\Models\User;
use App\Models\Vault;
use App\Notifications\KeepInTouchDigest;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SendKeepInTouchDigestsTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{string, string, bool}> */
    public static function moments(): array
    {
        return [
            'daily, at the hour' => ['daily', '2026-12-08 17:10:00', true],
            'daily, before the hour' => ['daily', '2026-12-08 16:10:00', false],
            'weekly, on a Monday' => ['weekly', '2026-12-07 17:10:00', true],
            'weekly, on a Tuesday' => ['weekly', '2026-12-08 17:10:00', false],
        ];
    }

    #[Test]
    #[DataProvider('moments')]
    public function it_sends_at_the_hour_of_the_account_on_the_days_it_chose(string $digest, string $now, bool $sent): void
    {
        Notification::fake();
        CarbonImmutable::setTestNow($now);

        $user = User::factory()->create();
        NotificationPreference::query()->where('account_id', $user->account_id)->delete();
        NotificationPreference::factory()->create([
            'account_id' => $user->account_id,
            'keep_in_touch_digest' => $digest,
            'timezone' => 'Europe/Paris',
            'digest_time' => null,
        ]);
        $jim = Contact::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id, 'last_interaction_at' => '2026-01-01']);
        ContactRhythm::factory()->create(['contact_id' => $jim->id]);

        new SendKeepInTouchDigests()->handle();

        $sent
            ? Notification::assertSentTo($user, KeepInTouchDigest::class)
            : Notification::assertNothingSent();
    }

    #[Test]
    public function it_sends_one_email_per_monday_when_the_emails_really_go_out(): void
    {
        Config::set('mail.default', 'array');

        $user = User::factory()->create();
        NotificationPreference::query()->where('account_id', $user->account_id)->delete();
        NotificationPreference::factory()->create([
            'account_id' => $user->account_id,
            'keep_in_touch_digest' => 'weekly',
            'timezone' => 'Europe/Paris',
            'digest_time' => null,
        ]);
        $dwight = Contact::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id, 'last_interaction_at' => '2026-01-01']);
        ContactRhythm::factory()->create(['contact_id' => $dwight->id]);

        foreach (['2026-12-14 17:05:00', '2026-12-14 18:05:00', '2026-12-15 17:05:00', '2026-12-21 17:05:00'] as $now) {
            CarbonImmutable::setTestNow($now);
            $this->travelTo($now);

            new SendKeepInTouchDigests()->handle();
        }

        $this->assertSame(2, EmailSent::query()->where('account_id', $user->account_id)->where('email_type', EmailType::KeepInTouchDigest->value)->count());
    }
}
