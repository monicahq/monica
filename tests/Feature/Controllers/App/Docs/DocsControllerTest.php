<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Docs;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DocsControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_shows_the_portal_to_a_visitor_who_is_not_signed_in(): void
    {
        $response = $this->get(route('docs.index'));

        $response->assertOk();
        $response->assertSee(route('docs.api.index'), escape: false);
        $response->assertSee(route('auth.register.new'), escape: false);
        $response->assertSee(route('auth.login.new'), escape: false);
    }

    #[Test]
    public function it_opens_the_guide_in_the_language_of_the_reader_when_it_exists_and_in_english_otherwise(): void
    {
        $french = $this->withSession(['locale' => 'fr_FR'])->get(route('docs.index'));

        $french->assertSee('href="'.route('docs.portal.index', ['locale' => 'fr_FR']).'"', escape: false);
        $french->assertDontSee('href="'.route('docs.portal.index', ['locale' => 'en']).'"', escape: false);
        $this->get('/docs/fr_FR/heberger-votre-propre-instance')->assertOk();
        $french->assertSee('href="'.route('docs.portal.show', ['locale' => 'fr_FR', 'section' => 'heberger-votre-propre-instance']).'"', escape: false);

        $italian = $this->withSession(['locale' => 'it_IT'])->get(route('docs.index'));

        $italian->assertSee('href="'.route('docs.portal.index', ['locale' => 'en']).'"', escape: false);
        $italian->assertSee('href="'.route('docs.portal.show', ['locale' => 'en', 'section' => 'run-your-own-instance']).'"', escape: false);
    }

    #[Test]
    public function it_does_not_offer_to_sign_in_to_somebody_signed_in(): void
    {
        $user = User::factory()->create(['first_name' => 'Dwight']);

        $response = $this->actingAs($user)->get(route('docs.index'));

        $response->assertOk();
        $response->assertDontSee(route('auth.login.new'), escape: false);
    }
}
