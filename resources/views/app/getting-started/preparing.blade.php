{{-- Said in place of a form whose choices are still being written for a new account. --}}
{{--
  SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var string $retryUrl --}}
<x-account-layout :title="__('Almost ready')">
  <x-page-header
    :title="__('Almost ready')"
    :description="__('There is nothing to choose from here yet. Monica prepares it in the background right after you create your account, which usually takes less than a minute.')"
  />

  <div class="flex flex-wrap gap-2.5">
    <x-button :href="$retryUrl" data-turbo="true">{{ __('Try again') }}</x-button>
    <x-button.secondary :href="route('home.index')" data-turbo="true">{{ __('Back to the app') }}</x-button.secondary>
  </div>
</x-account-layout>
