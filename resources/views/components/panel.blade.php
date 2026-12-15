{{-- A bounded unit of content, with a header that names it and an optional mark beside the name. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var string|null $title
  @var string|null $titleId
  @var string|null $subtitle
  @var string|null $icon
  @var string|null $tint
  @var bool $wrap  true lets the action drop under the title on a narrow screen
  @var bool $flush
  @var bool $clip  false lets a menu inside unfold past the edge
  @var string $variant
  @var string $tone
  @var \Illuminate\View\ComponentSlot|null $action
  @var \Illuminate\View\ComponentSlot|null $footer
--}}
@props([
  'title' => null,
  'titleId' => null,
  'subtitle' => null,
  'icon' => null,
  'tint' => null,
  'wrap' => false,
  'flush' => false,
  'clip' => true,
  'variant' => 'default',
  'tone' => 'default',
])

@php
  $danger = $tone === 'danger';

  $surface = $variant === 'inset' ? 'bg-card' : 'bg-canvas';
  $edge = $danger ? 'border-error-edge' : 'border-hairline';
  $band = $danger ? 'border-error-edge bg-error-tint' : 'border-hairline';
  $mark = $danger ? 'border-transparent bg-error text-error-text' :($tint ?? 'border-hairline bg-card text-body');

  $align = $subtitle ? 'items-start' : 'items-center';
@endphp

<section {{ $attributes->class(['rounded-lg border shadow-panel', 'overflow-hidden' => $clip, $edge, $surface]) }}>
  @if ($title)
    <header @class(['flex min-h-12 gap-3 border-b px-4 py-3.5', 'flex-wrap' => $wrap, $align, $band])>
      @if ($icon)
        <span class="flex size-7 shrink-0 items-center justify-center rounded-md border {{ $mark }}">
          <x-icon :name="$icon" :size="15" :stroke-width="1.5" />
        </span>
      @endif

      <div class="min-w-0">
        <h2 @isset($titleId) id="{{ $titleId }}" @endisset class="text-card-title {{ $danger ? 'text-error' : 'text-ink' }}">{{ $title }}</h2>

        @if ($subtitle)
          <p class="mt-0.5 text-xs {{ $danger ? 'text-body' : 'text-muted' }}">{{ $subtitle }}</p>
        @endif
      </div>

      @isset($action)
        <div @class(['ms-auto flex items-center gap-2', 'max-sm:ms-0 max-sm:w-full' => $wrap])>{{ $action }}</div>
      @endisset
    </header>
  @endif

  <div @class(['p-4' => ! $flush])>
    {{ $slot }}
  </div>

  @isset($footer)
    <footer {{ $footer->attributes->class(['border-t border-hairline bg-card px-4 py-3 text-sm', 'rounded-b-lg' => ! $clip]) }}>{{ $footer }}</footer>
  @endisset
</section>
