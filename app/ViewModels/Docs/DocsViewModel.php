<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Docs;

use App\Helpers\FlagState;
use App\Models\Account;

class DocsViewModel
{
    public function __construct(
        private readonly ?Account $account = null,
    ) {}

    /**
     * @return list<array{icon: string, kind: string, title: string, description: string, url: ?string, hue: int}>
     */
    public function areas(): array
    {
        $areas = [
            [
                'icon' => 'journal',
                'kind' => __('Guide'),
                'title' => __('Using Monica'),
                'description' => __('What each part of the product is for, from your first contact to reminders, templates and sharing a contact with someone.'),
                'url' => route('docs.portal.index', ['locale' => PortalCatalogue::localeForReader()]),
                'hue' => 255,
            ],
            [
                'icon' => 'key',
                'kind' => __('Reference'),
                'title' => __('API'),
                'description' => __('Read and write your contacts from your own scripts. Every endpoint, with examples in cURL, JavaScript and PHP.'),
                'url' => route('docs.api.index'),
                'hue' => 295,
            ],
        ];

        if ($this->mcpIsOn()) {
            $areas[] = [
                'icon' => 'layers',
                'kind' => __('Reference'),
                'title' => __('MCP'),
                'description' => __('Point an assistant at your instance so it can read your directory and record people in it, with the access you have.'),
                'url' => route('docs.mcp.index'),
                'hue' => 190,
            ];
        }

        if ($this->carddavIsOn()) {
            $areas[] = [
                'icon' => 'device',
                'kind' => __('Guide'),
                'title' => __('CardDAV and CalDAV'),
                'description' => __('Keep the contacts and calendar apps on your phone and computer in step with Monica.'),
                'url' => route('docs.carddav.index'),
                'hue' => 20,
            ];
        }

        return $areas;
    }

    public function mcpIsOn(): bool
    {
        return FlagState::isOn('mcp-server', $this->account);
    }

    public function carddavIsOn(): bool
    {
        return FlagState::isOn('carddav', $this->account);
    }

    public function llmsText(): string
    {
        $lines = [
            '# Monica',
            '',
            '> Monica is an open source personal relationship manager. This file lists its documentation as Markdown.',
            '',
            '## API reference',
            '',
            '- [Complete API reference]('.route('docs.api.markdown.index').'): every endpoint in one file',
        ];

        foreach (new ApiDocsViewModel()->sections() as $section) {
            $lines[] = "- [{$section->title}](".route('docs.api.markdown.show', ['section' => $section->id]).')';
        }

        $lines[] = '- [Changelog]('.route('docs.api.changelog.markdown.index').'): every change to the API, by the date it shipped';

        foreach (app(ApiChangelogViewModel::class)->entries() as $entry) {
            $lines[] = "- [{$entry->title}](".route('docs.api.changelog.markdown.show', ['entry' => $entry->id]).')';
        }

        if ($this->mcpIsOn()) {
            $lines[] = '';
            $lines[] = '## MCP';
            $lines[] = '';
            $lines[] = '- [MCP]('.route('docs.mcp.markdown.index').'): connect an assistant to Monica';
        }

        if ($this->carddavIsOn()) {
            $lines[] = '';
            $lines[] = '## CardDAV and CalDAV';
            $lines[] = '';
            $lines[] = '- [Sync your contacts and calendars]('.route('docs.carddav.markdown.index').'): connect a device, understand what syncs, and manage access';
        }

        return implode("\n", $lines)."\n";
    }

    public function sitemap(): string
    {
        $lastUpdatedByAddress = [
            route('docs.index') => null,
            route('docs.api.index') => null,
        ];

        foreach (new ApiDocsViewModel()->sections() as $section) {
            $lastUpdatedByAddress[route('docs.api.show', ['section' => $section->id])] = null;
        }

        $lastUpdatedByAddress[route('docs.api.changelog.index')] = null;

        foreach (app(ApiChangelogViewModel::class)->entries() as $entry) {
            $lastUpdatedByAddress[route('docs.api.changelog.show', ['entry' => $entry->id])] = null;
        }

        foreach (PortalCatalogue::locales() as $locale) {
            foreach (new PortalCatalogue($locale)->pages() as $page) {
                $lastUpdatedByAddress[$page->url()] = $page->lastUpdated;
            }
        }

        if ($this->mcpIsOn()) {
            $lastUpdatedByAddress[route('docs.mcp.index')] = null;
        }

        if ($this->carddavIsOn()) {
            $lastUpdatedByAddress[route('docs.carddav.index')] = null;
        }

        if (FlagState::isOn('marketplace', $this->account)) {
            $lastUpdatedByAddress[route('marketplace.index')] = null;
        }

        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
        ];

        foreach ($lastUpdatedByAddress as $address => $lastUpdated) {
            $lastModified = $lastUpdated === null ? '' : '<lastmod>'.e($lastUpdated).'</lastmod>';
            $lines[] = '  <url><loc>'.e($address)."</loc>{$lastModified}</url>";
        }

        $lines[] = '</urlset>';

        return implode("\n", $lines)."\n";
    }

    /**
     * Nothing is disallowed even when indexing is off: a crawler refused a page never reads the
     * noindex it carries.
     */
    public function robotsText(): string
    {
        $lines = ['User-agent: *', 'Disallow:'];

        if (config('monica.search_engine_indexing')) {
            $lines[] = '';
            $lines[] = 'Sitemap: '.route('sitemap.index');
        }

        return implode("\n", $lines)."\n";
    }

    public function registrationIsEnabled(): bool
    {
        return (bool) config('monica.registration_enabled');
    }

    public function host(): string
    {
        return (string) parse_url((string) config('app.url'), PHP_URL_HOST);
    }
}
