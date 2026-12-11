{{-- The two-factor row unfolded: the authenticator app, the security keys and the recovery codes. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Settings\Account\Security\SecurityViewModel $viewModel --}}
<div class="flex flex-col gap-3.5">
  <div class="flex items-start gap-1">
    <p class="text-sm text-pretty text-body">{{ __('A password can be guessed, reused or stolen. A code that changes every thirty seconds, on a phone you hold, cannot be taken from a distance.') }}</p>

    <x-help
      :label="__('Help about two-factor authentication')"
      :title="__('An app, a key, or both?')"
      guide="security.two-factor#use-a-security-key-instead-of-a-code"
    >{{ __('The app gives you a code to type, and a security key is something you touch instead, such as a USB key or the fingerprint reader of this device. Either one turns this on, and you can keep both. The recovery codes get you in if you lose them.') }}</x-help>
  </div>

  <x-panel :flush="true">
    @if ($viewModel->usesAuthenticatorApp())
      @include('app.settings.account.security._two-factor-on', ['viewModel' => $viewModel])
    @else
      @include('app.settings.account.security._two-factor-off')
    @endif

    @include('app.settings.account.security._security-keys', ['viewModel' => $viewModel])

    @if ($viewModel->usesTwoFactorAuthentication())
      @include('app.settings.account.security._recovery-codes', ['viewModel' => $viewModel])
    @endif
  </x-panel>
</div>