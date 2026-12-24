<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Passkeys\Actions\DeletePasskey;
use Laravel\Passport\AuthCode;

/**
 * Revoke everything that signs in or acts as a user, except the password, and remove where their
 * notifications are sent. It runs when somebody proves an unconfirmed address is theirs: whoever
 * set these up before may be somebody else.
 */
class RevokeUserCredentials
{
    public function __construct(
        private readonly User $user,
    ) {}

    public function execute(): void
    {
        DB::transaction(function (): void {
            $this->destroyApiKeys();
            $this->endOAuthConnections();
            $this->destroyPasskeys();
            $this->disconnectProviders();
            $this->destroySessions();
            $this->removeChannelSetups();
        });
    }

    private function destroyApiKeys(): void
    {
        foreach ($this->user->tokens()->pluck('id') as $apiKeyId) {
            new DestroyApiKey(user: $this->user, apiKeyId: $apiKeyId)->execute();
        }
    }

    private function endOAuthConnections(): void
    {
        AuthCode::query()->where('user_id', $this->user->id)->update(['revoked' => true]);

        foreach ($this->user->oauthConnections()->whereNull('ended_at')->get() as $connection) {
            new EndOAuthConnection(user: $this->user, connection: $connection)->execute();
        }
    }

    private function destroyPasskeys(): void
    {
        foreach ($this->user->passkeys()->get() as $passkey) {
            app(DeletePasskey::class)($this->user, $passkey);
        }
    }

    private function disconnectProviders(): void
    {
        foreach ($this->user->providerConnections()->get() as $connection) {
            $connection->delete();

            LogUserAction::dispatch(
                account: $this->user->account,
                user: $this->user,
                action: UserActionEnum::UserSsoDisconnected,
            );
        }
    }

    private function destroySessions(): void
    {
        $this->user->setRememberToken(Str::random(60));
        $this->user->save();

        if (config('session.driver') !== 'database') {
            return;
        }

        DB::table((string) config('session.table'))->where('user_id', $this->user->id)->delete();
    }

    private function removeChannelSetups(): void
    {
        foreach ($this->user->account->notificationChannels()->get() as $channel) {
            if (! $channel->channel->needsDestination()) {
                continue;
            }

            new RemoveChannelSetup(user: $this->user, channel: $channel)->execute();
        }
    }
}
