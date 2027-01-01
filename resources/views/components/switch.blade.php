{{-- A setting that is on or off, flicked rather than ticked. Goes inside the label that names it. --}}
{{--
  SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var string $id
  @var string|null $name
  @var string $value
  @var bool $checked
  @var bool $disabled
  @var string $size
  @var string $tone
--}}
@props([
  'id',
  'name' => null,
  'value' => '1',
  'checked' => false,
  'disabled' => false,
  'size' => 'default',
  'tone' => 'primary',
])

@php
  $base = 'relative block shrink-0 rounded-full transition-colors duration-(--duration-fast) after:absolute after:top-0.5 after:start-0.5 after:rounded-full after:shadow-control after:transition-transform after:duration-(--duration-fast) peer-active:pressed-overlay peer-focus-visible:ring-[3px] peer-focus-visible:ring-focus-ring/45 peer-disabled:opacity-50';

  $dimensions = match ($size) {
      'small' => 'h-5 w-9 border-0 after:size-4 peer-checked:after:translate-x-4 rtl:peer-checked:after:-translate-x-4',
      default => 'h-6 w-10 border after:size-4.5 peer-checked:after:translate-x-4 rtl:peer-checked:after:-translate-x-4',
  };

  $colours = match ($tone) {
      'success' => 'bg-muted after:bg-canvas peer-checked:bg-success',
      default => 'border-hairline-strong bg-sunken after:bg-canvas peer-not-checked:peer-hover:border-muted-soft peer-checked:border-transparent peer-checked:bg-action-primary',
  };
@endphp

<input
  type="checkbox"
  role="switch"
  id="{{ $id }}"
  name="{{ $name ?? $id }}"
  value="{{ $value }}"
  @checked($checked)
  @disabled($disabled)
  {{ $attributes->class(['peer sr-only']) }}
/>

<span aria-hidden="true" class="{{ $base }} {{ $dimensions }} {{ $colours }}"></span>
