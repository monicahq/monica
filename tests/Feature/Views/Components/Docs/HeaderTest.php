<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Components\Docs;

use App\Models\User;
use Dom\HTMLDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class HeaderTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    #[DataProvider('documentationPages')]
    public function it_starts_every_documentation_page_with_a_link_that_skips_to_the_content(string $url): void
    {
        $html = $this->get($url)->assertOk()->getContent();
        $document = HTMLDocument::createFromString($html, LIBXML_NOERROR);
        $first = $document->body->querySelector('a[href], button, input, select, textarea, summary, [tabindex]');
        $content = $document->getElementById('main-content');

        $this->assertSame('#main-content', $first->getAttribute('href'));
        $this->assertSame('Skip to the content', mb_trim($first->textContent));
        $this->assertSame('MAIN', $content->tagName);
        $this->assertSame('-1', $content->getAttribute('tabindex'));
    }

    /**
     * @return array<string, array{string}>
     */
    public static function documentationPages(): array
    {
        return [
            'the way in' => ['/docs'],
            'the product guide' => ['/docs/en'],
            'the API reference' => ['/docs/api/introduction'],
            'the API changelog' => ['/docs/api/changelog'],
            'the MCP guide' => ['/docs/mcp'],
            'the CardDAV guide' => ['/docs/carddav'],
        ];
    }

    #[Test]
    public function it_draws_the_navigation_of_the_marketing_site(): void
    {
        config(['monica.marketing_url' => 'https://dundermifflin.test']);

        $view = $this->blade('<x-docs.header />');

        $view->assertSee('aria-label="Main"', false);
        $view->assertSee('href="https://dundermifflin.test/en/pricing/"', false);
        $view->assertSee('href="https://dundermifflin.test/en/blog/"', false);
        $view->assertSee('href="https://dundermifflin.test/en/sales/"', false);
        $view->assertSee('aria-label="25k+ stars, Monica on GitHub"', false);
    }

    #[Test]
    public function it_opens_two_menus_and_marks_the_documentation_as_the_current_section(): void
    {
        $view = $this->blade('<x-docs.header />');

        $this->assertSame(2, substr_count((string) $view, 'x-data="headerMenu"'));
        $view->assertSeeInOrder(['aria-current="true"', 'Docs'], false);
        $view->assertSee('href="'.route('docs.index').'"', false);
        $view->assertSee('href="'.route('docs.portal.index', ['locale' => 'en']).'"', false);
        $view->assertSee('href="'.route('docs.api.index').'"', false);
    }

    #[Test]
    public function it_offers_a_visitor_to_log_in_and_to_sign_up(): void
    {
        config(['monica.registration_enabled' => true]);

        $view = $this->blade('<x-docs.header />');

        $view->assertSee('href="'.route('auth.login.new').'"', false);
        $view->assertSee('href="'.route('auth.register.new').'"', false);
    }

    #[Test]
    public function it_leaves_out_signing_up_while_registration_is_closed(): void
    {
        config(['monica.registration_enabled' => false]);

        $view = $this->blade('<x-docs.header />');

        $view->assertSee('href="'.route('auth.login.new').'"', false);
        $view->assertDontSee('href="'.route('auth.register.new').'"', false);
    }

    #[Test]
    public function it_takes_a_signed_in_reader_back_to_the_dashboard(): void
    {
        $this->actingAs(User::factory()->create());

        $view = $this->blade('<x-docs.header />');

        $view->assertSee('Dashboard');
        $view->assertDontSee('href="'.route('auth.login.new').'"', false);
        $view->assertDontSee('href="'.route('auth.register.new').'"', false);
    }
}
