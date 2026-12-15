{{-- The passkeys row unfolded: what a passkey is, and the passkeys of this account. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Settings\Account\Security\SecurityViewModel $viewModel --}}
<div class="flex flex-col gap-3.5">
  <p class="text-sm text-pretty text-body">{{ __('A passkey is kept on your device and is unlocked by your fingerprint, your face or your device PIN. Nothing is typed, so nothing can be phished.') }}</p>

  <x-panel :flush="true">
    @include('app.settings.account.security._passkeys', ['viewModel' => $viewModel])
  </x-panel>
</div>