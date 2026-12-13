{{-- What a column of links sits in: a drawer on a narrow window, holding focus while it is open. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var string $tag
  @var bool $productLink
  @var bool $showsFullAccessOffer
  @var \Illuminate\View\ComponentSlot|null $header
--}}
@props([
  'tag' => 'div',
  'productLink' => true,
  'showsFullAccessOffer' => false,
])

<{{ $tag }}
  id="main-nav"
  x-trap.noscroll.inert="navOpen"
  @resize.window.debounce="if (window.matchMedia('(min-width: 64rem)').matches) { navOpen = false }"
  :class="navOpen && 'max-lg:visible! max-lg:translate-x-0! max-lg:transition-[translate]!'"
  class="fixed print:hidden inset-y-0 start-0 z-40 flex w-62 flex-col border-e border-hairline bg-card transition-[translate,visibility] duration-(--duration-slow) ease-out max-lg:invisible max-lg:-translate-x-full max-lg:rtl:translate-x-full lg:static lg:h-full lg:w-auto lg:translate-x-0"
>
  <div @class(['flex items-center gap-2.5 pt-3.5 pb-2.5', 'px-3' => isset($header), 'px-4' => ! isset($header), 'lg:hidden' => ! $productLink && ! isset($header)])>
    @isset($header)
      {{ $header }}
    @elseif ($productLink)
      <x-product-link />
    @endif

    <button
      type="button"
      @click="navOpen = false"
      aria-label="{{ __('Close the menu') }}"
      class="-me-1 ms-auto flex size-8 shrink-0 cursor-pointer items-center justify-center rounded-md text-muted transition-colors duration-(--duration-fast) ease-out hover:bg-hover hover:text-ink focus-ring lg:hidden"
    >
      <x-icon name="close" :size="15" :stroke-width="1.5" />
    </button>
  </div>

  <div class="flex min-h-0 flex-1 flex-col overflow-y-auto">
    {{ $slot }}

    @if ($showsFullAccessOffer)
      <x-nav-drawer.full-access-offer />
    @endif
  </div>
</{{ $tag }}>
