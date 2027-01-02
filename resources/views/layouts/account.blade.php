{{-- The shell of the screens that stand outside any one vault. --}}
{{--
  SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var string|null $title
  @var \App\ViewModels\FullAccessOfferViewModel|null $fullAccessOffer
  @var \Illuminate\View\ComponentSlot|null $breadcrumb
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ \App\Helpers\AvailableLocales::direction(app()->getLocale()) }}">
  <head>
    @include('partials.meta', ['title' => $title ?? null])

    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>

  <body class="group/page bg-page font-sans text-body antialiased">
    <header class="sticky print:hidden top-0 z-5 flex h-14 items-center gap-2.5 border-b border-topbar-hairline bg-topbar/85 px-4 backdrop-blur-sm sm:px-6">
<x-product-link :size="28" />

      <div class="ms-auto">
        <x-bar-links :settings="false" />
      </div>
    </header>

    @if ($fullAccessOffer !== null)
      <x-full-access-offer :viewModel="$fullAccessOffer" />
    @endif

    @isset($breadcrumb)
      <div class="border-b border-hairline bg-canvas">
        <div class="mx-auto max-w-240 px-4 py-2.5 sm:px-6">
          {{ $breadcrumb }}
        </div>
      </div>
    @endisset

    <main
      id="main-content"
      tabindex="-1"
      @class([
        'mx-auto max-w-240 space-y-8 px-4 pb-22 focus:outline-none sm:px-6',
        'group-has-[[data-getting-started=minimized]]/page:pb-24 group-has-[[data-getting-started=expanded]]/page:pb-136 max-sm:group-has-[[data-getting-started=unset]]/page:pb-24 sm:group-has-[[data-getting-started=unset]]/page:pb-136',
        isset($breadcrumb) ? 'pt-7.5' : 'pt-14',
      ])
    >
      {{ $slot }}
    </main>

    <x-getting-started />

    <x-toaster />
  </body>
</html>
