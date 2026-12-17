<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Fixtures\Concerns;

use App\Models\User;
use Illuminate\Cookie\CookieValuePrefix;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use Laravel\Octane\ApplicationFactory;
use Laravel\Octane\Events\TaskReceived;
use Laravel\Octane\Testing\Fakes\FakeClient;
use Laravel\Octane\Testing\Fakes\FakeWorker;
use Symfony\Component\HttpFoundation\Response;

/**
 * Serve requests in turn from one Octane worker, as a long lived process does. The worker runs the
 * application of the test, so what a test writes between two requests is what the second one finds.
 */
trait RunsRequestsOnOneWorker
{
    private ?FakeWorker $worker = null;

    private FakeClient $client;

    /** @var array<int, string> */
    private array $sessionIds = [];

    protected function setUpRunsRequestsOnOneWorker(): void
    {
        config(['session.driver' => 'database']);
    }

    /** @return TestResponse<Response> */
    protected function onWorker(Request $request): TestResponse
    {
        $this->worker ??= $this->bootWorker();
        $this->client->requests = [$request];
        $this->client->responses = [];

        $this->worker->run();

        $this->pointManagersAtTestApplication();

        $this->assertSame([], $this->client->errors);

        return TestResponse::fromBaseResponse($this->client->responses[0], $request);
    }

    /** @param array<string, mixed> $data */
    protected function pageRequest(?User $user, string $uri, string $method = 'GET', array $data = []): Request
    {
        return Request::create($uri, $method, $data, $user instanceof User ? $this->sessionCookie($user) : []);
    }

    /** @param array<string, mixed> $data */
    protected function apiRequest(string $token, string $uri, string $method = 'GET', array $data = []): Request
    {
        return Request::create($uri, $method, server: [
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_AUTHORIZATION' => "Bearer {$token}",
            'CONTENT_TYPE' => 'application/json',
        ], content: (string) json_encode($data));
    }

    private function pointManagersAtTestApplication(): void
    {
        event(new TaskReceived($this->app, $this->app, null));
        resolve('auth')->setApplication($this->app);
    }

    private function bootWorker(): FakeWorker
    {
        $factory = new ApplicationFactory(base_path());
        $this->app->loadDeferredProviders();

        $testApplication = $this->createStub(ApplicationFactory::class);
        $testApplication->method('createApplication')->willReturn($factory->warm($this->app));

        $this->client = new FakeClient([]);

        $worker = new FakeWorker($testApplication, $this->client);
        $worker->boot();

        return $worker;
    }

    /** @return array<string, string> */
    private function sessionCookie(User $user): array
    {
        $session = resolve('session')->driver();

        if (! isset($this->sessionIds[$user->id])) {
            $session->setId(Str::random(40));
            $session->setExists(false);
            $session->put(auth()->guard('web')->getName(), $user->id);
            $session->save();
            $session->flush();

            $this->sessionIds[$user->id] = $session->getId();
        }

        $name = $session->getName();

        return [$name => encrypt(CookieValuePrefix::create($name, resolve('encrypter')->getKey()).$this->sessionIds[$user->id], false)];
    }
}
