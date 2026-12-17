<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\DestroyContactAvatar;
use App\Actions\UpdateContactAvatar;
use App\Enums\AvatarSourceEnum;
use App\Exceptions\NotEnoughStorageLeft;
use App\Helpers\ContactAvatar;
use App\Http\Controllers\Controller;
use App\Http\Resources\ContactResource;
use App\Models\Contact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\Response;

class ContactAvatarController extends Controller
{
    public function show(Request $request, string $vault, string $contact): Response
    {
        $vault = $request->user()->account->vaults()->addressedBy($vault)->firstOrFail();
        $contact = Contact::query()->where('vault_id', $vault->id)->addressedBy($contact)->with('avatar')->firstOrFail();

        $headers = ['Cache-Control' => 'private, max-age=3600', 'X-Content-Type-Options' => 'nosniff'];

        if ($contact->avatar !== null) {
            $disk = $contact->avatar->disk();
            $path = $contact->avatar->variantPath(Contact::AVATAR_THUMBNAIL_PIXELS) ?? $contact->avatar->path;

            if ($disk->exists($path)) {
                return $disk->response($path, name: $contact->avatar->original_name, headers: [
                    ...$headers,
                    'Content-Type' => $contact->avatar->mime_type,
                    'X-Avatar-Source' => AvatarSourceEnum::Photo->value,
                ], disposition: $contact->avatar->contentDisposition());
            }
        }

        $gravatar = ContactAvatar::gravatar($contact, $vault);

        if ($gravatar !== null) {
            return response($gravatar['body'], 200, [
                ...$headers,
                'Content-Type' => $gravatar['type'],
                'X-Avatar-Source' => AvatarSourceEnum::Gravatar->value,
            ]);
        }

        return response()->view('avatars.initials', [
            'initials' => $contact->initials,
            'colour' => $contact->avatar_colour,
        ], 200, [
            ...$headers,
            'Content-Type' => 'image/svg+xml',
            'Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'",
            'X-Avatar-Source' => AvatarSourceEnum::Initials->value,
        ]);
    }

    public function update(Request $request, string $vault, string $contact): JsonResponse
    {
        $vault = $request->user()->account->vaults()->addressedBy($vault)->firstOrFail();
        $contact = Contact::query()->where('vault_id', $vault->id)->addressedBy($contact)->firstOrFail();

        $validated = $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120', 'dimensions:max_width=8192,max_height=8192'],
        ]);

        try {
            new UpdateContactAvatar(
                user: $request->user(),
                vault: $vault,
                contact: $contact,
                upload: $validated['avatar'],
            )->execute();
        } catch (NotEnoughStorageLeft|InvalidArgumentException $e) {
            throw ValidationException::withMessages(['avatar' => $e->getMessage()]);
        }

        return new ContactResource(
            $contact->refresh()->load(['vault', 'structureVersion.structure.owner', 'avatar']),
        )->response()->setStatusCode(200);
    }

    public function destroy(Request $request, string $vault, string $contact): JsonResponse
    {
        $vault = $request->user()->account->vaults()->addressedBy($vault)->firstOrFail();
        $contact = Contact::query()->where('vault_id', $vault->id)->addressedBy($contact)->firstOrFail();

        new DestroyContactAvatar(
            user: $request->user(),
            vault: $vault,
            contact: $contact,
        )->execute();

        return new ContactResource(
            $contact->refresh()->load(['vault', 'structureVersion.structure.owner', 'avatar']),
        )->response()->setStatusCode(200);
    }
}
