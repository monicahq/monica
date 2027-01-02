<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Enums\NotificationChannelEnum;
use App\Models\Account;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\Notification;
use App\Models\Reminder;
use App\Models\ReminderOccurrence;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class NotificationControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<int|string, mixed> */
    private array $jsonStructure = [
        'type',
        'id',
        'attributes' => [
            'notification_type',
            'channel',
            'title',
            'body',
            'scheduled_for',
            'sent_at',
            'read_at',
            'failure_reason',
            'created_at',
        ],
        'links' => ['self'],
    ];

    #[Test]
    public function it_lists_what_the_application_has_said(): void
    {
        $user = $this->signedIn();
        $this->notification($user, 'Birthday, Michael Scott');

        $response = $this->json('GET', route('api.v1.notifications'));

        $response->assertOk();
        $response->assertJsonStructure(['data' => [$this->jsonStructure], 'meta' => ['page', 'per_page', 'total']]);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.attributes.title', 'Birthday, Michael Scott');
    }

    #[Test]
    public function it_can_be_narrowed_to_what_has_not_been_read(): void
    {
        $user = $this->signedIn();
        $this->notification($user, 'Unread one');
        $this->notification($user, 'Read one')->update(['read_at' => now()]);

        $response = $this->json('GET', route('api.v1.notifications', ['read' => 'false']));

        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.attributes.title', 'Unread one');
    }

    #[Test]
    public function it_returns_one_by_its_address(): void
    {
        $user = $this->signedIn();
        $notification = $this->notification($user, 'Birthday, Michael Scott');

        $response = $this->json('GET', route('api.v1.notifications.show', $notification->uuid));

        $response->assertOk();
        $response->assertJsonPath('data.attributes.channel', 'in_app');
    }

    #[Test]
    public function it_marks_one_read(): void
    {
        $user = $this->signedIn();
        $notification = $this->notification($user, 'Birthday, Michael Scott');

        $response = $this->json('PUT', route('api.v1.notifications.read.update', $notification->uuid));

        $response->assertOk();
        $this->assertInstanceOf(CarbonImmutable::class, $notification->refresh()->read_at);
    }

    #[Test]
    public function it_marks_every_one_read(): void
    {
        $user = $this->signedIn();
        $this->notification($user, 'Birthday, Michael Scott');
        $this->notification($user, 'Anniversary, Jim Halpert');

        $response = $this->json('PUT', route('api.v1.notifications.readAll.update'));

        $response->assertOk();
        $response->assertJsonPath('data.marked', 2);
    }

    #[Test]
    public function it_never_lists_another_accounts_notifications(): void
    {
        $this->signedIn();
        $theirs = Account::factory()->create();
        $them = User::factory()->create(['account_id' => $theirs->id]);
        $this->notification($them, 'Their business');

        $this->json('GET', route('api.v1.notifications'))->assertJsonCount(0, 'data');
    }

    #[Test]
    public function it_leaves_out_what_repeats_a_sensitive_field(): void
    {
        $user = $this->signedIn();
        $shown = $this->notification($user, 'Birthday, Michael Scott');
        $shownSummary = Notification::factory()->digest()->create(['account_id' => $user->account_id, 'user_id' => $user->id]);
        $shown->update(['digest_id' => $shownSummary->id]);
        [$about, $summary] = $this->aboutASensitiveField($user);

        $response = $this->json('GET', route('api.v1.notifications'));

        $response->assertOk();
        $this->assertEqualsCanonicalizing([$shown->uuid, $shownSummary->uuid], $response->json('data.*.id'));

        foreach ([$about, $summary] as $hidden) {
            $this->json('GET', route('api.v1.notifications.show', $hidden->uuid))->assertNotFound();
            $this->json('PUT', route('api.v1.notifications.read.update', $hidden->uuid))->assertNotFound();
            $this->assertNull($hidden->refresh()->read_at);
        }
    }

    #[Test]
    public function it_marks_every_one_read_except_what_repeats_a_sensitive_field(): void
    {
        $user = User::factory()->create();
        $shown = $this->notification($user, 'Birthday, Michael Scott');
        [$about, $summary] = $this->aboutASensitiveField($user);

        $this->withToken($user->createToken('Dwight’s phone')->plainTextToken);
        $this->json('PUT', route('api.v1.notifications.readAll.update'))->assertOk()->assertJsonPath('data.marked', 1);
        $this->assertInstanceOf(CarbonImmutable::class, $shown->refresh()->read_at);
        $this->assertNull($about->refresh()->read_at);
        $this->assertNull($summary->refresh()->read_at);

        $this->app['auth']->forgetGuards();
        $this->withToken($user->createToken('Dwight’s script', ['sensitive-fields'])->plainTextToken);
        $this->json('PUT', route('api.v1.notifications.readAll.update'))->assertOk()->assertJsonPath('data.marked', 2);
    }

    #[Test]
    public function it_lists_what_repeats_a_sensitive_field_for_a_key_with_the_scope(): void
    {
        $user = User::factory()->create();
        [$about] = $this->aboutASensitiveField($user);

        $this->withToken($user->createToken('Dwight’s script', ['sensitive-fields'])->plainTextToken);

        $this->json('GET', route('api.v1.notifications'))->assertOk()->assertJsonCount(2, 'data');
        $this->json('GET', route('api.v1.notifications.show', $about->uuid))->assertOk()->assertJsonPath('data.attributes.title', 'Sober since — Meredith Palmer');
    }

    private function signedIn(): User
    {
        $account = Account::factory()->create();
        $user = User::factory()->create(['account_id' => $account->id]);

        Sanctum::actingAs($user);

        return $user;
    }

    private function notification(User $user, string $title): Notification
    {
        return Notification::factory()->create([
            'account_id' => $user->account_id,
            'user_id' => $user->id,
            'channel' => NotificationChannelEnum::InApp,
            'title' => $title,
            'sent_at' => now(),
        ]);
    }

    /** @return array{0: Notification, 1: Notification} */
    private function aboutASensitiveField(User $user): array
    {
        $field = Field::factory()->recurringDate()->sensitive()->create(['account_id' => $user->account_id]);
        $value = FieldValue::factory()->recurringDate('2010-04-17')->create(['field_id' => $field->id]);
        $occurrence = ReminderOccurrence::factory()->create(['reminder_id' => Reminder::factory()->create(['field_value_id' => $value->id])->id]);
        $summary = Notification::factory()->digest()->create(['account_id' => $user->account_id, 'user_id' => $user->id, 'body' => 'Sober since — Meredith Palmer']);
        $about = $this->notification($user, 'Sober since — Meredith Palmer');
        $about->update(['notifiable_id' => $occurrence->id, 'digest_id' => $summary->id]);

        return [$about, $summary];
    }
}
