<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\RevokeUserCredentials;
use App\Enums\NotificationChannelEnum;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\NotificationChannel;
use App\Models\OAuthConnection;
use App\Models\Passkey;
use App\Models\ProviderConnection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Laravel\Passport\AuthCode;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RevokeUserCredentialsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_revokes_every_credential_of_the_user_and_of_nobody_else(): void
    {
        Queue::fake();
        Notification::fake();
        config()->set('session.driver', 'database');

        $pam = $this->userWithEveryCredential('pam');
        $jim = $this->userWithEveryCredential('jim');

        new RevokeUserCredentials(user: $pam)->execute();

        $this->assertSame([0, 0, 0, 0, 0, 0], $this->credentialCounts($pam));
        $this->assertSame([1, 1, 1, 1, 1, 1], $this->credentialCounts($jim));
        $this->assertNotSame('remembered-pam', $pam->refresh()->remember_token);
        $this->assertSame('remembered-jim', $jim->refresh()->remember_token);

        foreach ([
            UserActionEnum::ApiKeyDeletion,
            UserActionEnum::OAuthConnectionEnd,
            UserActionEnum::PasskeyRemoved,
            UserActionEnum::UserSsoDisconnected,
        ] as $action) {
            Queue::assertPushedOn(
                queue: 'low',
                job: LogUserAction::class,
                callback: fn (LogUserAction $job): bool => $job->action === $action && $job->user->id === $pam->id,
            );
        }
    }

    #[Test]
    public function it_removes_where_the_channels_of_the_account_send_and_of_no_other_account(): void
    {
        Queue::fake();

        $pam = User::factory()->unverified()->create();
        $jim = User::factory()->unverified()->create();
        NotificationChannel::query()
            ->whereIn('channel', [NotificationChannelEnum::Sms, NotificationChannelEnum::Telegram])
            ->update(['is_enabled' => true, 'destination' => '+15705550172']);

        new RevokeUserCredentials(user: $pam)->execute();

        $this->assertSame(0, $pam->account->notificationChannels()->whereNotNull('destination')->count());
        $this->assertSame(['in_app', 'email'], $this->enabledChannels($pam));
        $this->assertSame(2, $jim->account->notificationChannels()->whereNotNull('destination')->count());
        $this->assertSame(['in_app', 'email', 'telegram', 'sms'], $this->enabledChannels($jim));
    }

    /** @return list<string> */
    private function enabledChannels(User $user): array
    {
        return $user->account->notificationChannels()
            ->where('is_enabled', true)
            ->orderBy('id')
            ->toBase()
            ->pluck('channel')
            ->all();
    }

    private function userWithEveryCredential(string $name): User
    {
        $user = User::factory()->unverified()->create(['remember_token' => "remembered-{$name}"]);
        $user->createToken('Dundie awards bot', ['*']);
        OAuthConnection::factory()->create(['user_id' => $user->id]);
        Passkey::factory()->create(['user_id' => $user->id]);
        ProviderConnection::factory()->create(['user_id' => $user->id]);

        AuthCode::query()->forceCreate([
            'id' => "code-{$name}",
            'user_id' => $user->id,
            'client_id' => OAuthConnection::MOBILE_CLIENT_ID,
            'revoked' => false,
        ]);

        DB::table('sessions')->insert([
            'id' => "session-{$name}",
            'user_id' => $user->id,
            'payload' => '',
            'last_activity' => now()->getTimestamp(),
        ]);

        return $user;
    }

    /** @return list<int> */
    private function credentialCounts(User $user): array
    {
        return [
            $user->tokens()->count(),
            $user->oauthConnections()->whereNull('ended_at')->count(),
            $user->passkeys()->count(),
            $user->providerConnections()->count(),
            AuthCode::query()->where('user_id', $user->id)->where('revoked', false)->count(),
            DB::table('sessions')->where('user_id', $user->id)->count(),
        ];
    }
}
