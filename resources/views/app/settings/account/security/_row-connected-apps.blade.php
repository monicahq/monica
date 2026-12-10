{{-- The connected apps row unfolded: every app acting as you, and what they did. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Settings\Account\Security\SecurityViewModel $viewModel --}}
<div class="flex flex-col gap-3.5">
  <div class="flex items-start gap-1">
    <p class="text-sm text-pretty text-body">{{ $viewModel->connectionsDescription() }}</p>

    <x-help
      :label="__('Help about connected apps')"
      :title="__('What is a connected app?')"
      guide="security.assistants"
    >{{ $viewModel->connectionsHelp() }}</x-help>
  </div>

  @if ($viewModel->connectionsNotice() !== null)
    <x-notice tone="quiet">{{ $viewModel->connectionsNotice() }}</x-notice>
  @endif

  <x-panel :flush="true">
    @include('app.settings.account.security._connected-apps', ['viewModel' => $viewModel])
  </x-panel>

  <x-link :href="route('settings.integrationCalls.index')" class="text-sm">{{ __('View integration activity') }}</x-link>
</div>