<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Settings\Account\KeepInTouch;

use App\Enums\KeepInTouchDigestEnum;
use App\Models\NotificationPreference;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class KeepInTouchControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_shows_the_choices_of_the_email_and_its_preview(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('settings.keepInTouch.index'))
            ->assertOk()
            ->assertSee('What Last in touch means')
            ->assertSee('name="keep_in_touch_digest"', false)
            ->assertSee('value="weekly"', false)
            ->assertSee('Preview of your email');
    }

    #[Test]
    public function it_saves_the_choice(): void
    {
        Queue::fake();

        $user = User::factory()->create();

        $this->actingAs($user)->put(route('settings.keepInTouch.update'), ['keep_in_touch_digest' => 'weekly'])
            ->assertRedirect(route('settings.keepInTouch.index'))
            ->assertSessionHas('status', 'Your Keep in touch email is set.');

        $this->assertSame(KeepInTouchDigestEnum::Weekly, NotificationPreference::query()->where('account_id', $user->account_id)->sole()->keep_in_touch_digest);
    }

    #[Test]
    public function it_refuses_a_choice_it_does_not_offer(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('settings.keepInTouch.update'), ['keep_in_touch_digest' => 'hourly'])
            ->assertSessionHasErrors('keep_in_touch_digest');
    }
}
