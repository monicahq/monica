<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Helpers\ContactAvatar;
use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Vault;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ContactGravatarController extends Controller
{
    public function show(Request $request, Vault $vault, Contact $contact): Response
    {
        abort_unless($contact->isReachableThrough($request->user(), $vault), 404);

        $picture = ContactAvatar::gravatar($contact, $vault);

        abort_if($picture === null, 404);

        return response($picture['body'], 200, [
            'Content-Type' => $picture['type'],
            'Cache-Control' => 'private, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
