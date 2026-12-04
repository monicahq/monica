{{-- What somebody sees when a code is not asked for on top of their password. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
<x-row
  :title="__('Authenticator app')"
  :description="__('Ask for a code from your authenticator app every time you sign in, as well as your password. Any app works.')"
  icon="device"
>
  <x-slot:end>
    <x-button size="small" :href="route('settings.twoFactor.new')" data-turbo="true">{{ __('Turn it on') }}</x-button>
  </x-slot:end>
</x-row>
