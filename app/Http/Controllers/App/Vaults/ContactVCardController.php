<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Actions\ExportContactVCard;
use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Vault;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ContactVCardController extends Controller
{
    public function show(Request $request, Vault $vault, Contact $contact): StreamedResponse
    {
        abort_unless($contact->isReachableThrough($request->user(), $vault), 404);

        $card = new ExportContactVCard(
            user: $request->user(),
            contact: $contact,
            reachesSensitiveFields: true,
        )->execute();

        return response()->streamDownload(
            function () use ($card): void {
                echo $card;
            },
            $contact->slug.'.vcf',
            ['Content-Type' => 'text/vcard; charset=utf-8'],
        );
    }
}
