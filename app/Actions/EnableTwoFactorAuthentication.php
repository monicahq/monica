<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Models\User;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use PragmaRX\Google2FA\Google2FA;

/**
 * Start enrolling somebody in two factor authentication: mint the secret their authenticator app
 * will share with us, and draw the square they point their camera at. An app already confirmed is
 * left untouched, and nothing is returned.
 */
class EnableTwoFactorAuthentication
{
    private const int QR_CODE_SIZE = 190;

    private string $secret;

    public function __construct(
        private readonly User $user,
    ) {}

    /** @return array{secret: string, qrCode: string}|null */
    public function execute(): ?array
    {
        if ($this->user->usesAuthenticatorApp()) {
            return null;
        }

        $this->generate();

        return [
            'secret' => $this->secret,
            'qrCode' => $this->draw(),
        ];
    }

    private function generate(): void
    {
        $this->secret = new Google2FA()->generateSecretKey();

        $this->user->two_factor_secret = $this->secret;

        if (! $this->user->securityKeys()->exists()) {
            $this->user->two_factor_recovery_codes = null;
        }

        $this->user->save();
    }

    private function draw(): string
    {
        $url = new Google2FA()->getQRCodeUrl(
            company: config('app.name'),
            holder: $this->user->email,
            secret: $this->secret,
        );

        $renderer = new ImageRenderer(
            rendererStyle: new RendererStyle(size: self::QR_CODE_SIZE, margin: 0),
            imageBackEnd: new SvgImageBackEnd,
        );

        $svg = new Writer($renderer)->writeString($url);

        return mb_substr($svg, (int) mb_strpos($svg, '<svg'));
    }
}
