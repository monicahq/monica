{{-- The shell of every signed-in screen: the navigation column, and the screen beside it. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var string|null $title
  @var bool $wide
  @var bool $fullWidth
  @var \App\Models\Vault|null $searchVault
  @var \App\ViewModels\FullAccessOfferViewModel|null $fullAccessOffer
  @var \Illuminate\View\ComponentSlot $sidebar
  @var \Illuminate\View\ComponentSlot|null $breadcrumb
  @var \Illuminate\View\ComponentSlot|null $actions
  @var \Illuminate\View\ComponentSlot|null $banner
  @var \Illuminate\View\ComponentSlot|null $footer
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ \App\Helpers\AvailableLocales::direction(app()->getLocale()) }}">
  <head>
    @include('partials.meta', ['title' => $title ?? null])

    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>

  <body
    class="bg-page font-sans text-body antialiased"
    data-date-format="{{ $dateFormat }}"
    data-date-example="{{ $dateExample }}"
    data-date-invalid="{{ __('Enter a date such as :example.', ['example' => $dateExample]) }}"
  >
    <div
      x-data="{ navOpen: false }"
      @class(['grid h-dvh grid-cols-1 grid-rows-1 overflow-hidden print:block print:h-auto print:overflow-visible', 'lg:grid-cols-[248px_minmax(0,1fr)]' => isset($sidebar)])
    >
      @isset($sidebar)
        {{ $sidebar }}

        <x-nav-scrim />
      @endisset

      <main
        x-bind:class="navOpen && 'max-lg:overflow-hidden'"
        @class(['relative min-w-0 overflow-y-auto print:overflow-visible', 'flex flex-col' => isset($footer)])
      >
        <header class="flex shrink-0 flex-wrap items-center gap-x-2 gap-y-1.5 sm:gap-x-3.5 border-b border-topbar-hairline bg-topbar px-4 pt-2.5 pb-3 sm:px-6 lg:h-14 lg:flex-nowrap lg:py-0 print:hidden">
          <x-menu-button />

          @isset($breadcrumb)
            <div class="-m-1 min-w-0 overflow-hidden p-1 max-lg:order-last max-lg:basis-full">
              {{ $breadcrumb }}
            </div>
          @endisset

          <div class="ms-auto flex shrink-0 items-center gap-1 sm:gap-2.5">
            @if ($searchVault !== null)
              <form method="get" action="{{ route('search.index', $searchVault) }}" role="search" class="hidden md:block">
                <label for="shell-search" class="sr-only">{{ __('Search this vault') }}</label>
                <input
                  id="shell-search"
                  type="search"
                  name="query"
                  placeholder="{{ __('Search') }}"
                  class="h-8 w-56 rounded-md border border-hairline-strong bg-input px-3 text-sm text-ink placeholder:text-placeholder focus-ring-field"
                />
              </form>

              <a
                href="{{ route('search.index', $searchVault) }}#query"
                data-turbo="true"
                aria-label="{{ __('Search this vault') }}"
                class="flex size-9 items-center justify-center rounded-md text-muted hover:bg-hover hover:text-ink focus-ring md:hidden"
              >
                <x-icon name="search" :size="17" />
              </a>
            @endif

            @isset($actions)
              {{ $actions }}
            @endisset

            <x-bar-links :settings="false" />
          </div>
        </header>

        @if ($fullAccessOffer !== null)
          <x-full-access-offer :viewModel="$fullAccessOffer" />
        @endif

        @isset($banner)
          {{ $banner }}
        @endisset

        <div
          @class([
            'w-full px-4 pt-6 sm:px-6 sm:pt-7 print:max-w-none print:p-0',
            'mx-auto max-w-240 space-y-8' => ! $wide,
            'mx-auto flex w-full flex-col gap-4' => $wide,
            'max-w-350' => $wide && ! $fullWidth,
            'flex-1 pb-8' => isset($footer),
            'pb-6 sm:pb-7' => ! isset($footer) && $wide,
            'pb-14 sm:pb-18' => ! isset($footer) && ! $wide,
          ])
        >
          {{ $slot }}
        </div>

        @isset($footer)
          <footer class="sticky print:hidden bottom-0 z-5 shrink-0 border-t border-hairline bg-canvas">
            <div
              @class([
                'mx-auto flex flex-wrap items-center gap-4 px-4 py-3 sm:px-6',
                'max-w-240' => ! $wide,
                'w-full' => $wide,
                'max-w-350' => $wide && ! $fullWidth,
              ])
            >
              {{ $footer }}
            </div>
          </footer>
        @endisset
      </main>
    </div>

    <x-toaster />
  </body>
</html>
