<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Database\Factories;

use App\Models\SecurityKey;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Laravel\Passkeys\Support\WebAuthn;
use Override;
use ParagonIE\ConstantTime\Base64UrlSafe;
use Symfony\Component\Uid\Uuid;
use Webauthn\CredentialRecord;
use Webauthn\TrustPath\EmptyTrustPath;

/** @extends Factory<SecurityKey> */
class SecurityKeyFactory extends Factory
{
    protected $model = SecurityKey::class;

    /** @return array<string, mixed> */
    #[Override]
    public function definition(): array
    {
        $credentialId = random_bytes(32);

        return [
            'user_id' => User::factory(),
            'name' => 'YubiKey 5 NFC',
            'credential_id' => Base64UrlSafe::encodeUnpadded($credentialId),
            'credential' => $this->credential($credentialId),
            'last_used_at' => null,
        ];
    }

    public function used(): self
    {
        return $this->state(fn (): array => ['last_used_at' => now()]);
    }

    /** @return array<string, mixed> */
    private function credential(string $credentialId): array
    {
        $record = CredentialRecord::create(
            publicKeyCredentialId: $credentialId,
            type: 'public-key',
            transports: ['usb', 'nfc'],
            attestationType: 'none',
            trustPath: EmptyTrustPath::create(),
            aaguid: Uuid::v4(),
            credentialPublicKey: random_bytes(64),
            userHandle: random_bytes(32),
            counter: 0,
        );

        return json_decode(WebAuthn::toJson($record), true, flags: JSON_THROW_ON_ERROR);
    }
}
