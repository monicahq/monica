{{-- The API keys row unfolded: what a key can do, and the keys of this account. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Settings\Account\Security\SecurityViewModel $viewModel --}}
<div class="flex flex-col gap-3.5">
  <p class="text-sm text-pretty text-body">{{ __('An API key lets a script or another system act as you, with exactly the access you have.') }}</p>

  <x-panel :flush="true">
    @include('app.settings.account.security._api-keys', ['viewModel' => $viewModel])
  </x-panel>
</div>