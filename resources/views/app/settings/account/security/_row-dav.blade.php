{{-- The contacts and calendar row unfolded: the address to give a phone or a computer. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Settings\Account\Security\SecurityViewModel $viewModel --}}
<div class="flex flex-col gap-3.5">
  <div class="flex items-start gap-1">
    <p class="text-sm text-pretty text-body">{{ __('Add this address to the contacts or calendar application of a phone or a computer, with your email address and one of your API keys as the password. Your account password will not work.') }}</p>

    <x-help
      :label="__('Help about contacts and calendar applications')"
      :title="__('What does this address sync?')"
      guide="integrations.overview#your-phone-and-computer-carddav-and-caldav"
    >{{ __('Each vault appears as an address book, and contacts sync in both directions. Each vault also offers a calendar of its recurring dates, such as birthdays, which is read only.') }}</x-help>
  </div>

  <x-panel :flush="true">
    @include('app.settings.account.security._dav-address', ['viewModel' => $viewModel])
  </x-panel>
</div>