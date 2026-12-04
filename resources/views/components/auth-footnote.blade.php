{{-- The line under a sign-in card that offers the other way in. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var string|null $href
  @var string|null $label
--}}
@props([
  'href' => null,
  'label' => null,
])

<x-box padding="p-4" {{ $attributes->class(['rounded-lg text-center text-sm text-body']) }}>
  {{ $slot }}

  @if ($href && $label)
    <x-link turbo :href="$href" class="font-semibold text-ink">{{ $label }}</x-link>
  @endif
</x-box>
