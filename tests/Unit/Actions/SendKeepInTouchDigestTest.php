<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\SendKeepInTouchDigest;
use App\Enums\EmailType;
use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\EmailSent;
use App\Models\NotificationPreference;
use App\Models\User;
use App\Models\Vault;
use App\Notifications\KeepInTouchDigest;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SendKeepInTouchDigestTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_sends_the_people_who_need_attention_grouped_by_vault(): void
    {
        Notification::fake();
        CarbonImmutable::setTestNow('2026-12-07 18:00:00');

        $user = $this->userReceiving('weekly');
        $sales = Vault::factory()->create(['account_id' => $user->account_id, 'name' => 'Sales']);
        $accounting = Vault::factory()->create(['account_id' => $user->account_id, 'name' => 'Accounting']);
        $this->withRhythm($sales, 'Jim', '2026-09-01');
        $this->withRhythm($sales, 'Phyllis', '2026-12-01');
        $this->withRhythm($accounting, 'Oscar', null, startedOn: '2026-01-01');
        $this->withRhythm($accounting, 'Angela', '2026-08-01', snoozedUntil: '2026-12-20');
        $this->withRhythm($accounting, 'Kevin', '2026-08-01', isArchived: true);

        $named = new SendKeepInTouchDigest(account: $user->account, since: CarbonImmutable::parse('2026-12-07 17:00:00'))->execute();

        $this->assertSame(2, $named);
        Notification::assertSentTo($user, KeepInTouchDigest::class, function (KeepInTouchDigest $digest): bool {
            return $digest->count === 2
                && array_column($digest->vaults, 'name') === ['Accounting', 'Sales']
                && array_column($digest->vaults[0]['people'], 'name') === ['Oscar']
                && array_column($digest->vaults[1]['people'], 'name') === ['Jim'];
        });
    }

    #[Test]
    public function it_writes_each_person_in_the_language_of_the_user(): void
    {
        Notification::fake();
        CarbonImmutable::setTestNow('2026-12-07 18:00:00');

        $user = $this->userReceiving('daily');
        $user->update(['locale' => 'fr_FR']);
        $this->withRhythm(Vault::factory()->create(['account_id' => $user->account_id]), 'Jim', '2026-09-01');

        new SendKeepInTouchDigest(account: $user->account, since: CarbonImmutable::parse('2026-12-07 17:00:00'))->execute();

        $this->assertSame('en', app()->getLocale());
        Notification::assertSentTo($user, KeepInTouchDigest::class, function (KeepInTouchDigest $digest): bool {
            return str_starts_with($digest->vaults[0]['people'][0]['lastInTouch'], 'Dernier contact');
        });
    }

    #[Test]
    public function it_sends_nothing_when_nobody_needs_attention(): void
    {
        Notification::fake();
        CarbonImmutable::setTestNow('2026-12-07 18:00:00');

        $user = $this->userReceiving('daily');
        $this->withRhythm(Vault::factory()->create(['account_id' => $user->account_id]), 'Pam', '2026-12-01');

        $this->assertSame(0, new SendKeepInTouchDigest(account: $user->account, since: CarbonImmutable::parse('2026-12-07 17:00:00'))->execute());
        Notification::assertNothingSent();
    }

    #[Test]
    public function it_sends_nothing_to_an_account_that_turned_the_email_off(): void
    {
        Notification::fake();

        $user = $this->userReceiving('off');
        $this->withRhythm(Vault::factory()->create(['account_id' => $user->account_id]), 'Jim', '2026-01-01');

        $this->assertSame(0, new SendKeepInTouchDigest(account: $user->account, since: CarbonImmutable::now())->execute());
        Notification::assertNothingSent();
    }

    #[Test]
    public function it_sends_no_second_email_since_the_chosen_time(): void
    {
        Notification::fake();
        CarbonImmutable::setTestNow('2026-12-07 18:30:00');

        $user = $this->userReceiving('daily');
        $this->withRhythm(Vault::factory()->create(['account_id' => $user->account_id]), 'Jim', '2026-01-01');
        EmailSent::factory()->create([
            'account_id' => $user->account_id,
            'user_id' => $user->id,
            'email_type' => EmailType::KeepInTouchDigest->value,
            'sent_at' => '2026-12-07 18:00:00',
        ]);

        $this->assertSame(0, new SendKeepInTouchDigest(account: $user->account, since: CarbonImmutable::parse('2026-12-07 17:00:00'))->execute());
        Notification::assertNothingSent();
    }

    private function userReceiving(string $digest): User
    {
        $user = User::factory()->create();

        NotificationPreference::query()->where('account_id', $user->account_id)->delete();
        NotificationPreference::factory()->create(['account_id' => $user->account_id, 'keep_in_touch_digest' => $digest]);

        return $user;
    }

    private function withRhythm(Vault $vault, string $firstName, ?string $lastInTouch, string $startedOn = '2026-12-01', ?string $snoozedUntil = null, bool $isArchived = false): void
    {
        $contact = Contact::factory()->create([
            'account_id' => $vault->account_id,
            'vault_id' => $vault->id,
            'first_name' => $firstName,
            'last_name' => null,
            'last_interaction_at' => $lastInTouch,
            'is_archived' => $isArchived,
        ]);

        ContactRhythm::factory()->create(['contact_id' => $contact->id, 'started_on' => $startedOn, 'snoozed_until' => $snoozedUntil]);
    }
}
