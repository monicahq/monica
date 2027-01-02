<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Components;

use App\Enums\NotificationChannelEnum;
use App\Models\Account;
use App\Models\Notification;
use App\Models\User;
use Dom\HTMLDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class NotificationBarTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_is_drawn_on_a_signed_in_screen(): void
    {
        $this->signedIn();

        $response = $this->get(route('settings.index'));

        $response->assertStatus(200);
        $response->assertSee('id="notification-bar-panel"', escape: false);
    }

    #[Test]
    public function it_fetches_its_list_only_when_it_is_opened(): void
    {
        $user = $this->signedIn();
        $this->notification($user, 'Birthday, Michael Scott', now());

        $response = $this->get(route('settings.index'));

        $response->assertSee(route('notifications.index'));
        $response->assertSee('id="notification-list"', escape: false);
        $response->assertDontSee('Birthday, Michael Scott');
    }

    #[Test]
    public function it_stays_open_and_moves_focus_when_asking_to_mark_every_one_as_read(): void
    {
        $user = $this->signedIn();
        $this->notification($user, 'Birthday, Michael Scott', now());

        $document = HTMLDocument::createFromString($this->get(route('settings.index'))->getContent(), LIBXML_NOERROR);
        $panel = $document->getElementById('notification-bar-panel');

        $closesOutside = $panel->closest('[\@click\.outside]');
        $trigger = $document->querySelector('[aria-controls="notification-bar-panel"]');
        $ask = $panel->querySelector('button[type="button"]');
        $confirm = $panel->querySelector('form button[type="submit"]');

        $this->assertTrue($closesOutside?->contains($trigger));
        $this->assertFalse($trigger->hasAttribute('@click.outside'));
        $this->assertSame('confirm', $confirm->getAttribute('x-ref'));
        $this->assertStringContainsString('requestAnimationFrame(() => $refs.confirm.focus())', $ask->getAttribute('@click'));
    }

    private function signedIn(): User
    {
        $account = Account::factory()->create();
        $user = User::factory()->create(['account_id' => $account->id]);

        $this->actingAs($user);

        return $user;
    }

    private function notification(User $user, string $title, mixed $when): Notification
    {
        return Notification::factory()->create([
            'account_id' => $user->account_id,
            'user_id' => $user->id,
            'channel' => NotificationChannelEnum::InApp,
            'title' => $title,
            'sent_at' => $when,
            'created_at' => $when,
        ]);
    }
}
