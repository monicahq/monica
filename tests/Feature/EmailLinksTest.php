<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class EmailLinksTest extends TestCase
{
    use RefreshDatabase;

    #[Override]
    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => 'https://monica.example.com', 'trustedproxy.proxies' => '*']);
    }

    #[Override]
    protected function tearDown(): void
    {
        Request::setTrustedProxies([], -1);

        parent::tearDown();
    }

    /** @return array<string, array{string, string}> */
    public static function linkRequests(): array
    {
        return [
            'sign-in link' => ['/send-magic-link', 'magic-link'],
            'password reset link' => ['/forgot-password', 'reset-password'],
        ];
    }

    #[Test]
    #[DataProvider('linkRequests')]
    public function it_builds_the_link_from_the_application_url_when_another_host_is_forwarded(string $path, string $linkPath): void
    {
        User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        $this->withHeader('X-Forwarded-Host', 'evil.example.org')
            ->post("https://monica.example.com{$path}", ['email' => 'michael.scott@dundermifflin.com']);

        $this->assertLinkIsSignedForTheApplicationUrl($linkPath);
    }

    #[Test]
    #[DataProvider('linkRequests')]
    public function it_builds_the_link_from_the_application_url_when_the_request_names_another_host(string $path, string $linkPath): void
    {
        User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        $this->post("https://evil.example.org{$path}", ['email' => 'michael.scott@dundermifflin.com']);

        $this->assertLinkIsSignedForTheApplicationUrl($linkPath);
    }

    #[Test]
    public function it_keeps_the_host_of_the_request_for_the_page_that_follows_the_email(): void
    {
        User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        $this->post('https://contacts.example.org/forgot-password', ['email' => 'michael.scott@dundermifflin.com']);

        $this->assertSame('https://contacts.example.org/login', route('auth.login.new'));
    }

    private function assertLinkIsSignedForTheApplicationUrl(string $linkPath): void
    {
        $messages = Mail::mailer()->getSymfonyTransport()->messages();
        $this->assertCount(1, $messages);

        $email = $messages->first()->getOriginalMessage();
        $body = $email->getTextBody().$email->getHtmlBody();

        $this->assertStringNotContainsString('evil.example.org', $body);
        $this->assertSame(1, preg_match("~https://monica\.example\.com/{$linkPath}/[^\s\"<)]+~", (string) $email->getTextBody(), $matches));

        $this->assertTrue(URL::hasValidSignature(Request::create($matches[0])));
    }
}
