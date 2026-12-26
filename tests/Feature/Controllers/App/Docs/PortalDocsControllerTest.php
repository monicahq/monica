<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Docs;

use App\Http\Middleware\InsertServerGenerationTime;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PortalDocsControllerTest extends TestCase
{
    #[Test]
    public function it_shows_the_start_of_the_guide_to_a_visitor_who_is_not_signed_in(): void
    {
        $response = $this->get('/docs/en');

        $response->assertOk();
        $response->assertSee('aria-label="Documentation"', false);
    }

    #[Test]
    public function it_writes_the_chrome_of_a_page_in_the_language_of_the_reader(): void
    {
        $response = $this->withSession(['locale' => 'fr_FR'])->get('/docs/fr_FR/pour-commencer/enregistrer-votre-premiere-personne');

        $response->assertOk();

        foreach (['Search documentation', 'Previous', 'Next', 'On this page', 'Last updated:', 'Copy for LLM', 'View as Markdown', 'Edit page', 'Report issue'] as $english) {
            $translated = __($english);

            $this->assertNotSame($english, $translated, "'{$english}' is not translated in French.");
            $response->assertSee(e($translated), false);
        }

        $response->assertDontSee('>Previous<', false);
        $response->assertDontSee('>On this page<', false);
    }

    #[Test]
    public function it_shows_the_index_page_of_a_section_at_the_address_of_the_section(): void
    {
        $response = $this->get('/docs/en/start-here');

        $response->assertOk();
        $response->assertSee('<h1', false);
    }

    #[Test]
    public function it_shows_a_page_of_a_section(): void
    {
        $response = $this->get('/docs/en/start-here/record-your-first-person');

        $response->assertOk();
        $response->assertSee('href="#step-1-add-rachel"', false);
    }

    #[Test]
    public function it_prints_how_long_the_server_took_in_place_of_the_marker(): void
    {
        $response = $this->get('/docs/en/start-here/record-your-first-person');

        $response->assertDontSee(InsertServerGenerationTime::MARKER, false);
        $response->assertHeader('Server-Timing');
        $this->assertMatchesRegularExpression('/\d+ ms/', (string) $response->getContent());
    }

    #[Test]
    public function it_answers_not_found_for_a_page_or_a_language_that_does_not_exist(): void
    {
        $this->get('/docs/en/start-here/the-warehouse')->assertNotFound();
        $this->get('/docs/en/the-warehouse')->assertNotFound();
        $this->get('/docs/de')->assertNotFound();
    }
}
