<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\ResolveContact;
use App\Enums\FieldTypeEnum;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContactResolutionController extends Controller
{
    public function show(Request $request, string $vault): JsonResponse
    {
        $body = $request->isJson() ? $request->json()->all() : $request->request->all();
        $validated = Validator::make($body, [
            'type' => ['required', 'string', 'in:email,phone'],
            'value' => ['required', 'string', 'max:1024'],
            'country' => ['sometimes', 'required', 'string', 'alpha:ascii', 'size:2', 'prohibited_if:type,email'],
        ])->validate();

        $result = new ResolveContact(
            user: $request->user(),
            vaultAddress: $vault,
            type: FieldTypeEnum::from($validated['type']),
            value: $validated['value'],
            country: $validated['country'] ?? null,
        )->execute();

        return response()->json($result);
    }
}
