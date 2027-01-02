{{-- The label of a form field. --}}
{{--
  SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var string|null $value
  @var bool $optional
  @var bool $required
--}}
@props([
  'value' => null,
  'optional' => false,
  'required' => false,
])

<label {{ $attributes->class(['flex items-baseline gap-1.5 text-label text-ink']) }}>
  {{ $value ?? $slot }}

  @if ($optional)
    <span class="text-xs leading-none text-muted">{{ __('optional') }}</span>
  @endif

  @if ($required)
    <span class="text-xs leading-none text-muted">{{ __('required') }}</span>
  @endif
</label>
