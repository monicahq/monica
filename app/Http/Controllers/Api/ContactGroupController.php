<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GroupMembershipResource;
use App\Models\Contact;
use App\Models\GroupMember;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContactGroupController extends Controller
{
    public function index(Request $request, string $vault, string $contact): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();
        $contact = Contact::query()->where('vault_id', $vault->id)->addressedBy($contact)->firstOrFail();

        $memberships = GroupMember::query()
            ->where('contact_id', $contact->id)
            ->whereHas('group', fn (Builder $query): Builder => $query->where('vault_id', $vault->id))
            ->with(GroupMembershipResource::RELATIONS)
            ->orderByRaw('case when left_on is null then 0 else 1 end')
            ->orderByDesc('left_on')
            ->orderBy('id')
            ->get();

        return response()->json([
            'data' => $memberships
                ->map(fn (GroupMember $membership): array => new GroupMembershipResource($membership)->resolve($request))
                ->all(),
        ]);
    }
}
