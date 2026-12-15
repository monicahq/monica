<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Symfony\Component\Console\Input\StreamableInputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Throwable;

class ResolveContactCommand extends Command
{
    protected $signature = 'monica:resolve-contact {--url=} {--vault=}';

    protected $description = 'Resolve an email address or phone number supplied as JSON on stdin';

    public function handle(): int
    {
        $url = $this->option('url');
        $vault = $this->option('vault');
        $token = getenv('MONICA_API_TOKEN');

        if (! is_string($url) || ! $this->validUrl($url) || ! is_string($vault) || $vault === '' || ! $token) {
            $this->output->getErrorStyle()->writeln(__('validation.required', ['attribute' => '--url, --vault, MONICA_API_TOKEN']));

            return self::FAILURE;
        }

        try {
            $stream = $this->input instanceof StreamableInputInterface ? $this->input->getStream() : null;
            $input = stream_get_contents($stream ?? STDIN, 8193);
            $payload = is_string($input) && strlen($input) <= 8192 ? json_decode($input, true, flags: JSON_THROW_ON_ERROR) : null;

            if (! is_array($payload) || array_is_list($payload)) {
                $this->output->getErrorStyle()->writeln(__('validation.json', ['attribute' => 'stdin']));

                return self::FAILURE;
            }

            $response = Http::acceptJson()->withToken($token)->withoutRedirecting()->timeout(15)
                ->post(rtrim($url, '/').'/api/v1/vaults/'.rawurlencode($vault).'/contacts/resolve', $payload);

            $result = $response->json();

            if ($response->ok() && is_array($result)
                && in_array($result['status'] ?? null, ['matched', 'ambiguous', 'not_found'], true)
                && is_array($result['contacts'] ?? null)) {
                $contacts = [];

                foreach ($result['contacts'] as $contact) {
                    if (! is_array($contact) || ! is_string($contact['id'] ?? null) || ! is_string($contact['name'] ?? null)) {
                        $this->output->getErrorStyle()->writeln(__('Invalid JSON was returned from the route.'));

                        return self::FAILURE;
                    }

                    $contacts[] = ['id' => $contact['id'], 'name' => $contact['name']];
                }

                $this->output->writeln(json_encode(['status' => $result['status'], 'contacts' => $contacts], JSON_THROW_ON_ERROR), OutputInterface::OUTPUT_RAW);

                return self::SUCCESS;
            }

            $this->output->getErrorStyle()->writeln(__('The request could not be completed.').' (HTTP '.$response->status().')');
        } catch (Throwable) {
            $this->output->getErrorStyle()->writeln(__('The request could not be completed.'));
        }

        return self::FAILURE;
    }

    private function validUrl(string $url): bool
    {
        $parts = parse_url($url);

        return $parts !== false && isset($parts['host'])
            && in_array($parts['scheme'] ?? null, ['http', 'https'], true)
            && ! isset($parts['user']) && ! isset($parts['query']) && ! isset($parts['fragment']);
    }
}
