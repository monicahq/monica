<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Layouts;

use App\Enums\DateFormatEnum;
use App\Enums\NotificationChannelEnum;
use App\Enums\TimeFormatEnum;
use App\Models\Notification;
use App\Models\User;
use App\Models\Vault;
use Dom\HTMLDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ShellTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_starts_with_a_link_that_skips_to_the_content(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $html = $this->actingAs($user)->get(route('vaults.show', $vault))->assertOk()->getContent();
        $document = HTMLDocument::createFromString($html, LIBXML_NOERROR);
        $first = $document->body->querySelector('a[href], button, input, select, textarea, [tabindex]');
        $content = $document->getElementById('main-content');

        $this->assertSame('#main-content', $first->getAttribute('href'));
        $this->assertSame('Skip to the content', mb_trim($first->textContent));
        $this->assertSame('-1', $content->getAttribute('tabindex'));
        $this->assertNull($content->querySelector('[aria-controls="notification-bar-panel"]'));
        $this->assertNotNull($content->closest('main'));
    }

    #[Test]
    public function it_offers_full_access_to_a_free_account_inside_a_vault(): void
    {
        $user = User::factory()->create(['first_name' => 'Kevin']);
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->actingAs($user)
            ->get(route('vaults.show', $vault))
            ->assertOk()
            ->assertSee('aria-labelledby="full-access-offer-title"', escape: false)
            ->assertSee('action="'.route('fullAccessOffer.update').'"', escape: false);
    }

    #[Test]
    public function it_leaves_the_offer_out_of_billing_and_the_screens_reached_from_it(): void
    {
        $user = User::factory()->create(['first_name' => 'Oscar']);

        $this->actingAs($user)
            ->get(route('settings.billing.index'))
            ->assertOk()
            ->assertDontSee('aria-labelledby="full-access-offer-title"', escape: false);

        $this->actingAs($user)
            ->get(route('settings.invoices.index'))
            ->assertOk()
            ->assertDontSee('aria-labelledby="full-access-offer-title"', escape: false);
    }

    #[Test]
    public function it_hands_the_chosen_date_format_to_the_date_inputs(): void
    {
        Queue::fake();

        $user = User::factory()->create(['locale' => 'en', 'date_format' => DateFormatEnum::MonthFirst]);
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->actingAs($user)->put(route('settings.preferences.update'), [
            'locale' => 'en',
            'time_format' => TimeFormatEnum::TwentyFourHour->value,
            'date_format' => DateFormatEnum::YearFirst->value,
            'uses_readable_addresses' => true,
        ])->assertRedirect(route('settings.preferences.index'));

        $response = $this->get(route('vaults.show', $vault))
            ->assertOk()
            ->assertSee('data-date-example="'.now()->format('Y-m-d').'"', escape: false);

        $this->assertMatchesRegularExpression('/<body\b[^>]*\bdata-date-format="Y-m-d"/', (string) $response->getContent());
    }

    #[Test]
    public function it_shows_unread_notifications_on_the_bell_only(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->actingAs($user)->get(route('vaults.show', $vault))
            ->assertDontSee('aria-describedby="menu-button-description"', escape: false);

        Notification::factory()->count(2)->create([
            'account_id' => $user->account_id,
            'user_id' => $user->id,
            'channel' => NotificationChannelEnum::InApp,
            'sent_at' => now(),
        ]);

        $this->actingAs($user)->get(route('vaults.show', $vault))
            ->assertDontSee('aria-describedby="menu-button-description"', escape: false)
            ->assertSee('aria-label="Notifications, 2 unread"', escape: false)
            ->assertSee('2 notifications you have not read');
    }

    #[Test]
    public function it_draws_the_getting_started_guide_for_somebody_who_has_it_shown(): void
    {
        $this->actingAs(User::factory()->create(['shows_getting_started_guide' => true]))
            ->get(route('settings.preferences.index'))
            ->assertOk()
            ->assertSee('0 of 8 completed');

        $this->actingAs(User::factory()->create(['shows_getting_started_guide' => false]))
            ->get(route('settings.preferences.index'))
            ->assertOk()
            ->assertSee('id="getting-started"', escape: false)
            ->assertDontSee('0 of 8 completed');
    }
}
