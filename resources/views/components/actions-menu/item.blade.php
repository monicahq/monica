{{-- One line of an actions menu: an optional glyph, then what it does. --}}
{{--
  SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var string|null $href
  @var bool|null $checked
  @var bool $indented
  @var \Illuminate\View\ComponentSlot|null $icon
--}}
@props([
  'href' => null,
  'checked' => null,
  'indented' => false,
])

@php
  $tag = $href === null ? 'button' : 'a';
  $drivenByTurbo = $href !== null && ! $attributes->has('data-turbo') && $attributes->whereStartsWith('x-target')->isEmpty();
@endphp

<{{ $tag }}
  @if ($href !== null) href="{{ $href }}" @endif
  role="{{ $checked === null ? 'menuitem' : 'menuitemradio' }}"
  @if ($checked !== null) aria-checked="{{ $checked ? 'true' : 'false' }}" @endif
  @if ($drivenByTurbo) data-turbo="true" @endif
  {{ $attributes->merge($href === null ? ['type' => 'button'] : [])->class(['flex w-full cursor-pointer items-center gap-2.5 min-h-8 rounded-md pe-2.5 text-start font-sans text-base text-ink no-underline transition-colors hover:bg-hover active:pressed-overlay focus-ring-inset aria-disabled:pointer-events-none aria-disabled:text-muted', $indented ? 'ps-5.5' : 'ps-2.5']) }}
>
  @isset($icon)
    <span class="shrink-0">{{ $icon }}</span>
  @endisset

  {{ $slot }}
</{{ $tag }}>
