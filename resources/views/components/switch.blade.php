{{-- A setting that is on or off, flicked rather than ticked. Goes inside the label that names it. --}}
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
  $base = 'relative block shrink-0 rounded-full border transition-colors duration-(--duration-fast) after:absolute after:top-0.5 after:left-0.5 after:rounded-full after:shadow-control after:transition-transform after:duration-(--duration-fast) peer-focus-visible:ring-[3px] peer-focus-visible:ring-focus-ring/45 peer-disabled:opacity-50';

  $dimensions = match ($size) {
      'small' => 'h-5 w-9 after:size-4 peer-checked:after:translate-x-3.5',
      default => 'h-6 w-10 after:size-4.5 peer-checked:after:translate-x-4',
  };

  $colours = match ($tone) {
      'success' => 'border-transparent bg-muted after:bg-canvas peer-checked:bg-success',
      default => 'border-hairline-strong bg-sunken after:bg-canvas peer-checked:border-transparent peer-checked:bg-action-primary',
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
