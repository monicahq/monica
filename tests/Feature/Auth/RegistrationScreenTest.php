<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Auth;

use Dom\HTMLDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RegistrationScreenTest extends TestCase
{
    use RefreshDatabase;

    private function secure(): self
    {
        URL::forceScheme('https');

        return $this;
    }

    #[Test]
    public function it_can_post_to_either_route(): void
    {
        $html = str_replace('\\', '', $this->secure()->get(route('auth.register.new'))->getContent());

        $this->assertStringContainsString(route('auth.registerPasskey.create'), $html);
        $this->assertStringContainsString(route('auth.register.create'), $html);
    }

    #[Test]
    #[DataProvider('refusedFields')]
    public function it_focuses_the_first_field_to_correct(array $refused, string $focused): void
    {
        $response = $this->from(route('auth.register.new'))
            ->followingRedirects()
            ->post(route('auth.register.create'), array_merge([
                'first_name' => 'Pam',
                'last_name' => 'Beesly',
                'email' => 'pam.beesly@dundermifflin.com',
                'password' => 'thatswhatshesaid',
                'password_confirmation' => 'thatswhatshesaid',
                'terms' => '1',
            ], $refused));

        $this->assertSame([$focused], $this->focusedFields($response->getContent()));
    }

    /** @return array<string, array{array<string, string>, string}> */
    public static function refusedFields(): array
    {
        return [
            'first name' => [['first_name' => '', 'email' => 'not an address'], 'first_name'],
            'last name' => [['last_name' => ''], 'last_name'],
            'email address' => [['email' => 'not an address', 'password' => 'short'], 'email'],
            'password' => [['password_confirmation' => 'something else'], 'password'],
            'terms' => [['terms' => ''], 'terms'],
        ];
    }

    #[Test]
    public function it_focuses_the_first_name_when_nothing_was_refused(): void
    {
        $response = $this->get(route('auth.register.new'));

        $this->assertSame(['first_name'], $this->focusedFields($response->getContent()));
    }

    /** @return array<int, string> */
    private function focusedFields(string $html): array
    {
        $fields = [];

        foreach (HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelectorAll('[autofocus]') as $field) {
            $fields[] = (string) $field->getAttribute('id');
        }

        return $fields;
    }
}
