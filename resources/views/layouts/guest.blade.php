{{-- The shell of every screen a visitor sees before they sign in. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var string|null $title
  @var bool $error
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ \App\Helpers\AvailableLocales::direction(app()->getLocale()) }}">
  <head>
    @include('partials.meta', ['title' => $title ?? null, 'error' => $error ?? false])

    <meta name="turbo-prefetch" content="false" />

    @if (config('turnstile.enabled'))
      <meta name="turbo-visit-control" content="reload" />
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>

  <body class="bg-page font-sans text-body antialiased">
    {{ $slot }}
  </body>
</html>
