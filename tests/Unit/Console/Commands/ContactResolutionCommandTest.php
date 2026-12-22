<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Console\Commands;

use App\Console\Commands\ResolveContactCommand;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\Console\Tester\CommandTester;
use Tests\TestCase;

final class ContactResolutionCommandTest extends TestCase
{
    #[Test]
    public function it_reads_stdin_and_prints_the_api_result_as_json(): void
    {
        $response = ['status' => 'ambiguous', 'contacts' => [
            ['id' => 'contact-one', 'name' => 'One'],
            ['id' => 'contact-two', 'name' => 'Two'],
        ]];
        Http::fake(['https://monica.example/api/v1/vaults/vault/contacts/resolve' => Http::response($response)]);

        $tester = $this->executeWith('{"type":"email","value":"test@example.com"}');

        $this->assertSame(0, $tester->getStatusCode());
        $this->assertSame($response, json_decode($tester->getDisplay(), true));
        Http::assertSent(fn (Request $request): bool => $request->hasHeader('Authorization', 'Bearer test-token')
            && $request['value'] === 'test@example.com');
    }

    #[Test]
    public function it_does_not_print_remote_errors_or_credentials(): void
    {
        Http::fake(['https://monica.example/*' => Http::response(['message' => 'test@example.com test-token'], 422)]);

        $tester = $this->executeWith('{"type":"email","value":"test@example.com"}');

        $this->assertSame(1, $tester->getStatusCode());
        $this->assertSame('', $tester->getDisplay());
        $this->assertStringContainsString('422', $tester->getErrorOutput());
        $this->assertStringNotContainsString('test@example.com', $tester->getErrorOutput());
        $this->assertStringNotContainsString('test-token', $tester->getErrorOutput());
    }

    private function executeWith(string $json): CommandTester
    {
        $previous = getenv('MONICA_API_TOKEN');
        putenv('MONICA_API_TOKEN=test-token');

        try {
            $tester = new CommandTester(tap(app(ResolveContactCommand::class))->setLaravel($this->app));
            $tester->setInputs([$json]);
            $tester->execute(['--url' => 'https://monica.example', '--vault' => 'vault'], ['capture_stderr_separately' => true]);

            return $tester;
        } finally {
            putenv($previous === false ? 'MONICA_API_TOKEN' : 'MONICA_API_TOKEN='.$previous);
        }
    }
}
