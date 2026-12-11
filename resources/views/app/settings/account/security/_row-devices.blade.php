{{-- The devices row unfolded: every session, and the way to end all but this one, inside the group's box. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Settings\Account\Security\SecurityViewModel $viewModel --}}
@include('app.settings.account.security._sessions', ['viewModel' => $viewModel])

@if ($viewModel->canSignOutOtherDevices())
  <div class="border-t border-hairline px-4 py-3 text-sm">
    @include('app.settings.account.security._sign-out-other-devices')
  </div>
@endif
