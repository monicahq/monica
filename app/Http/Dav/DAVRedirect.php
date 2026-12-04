<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Dav;

use Sabre\DAV\Server;
use Sabre\DAV\ServerPlugin;
use Sabre\HTTP\RequestInterface;
use Sabre\HTTP\ResponseInterface;

/**
 * Redirect all GET methods to settings page.
 */
class DAVRedirect extends ServerPlugin
{
    public function initialize(Server $server): void
    {
        $server->on('method:GET', [$this, 'httpGet'], 500);
    }

    /**
     * This method intercepts GET requests to collections and returns the html.
     */
    public function httpGet(RequestInterface $request, ResponseInterface $response): bool
    {
        $response->setStatus(302);
        $response->setHeader('Location', route('home.index'));

        return false;
    }
}
