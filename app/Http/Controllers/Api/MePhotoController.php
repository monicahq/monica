<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\DestroyUserPhoto;
use App\Actions\UpdateUserPhoto;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MePhotoController extends Controller
{
    public function show(Request $request, int $size): StreamedResponse
    {
        $user = $request->user();

        abort_unless($user->hasPhoto(), 404);
        abort_unless(in_array($size, User::photoPixelSizes(), true), 404);

        $disk = Storage::disk((string) config('filesystems.default'));
        $path = $user->photoVariantPath($size);

        abort_unless($disk->exists($path), 404);

        return $disk->response($path, headers: [
            'Content-Type' => 'image/webp',
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'photo' => ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120', 'dimensions:max_width=8192,max_height=8192'],
        ]);

        try {
            new UpdateUserPhoto(
                user: $request->user(),
                file: $validated['photo'],
            )->execute();
        } catch (InvalidArgumentException $e) {
            throw ValidationException::withMessages(['photo' => $e->getMessage()]);
        }

        return new UserResource($request->user()->refresh())->response()->setStatusCode(200);
    }

    public function destroy(Request $request): JsonResponse
    {
        new DestroyUserPhoto(user: $request->user())->execute();

        return new UserResource($request->user()->refresh())->response()->setStatusCode(200);
    }
}
