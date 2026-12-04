<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use Illuminate\Validation\ValidationException;
use Laravel\Passkeys\Actions\VerifyPasskey as BaseVerifyPasskey;
use Laravel\Passkeys\Passkey;
use Override;
use Throwable;
use Webauthn\AuthenticatorAssertionResponse;
use Webauthn\CredentialRecord;
use Webauthn\PublicKeyCredential;
use Webauthn\PublicKeyCredentialRequestOptions;

/**
 * The credential check, with this application's own refusals in front of it.
 */
class VerifyPasskey extends BaseVerifyPasskey
{
    #[Override]
    public function getPasskey(PublicKeyCredential $credential, bool $lock = false): Passkey
    {
        try {
            return parent::getPasskey($credential, $lock);
        } catch (Throwable) {
            RefusePasskeyLogin::refuse();
        }
    }

    #[Override]
    protected function validate(
        AuthenticatorAssertionResponse $response,
        Passkey $passkey,
        PublicKeyCredentialRequestOptions $options
    ): CredentialRecord {
        new RefusePasskeyLogin(candidate: $passkey->user)->execute();

        try {
            return parent::validate($response, $passkey, $options);
        } catch (ValidationException) {
            RefusePasskeyLogin::refuse();
        }
    }
}
