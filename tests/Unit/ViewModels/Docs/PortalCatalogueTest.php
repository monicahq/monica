<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Docs;

use App\ViewModels\Docs\PortalCatalogue;
use App\ViewModels\Docs\PortalMarkdown;
use App\ViewModels\Docs\PortalPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\Finder\Finder;
use Tests\TestCase;

final class PortalCatalogueTest extends TestCase
{
    #[Test]
    public function it_reads_the_frontmatter_of_a_page(): void
    {
        $contents = "---\nid: office.tour\ntitle: \"Tour: the office\"\ndescription: Michael shows the camera crew around.\nslug: tour\nsection: office\n---\n\n# Tour: the office\n";

        $this->assertSame(
            ['id' => 'office.tour', 'title' => 'Tour: the office', 'description' => 'Michael shows the camera crew around.', 'slug' => 'tour', 'section' => 'office', 'last_updated' => null, 'requires' => null],
            PortalCatalogue::frontmatter($contents),
        );
    }

    #[Test]
    public function it_reads_the_date_a_page_was_last_updated(): void
    {
        $contents = "---\nid: office.tour\ntitle: Tour\ndescription: The tour.\nslug: tour\nsection: office\nlast_updated: 2026-09-29\n---\n\n# Tour\n";

        $this->assertSame('2026-09-29', PortalCatalogue::frontmatter($contents)['last_updated']);
    }

    #[Test]
    public function it_refuses_frontmatter_missing_one_of_its_five_keys(): void
    {
        $this->assertNull(PortalCatalogue::frontmatter("---\nid: office.tour\ntitle: Tour\nslug: tour\n---\n"));
        $this->assertNull(PortalCatalogue::frontmatter("---\nid: office.tour\ntitle: Tour\nslug: tour\nsection: office\n---\n"));
        $this->assertNull(PortalCatalogue::frontmatter("# No frontmatter\n"));
    }

    #[Test]
    public function it_groups_the_pages_under_the_index_page_of_their_section(): void
    {
        $sections = new PortalCatalogue(locale: 'en')->sections();

        $this->assertSame('start.introduction', $sections[0]['index']->id);
        $this->assertSame(
            ['start.create-account', 'start.first-contact', 'concepts.model', 'import.monica-classic'],
            array_map(fn ($page): string => $page->id, $sections[0]['pages']),
        );
    }

    #[Test]
    public function it_finds_a_section_index_by_the_section_alone_and_a_page_by_its_slug(): void
    {
        $catalogue = new PortalCatalogue(locale: 'en');

        $this->assertSame('start.introduction', $catalogue->find(section: 'start-here')?->id);
        $this->assertSame('start.first-contact', $catalogue->find(section: 'start-here', slug: 'record-your-first-person')?->id);
        $this->assertNull($catalogue->find(section: 'start-here', slug: 'the-warehouse'));
        $this->assertNull($catalogue->find(section: 'portal', slug: 'introduction'));
    }

    #[Test]
    public function it_gives_the_pages_before_and_after_one_in_reading_order(): void
    {
        $catalogue = new PortalCatalogue(locale: 'en');
        $page = $catalogue->page('start.introduction');
        $this->assertInstanceOf(PortalPage::class, $page);

        $this->assertSame('portal.introduction', $catalogue->previous($page)?->id);
        $this->assertSame('start.create-account', $catalogue->next($page)?->id);
        $this->assertNull($catalogue->previous($catalogue->root()));
    }

    #[Test]
    public function it_gives_the_guide_in_the_language_of_the_reader_when_it_exists_and_in_english_otherwise(): void
    {
        app()->setLocale('fr_FR');
        $this->assertSame('fr_FR', PortalCatalogue::localeForReader());

        app()->setLocale('xx');
        $this->assertSame('en', PortalCatalogue::localeForReader());
    }

    #[Test]
    public function it_gives_a_canadian_french_reader_the_french_guide(): void
    {
        app()->setLocale('fr_CA');

        $this->assertSame('fr_FR', PortalCatalogue::localeForReader());
        $this->assertSame('fr_FR', PortalCatalogue::pageForReader('account.profile')?->locale);
    }

    #[Test]
    public function it_gives_a_latin_american_reader_the_spanish_guide(): void
    {
        app()->setLocale('es_419');

        $this->assertSame('es_ES', PortalCatalogue::localeForReader());
    }

    #[Test]
    public function it_knows_nothing_of_a_language_without_a_folder(): void
    {
        $catalogue = new PortalCatalogue(locale: 'xx');

        $this->assertSame([], $catalogue->pages());
        $this->assertNull($catalogue->root());
    }

    #[Test]
    public function it_gives_every_file_complete_frontmatter_and_a_heading_matching_its_title(): void
    {
        $broken = [];

        foreach ($this->files() as $path => $contents) {
            $frontmatter = PortalCatalogue::frontmatter($contents);

            if ($frontmatter === null || ! str_starts_with(PortalMarkdown::body($contents), "# {$frontmatter['title']}\n")) {
                $broken[] = $path;

                continue;
            }

            $date = $frontmatter['last_updated'] ?? '';

            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) !== 1 || ! checkdate((int) substr($date, 5, 2), (int) substr($date, 8, 2), (int) substr($date, 0, 4))) {
                $broken[] = $path;
            }
        }

        $this->assertSame([], $broken);
    }

    #[Test]
    public function it_keeps_every_id_and_every_address_unique_within_a_language(): void
    {
        foreach (PortalCatalogue::locales() as $locale) {
            $pages = new PortalCatalogue(locale: $locale)->pages();
            $ids = array_map(fn (PortalPage $page): string => $page->id, $pages);
            $addresses = array_map(fn (PortalPage $page): string => $page->url(), $pages);

            $this->assertSame($ids, array_values(array_unique($ids)), "Two pages share an id in {$locale}.");
            $this->assertSame($addresses, array_values(array_unique($addresses)), "Two pages share an address in {$locale}.");
        }
    }

    #[Test]
    public function it_gives_every_page_in_every_language_an_address_a_route_answers(): void
    {
        foreach (PortalCatalogue::locales() as $locale) {
            foreach (new PortalCatalogue(locale: $locale)->pages() as $page) {
                foreach ([$page->url(), $page->markdownUrl()] as $address) {
                    $this->assertStringStartsWith('docs.portal.', (string) Route::getRoutes()->match(Request::create($address))->getName(), $address);
                }
            }
        }
    }

    #[Test]
    public function it_gives_every_section_an_index_page_and_every_language_a_root_page(): void
    {
        foreach (PortalCatalogue::locales() as $locale) {
            $catalogue = new PortalCatalogue(locale: $locale);
            $grouped = array_sum(array_map(fn (array $section): int => count($section['pages']) + 1, $catalogue->sections()));

            $this->assertInstanceOf(PortalPage::class, $catalogue->root(), "{$locale} has no root page.");
            $this->assertSame(count($catalogue->pages()) - 1, $grouped, "A page in {$locale} sits in a section with no index page.");
        }
    }

    #[Test]
    public function it_resolves_every_link_from_one_page_to_another(): void
    {
        $broken = [];

        foreach (PortalCatalogue::locales() as $locale) {
            $catalogue = new PortalCatalogue(locale: $locale);

            foreach ($catalogue->pages() as $page) {
                foreach (PortalMarkdown::references(PortalMarkdown::body($page->contents())) as $id) {
                    if (! $catalogue->page($id) instanceof PortalPage) {
                        $broken[] = "{$locale}/{$page->relativePath} -> @doc({$id})";
                    }
                }
            }
        }

        $this->assertSame([], $broken);
    }

    #[Test]
    public function it_numbers_every_screenshot_in_page_order_and_names_it_after_the_screen_it_shows(): void
    {
        $broken = [];

        foreach (PortalCatalogue::locales() as $locale) {
            foreach (new PortalCatalogue(locale: $locale)->pages() as $page) {
                foreach (PortalMarkdown::images(PortalMarkdown::body($page->contents())) as $position => $source) {
                    $named = preg_match('/^(\d+)-([a-zA-Z.]+)(--[a-z0-9-]+)?\.webp$/', $source, $matches) === 1;

                    if (! $named || (int) $matches[1] !== $position + 1) {
                        $broken[] = "{$locale}/{$page->relativePath} -> {$source} should start with ".($position + 1).'-';
                    }

                    if (! $named || (! Route::has($matches[2]) && ! str_starts_with($matches[2], 'classic.'))) {
                        $broken[] = "{$locale}/{$page->relativePath} -> {$source} does not name a route";
                    }

                    if (! is_file(PortalMarkdown::imageDirectory(locale: $locale, pageId: $page->id)."/{$source}")) {
                        $broken[] = "{$locale}/{$page->relativePath} -> {$source} is missing";
                    }
                }
            }
        }

        $this->assertSame([], $broken);
    }

    #[Test]
    public function it_keeps_no_screenshot_that_no_page_shows(): void
    {
        $unused = [];
        $shown = [];

        foreach (PortalCatalogue::locales() as $locale) {
            foreach (new PortalCatalogue(locale: $locale)->pages() as $page) {
                foreach (PortalMarkdown::images(PortalMarkdown::body($page->contents())) as $source) {
                    $shown[] = PortalMarkdown::imageDirectory(locale: $locale, pageId: $page->id)."/{$source}";
                }
            }
        }

        foreach (glob(public_path('images/docs/*/*/*')) ?: [] as $file) {
            if (! in_array($file, $shown, true)) {
                $unused[] = str_replace(public_path().'/', '', $file);
            }
        }

        $this->assertSame([], $unused);
    }

    #[Test]
    public function it_finds_a_page_for_the_reader_in_english_when_their_language_has_no_portal(): void
    {
        app()->setLocale('xx');

        $page = PortalCatalogue::pageForReader('account.profile');

        $this->assertSame('en', $page?->locale);
        $this->assertSame('account.profile', $page->id);
    }

    #[Test]
    public function it_finds_no_page_for_the_reader_under_an_unknown_id(): void
    {
        $this->assertNull(PortalCatalogue::pageForReader('dunder.mifflin'));
    }

    /** @return array<string, string> */
    private function files(): array
    {
        $files = [];

        foreach (PortalCatalogue::locales() as $locale) {
            foreach (Finder::create()->files()->in(PortalCatalogue::directory()."/{$locale}")->name('*.md') as $file) {
                $files["{$locale}/{$file->getRelativePathname()}"] = $file->getContents();
            }
        }

        return $files;
    }

    #[Test]
    public function it_leaves_out_a_page_about_support_while_support_is_switched_off(): void
    {
        $this->assertInstanceOf(PortalPage::class, new PortalCatalogue(locale: 'en')->page('account.support'));

        config(['monica.support_enabled' => false]);

        $this->assertNull(new PortalCatalogue(locale: 'en')->page('account.support'));
    }
}
