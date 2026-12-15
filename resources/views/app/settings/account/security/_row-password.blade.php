{{-- The password row unfolded: change it, set one, or remove it. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Settings\Account\Security\SecurityViewModel $viewModel --}}
<div class="flex flex-col gap-3.5">
  <p class="text-sm text-pretty text-body">{{ __('Choose one you use nowhere else. Long beats complicated.') }}</p>

  @include('app.settings.account.security._change-password', ['viewModel' => $viewModel])

  @include('app.settings.account.security._remove-password', ['viewModel' => $viewModel])
</div>