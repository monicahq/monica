<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Enums\ApiKeyScopeEnum;
use App\Http\Controllers\Controller;
use App\Models\FieldValue;
use App\Models\LifeEvent;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LifeEventFileContentController extends Controller
{
    /**
     * The bytes of a file a field of the life event holds, as the contact file content route sends
     * them. A group's life event is a life event of the vault, so it is reached here too.
     */
    public function show(Request $request, string $vault, string $lifeEvent, string $file): StreamedResponse
    {
        $vault = $request->user()->vaults()
            ->addressedBy($vault)
            ->firstOrFail();

        $lifeEvent = LifeEvent::query()
            ->where('vault_id', $vault->id)
            ->where('uuid', $lifeEvent)
            ->firstOrFail();

        $value = FieldValue::query()
            ->where('valuable_type', $lifeEvent->getMorphClass())
            ->where('valuable_id', $lifeEvent->id)
            ->attached()
            ->whereHas('file', fn (Builder $query): Builder => $query->where('uuid', $file))
            ->with(['field', 'file'])
            ->firstOrFail();

        abort_unless($value->field->type->holdsAFile(), 404);
        abort_if($value->field->holdsSensitiveValues() && ! $this->reachesSensitiveFields($request->user()), 404);

        $stored = $value->file;
        $disk = $stored->disk();

        abort_unless($disk->exists($stored->path), 404);

        return $disk->response($stored->path, name: $stored->original_name, headers: [
            'Content-Type' => $stored->mime_type,
            'Cache-Control' => 'private, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ], disposition: $stored->contentDisposition());
    }

    private function reachesSensitiveFields(User $user): bool
    {
        $token = $user->currentAccessToken();

        if (! $token instanceof PersonalAccessToken) {
            return false;
        }

        return in_array(ApiKeyScopeEnum::SensitiveFields->value, $token->abilities ?? [], true);
    }
}
