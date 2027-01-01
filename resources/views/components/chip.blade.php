{{-- A filter or a scope toggle: one of a short row of them, one of which is in force. --}}
{{--
  SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var string|null $href
  @var bool $selected
  @var string|null $icon
  @var string|int|null $count
--}}
@props([
  'href' => null,
  'selected' => false,
  'icon' => null,
  'count' => null,
])

@php
  $tag = $href ? 'a' : 'button';
@endphp

<{{ $tag }}
  @if ($href)
    href="{{ $href }}"
    @if ($selected) aria-current="true" @endif
  @else
    type="button"
    aria-pressed="{{ $selected ? 'true' : 'false' }}"
  @endif
  {{
    $attributes->class([
      'inline-flex h-8 cursor-pointer items-center gap-1.75 rounded-full border border-hairline bg-canvas px-3.25',
      'font-sans text-sm font-medium whitespace-nowrap text-body no-underline ',
      'transition duration-(--duration-fast) ease-out',
      'hover:bg-hover hover:text-ink active:pressed-overlay',
      'focus-ring',
      'aria-[current=true]:border-primary aria-[current=true]:bg-primary aria-[current=true]:text-on-primary',
      'aria-pressed:border-primary aria-pressed:bg-primary aria-pressed:text-on-primary',
    ])
  }}
>
  @if ($icon)
    <x-icon :name="$icon" :size="16" :stroke-width="1.5" />
  @endif

  {{ $slot }}

  @if ($count !== null)
    <span class="font-mono text-xs opacity-70">{{ $count }}</span>
  @endif
</{{ $tag }}>
