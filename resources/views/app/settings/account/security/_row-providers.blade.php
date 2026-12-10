{{-- The outside providers row unfolded: each provider this instance offers. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Settings\Account\Security\SecurityViewModel $viewModel --}}
<x-panel :flush="true">
  @include('app.settings.account.security._sso', ['viewModel' => $viewModel])
</x-panel>