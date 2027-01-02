<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App;

use App\Actions\DestroyVault;
use App\Enums\NotificationChannelEnum;
use App\Models\Account;
use App\Models\Contact;
use App\Models\Notification;
use App\Models\Reminder;
use App\Models\ReminderOccurrence;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class NotificationControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_draws_the_list_the_bar_fetches_when_it_is_opened(): void
    {
        $user = $this->signedIn();
        $this->notification($user, 'Birthday, Michael Scott');

        $response = $this->get(route('notifications.index'));

        $response->assertStatus(200);
        $response->assertSee('id="notification-list"', escape: false);
        $response->assertSee('Birthday, Michael Scott');
    }

    #[Test]
    public function opening_one_marks_it_read_and_lands_on_the_record(): void
    {
        $user = $this->signedIn();
        $notification = $this->notification($user, 'Birthday, Michael Scott');

        $response = $this->put(route('notifications.read.update', $notification->uuid));

        $response->assertRedirect();
        $this->assertNotNull($notification->refresh()->read_at);
    }

    #[Test]
    public function opening_a_reminder_one_lands_on_the_reminder(): void
    {
        $this->withoutVite();
        $user = $this->signedIn();
        $notification = $this->notification($user, 'Birthday, Michael Scott');
        $reminder = $this->reminderFor($user, $notification);

        $response = $this->put(route('notifications.read.update', $notification->uuid));

        $response->assertRedirect(route('reminders.show', [$reminder->vault, $reminder]));
        $this->get($response->headers->get('Location'))->assertStatus(200);
    }

    #[Test]
    public function opening_one_whose_reminder_is_deleted_goes_back(): void
    {
        $user = $this->signedIn();
        $notification = $this->notification($user, 'Birthday, Michael Scott');
        $this->reminderFor($user, $notification)->delete();

        $response = $this->from(route('notifications.index'))->put(route('notifications.read.update', $notification->uuid));

        $response->assertRedirect(route('notifications.index'));
        $this->assertNotNull($notification->refresh()->read_at);
    }

    #[Test]
    public function opening_one_whose_vault_is_deleted_goes_back(): void
    {
        $user = $this->signedIn();
        $notification = $this->notification($user, 'Birthday, Michael Scott');
        $reminder = $this->reminderFor($user, $notification);

        new DestroyVault(user: $user, vault: $reminder->vault)->execute();

        $response = $this->from(route('notifications.index'))->put(route('notifications.read.update', $notification->uuid));

        $response->assertRedirect(route('notifications.index'));
        $this->assertNotNull($notification->refresh()->read_at);
    }

    #[Test]
    public function marking_one_read_twice_keeps_the_instant_it_was_first_read(): void
    {
        $user = $this->signedIn();
        $notification = $this->notification($user, 'Birthday, Michael Scott');

        $this->put(route('notifications.read.update', $notification->uuid));
        $first = $notification->refresh()->read_at;

        $this->travel(5)->minutes();
        $this->put(route('notifications.read.update', $notification->uuid));

        $this->assertTrue($first->equalTo($notification->refresh()->read_at));
    }

    #[Test]
    public function clearing_everything_marks_every_unread_one(): void
    {
        $user = $this->signedIn();
        $this->notification($user, 'Birthday, Michael Scott');
        $this->notification($user, 'Anniversary, Jim Halpert');

        $response = $this->put(route('notifications.readAll.update'));

        $response->assertRedirect();
        $response->assertSessionHas('status');
        $this->assertSame(0, Notification::query()->where('user_id', $user->id)->whereNull('read_at')->count());
    }

    #[Test]
    public function clearing_everything_leaves_another_account_alone(): void
    {
        $this->signedIn();
        $theirs = Account::factory()->create();
        $them = User::factory()->create(['account_id' => $theirs->id]);
        $notification = $this->notification($them, 'Their business');

        $this->put(route('notifications.readAll.update'));

        $this->assertNull($notification->refresh()->read_at);
    }

    private function signedIn(): User
    {
        $account = Account::factory()->create();
        $user = User::factory()->create(['account_id' => $account->id]);

        $this->actingAs($user);

        return $user;
    }

    private function reminderFor(User $user, Notification $notification): Reminder
    {
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $reminder = Reminder::factory()->manual($contact, now()->addDays(20)->toDateString())->create();
        $occurrence = ReminderOccurrence::factory()->for($reminder)->create();

        $notification->update(['notifiable_id' => $occurrence->id]);

        return $reminder;
    }

    private function notification(User $user, string $title, mixed $when = null): Notification
    {
        return Notification::factory()->create([
            'account_id' => $user->account_id,
            'user_id' => $user->id,
            'channel' => NotificationChannelEnum::InApp,
            'title' => $title,
            'sent_at' => $when ?? now(),
            'created_at' => $when ?? now(),
        ]);
    }
}
