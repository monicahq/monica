{{-- The way back out of a screen, drawn in the top bar. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var string $href --}}
@props([
  'href',
])

<x-button.bar :href="$href" data-turbo="true" size="small" {{ $attributes }}>
  <x-icon name="chevron-right" :size="15" :stroke-width="1.7" class="rotate-180" />

  {{ $slot }}
</x-button.bar>
