{{-- One tab in an <x-tabs> row or column. --}}
{{--
  SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var string|null $href
  @var bool $selected
  @var bool $action
  @var string|null $icon
  @var string|int|null $count
  @var string|null $countLabel
--}}
@props([
  'href' => null,
  'selected' => false,
  'action' => false,
  'icon' => null,
  'count' => null,
  'countLabel' => null,
])

@aware([
  'orientation' => 'horizontal',
])

@php
  $tag = $href ? 'a' : 'button';

  $base = match ($orientation) {
      'vertical' => 'group flex min-h-9 w-full cursor-pointer items-center gap-2.5 rounded-md px-2 py-1.5 '
        .'text-start font-sans text-nav text-body no-underline '
        .'transition duration-(--duration-fast) ease-out hover:bg-hover hover:text-ink active:pressed-overlay '
        .'focus-ring '
        .'aria-selected:bg-canvas aria-selected:font-medium aria-selected:text-ink aria-selected:shadow-nav-active',
      default => 'group flex h-9 flex-none cursor-pointer items-center gap-1.75 border-b-2 border-transparent px-2.5 '
        .'font-sans text-nav whitespace-nowrap text-muted no-underline '
        .'transition-colors duration-(--duration-fast) ease-out hover:text-ink active:text-ink active:pressed-overlay '
        .'focus-ring-inset '
        .'aria-selected:border-b-primary aria-selected:font-semibold aria-selected:text-ink',
  };

  $countPosition = $orientation === 'vertical' ? 'ms-auto' : '';
@endphp

<{{ $tag }}
  @if ($href)
    href="{{ $href }}"
  @else
    type="button"
  @endif
  @unless ($action)
    role="tab"
    aria-selected="{{ $selected ? 'true' : 'false' }}"
  @endunless
  {{ $attributes->class([$base]) }}
>
  @if ($icon)
    <x-icon :name="$icon" :size="$orientation === 'vertical' ? 16 : 15" :stroke-width="1.6" class="shrink-0" />
  @endif

  @if ($orientation === 'vertical')
    <span class="min-w-0 truncate">{{ $slot }}</span>
  @else
    {{ $slot }}
  @endif

  @if ($count !== null)
    <span
      class="{{ $countPosition }} flex h-4.75 min-w-4.75 items-center justify-center rounded-full px-1.25 text-2xs font-semibold text-muted group-aria-selected:bg-hover group-aria-selected:text-body"
      @if ($countLabel) title="{{ $countLabel }}" aria-hidden="true" @endif
    >{{ $count }}</span>

    @if ($countLabel)
      <span class="sr-only">{{ $countLabel }}</span>
    @endif
  @endif
</{{ $tag }}>
