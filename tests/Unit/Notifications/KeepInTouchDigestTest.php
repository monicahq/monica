<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Notifications;

use App\Enums\EmailType;
use App\Enums\KeepInTouchDigestEnum;
use App\Models\User;
use App\Notifications\KeepInTouchDigest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class KeepInTouchDigestTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_names_the_week_and_opens_the_only_vault(): void
    {
        $user = User::factory()->create();

        $message = new KeepInTouchDigest(frequency: KeepInTouchDigestEnum::Weekly, count: 2, vaults: [$this->vault('Sales')])->toMail($user);
        $rendered = (string) $message->render();

        $this->assertSame('Your week: 2 people you might want to reconnect with', $message->subject);
        $this->assertSame('https://monica.test/sales', $message->actionUrl);
        $this->assertStringContainsString('Jim Halpert', $rendered);
        $this->assertStringContainsString('Last in touch 1 September · 3 months ago', $rendered);
        $this->assertSame('You get this email every Monday, only when someone needs attention.', $message->outroLines[0]);
        $this->assertStringContainsString(route('settings.keepInTouch.index'), $message->outroLines[1]);
    }

    #[Test]
    public function it_links_every_vault_when_there_are_several(): void
    {
        $user = User::factory()->create();

        $message = new KeepInTouchDigest(frequency: KeepInTouchDigestEnum::Daily, count: 2, vaults: [$this->vault('Sales'), $this->vault('Accounting')])->toMail($user);
        $rendered = (string) $message->render();

        $this->assertSame('2 people you might want to reconnect with today', $message->subject);
        $this->assertNull($message->actionUrl);
        $this->assertStringContainsString('Open Keep in touch in Accounting', $rendered);
        $this->assertStringContainsString('https://monica.test/accounting', $rendered);
    }

    #[Test]
    public function it_is_journalled_as_the_keep_in_touch_email(): void
    {
        $this->assertSame(EmailType::KeepInTouchDigest, new KeepInTouchDigest(frequency: KeepInTouchDigestEnum::Daily, count: 0, vaults: [])->emailType());
    }

    /** @return array{name: string, url: string, people: list<array{name: string, url: string, lastInTouch: string}>} */
    private function vault(string $name): array
    {
        return [
            'name' => $name,
            'url' => 'https://monica.test/'.mb_strtolower($name),
            'people' => [['name' => 'Jim Halpert', 'url' => 'https://monica.test/jim', 'lastInTouch' => 'Last in touch 1 September · 3 months ago']],
        ];
    }
}
