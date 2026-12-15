{{-- The devices signed in to the account, the one in hand first. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Settings\Account\Security\SecurityViewModel $viewModel --}}
@php($sessions = $viewModel->sessions())

@if (! $sessions->canList())
  @include('app.settings.account.security._sessions-unavailable')
@else
  <div>
    @foreach ($sessions->sessions() as $session)
      @include('app.settings.account.security._session-row', ['session' => $session])
    @endforeach
  </div>
@endif
