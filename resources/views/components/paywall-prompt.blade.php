{{-- Told at the ceiling of the free plan: what the ceiling is, and where full access is bought. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var string $message --}}
@props([
  'message',
])

<x-notice tone="warning" :title="__('You are at the ceiling of the free plan')" {{ $attributes }}>
  {{ $message }}

  <x-slot:action>
    <x-button.secondary :href="route('settings.billing.index')" size="small" data-turbo="true">{{ __('See the plans') }}</x-button.secondary>
  </x-slot:action>
</x-notice>
