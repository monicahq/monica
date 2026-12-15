{{-- What somebody sees when they ask for something they are not allowed to do. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface $exception --}}
<x-error-page
  :title="__('Not allowed')"
  :heading="__('You’re not allowed to do this.')"
  :line="$exception->getMessage() ?: null"
>
  <x-button :href="url()->previous(route('home.index'))">{{ __('Go back') }}</x-button>
</x-error-page>
