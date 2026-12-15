{{-- A bar showing how much of a whole is reached, with its value given to assistive technologies. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var int $value
  @var string $label
  @var string $role
--}}
@props([
  'value',
  'label',
  'role' => 'meter',
])

@php
  $width = max(0, min(100, (int) $value));
@endphp

<span
  role="{{ $role === 'progressbar' ? 'progressbar' : 'meter' }}"
  aria-valuemin="0"
  aria-valuemax="100"
  aria-valuenow="{{ $width }}"
  aria-label="{{ $label }}"
  {{ $attributes->class(['block h-1.5 w-full overflow-hidden rounded-full bg-hover']) }}
>
  <span class="block h-full rounded-full bg-ink/70" style="width: {{ $width }}%"></span>
</span>
