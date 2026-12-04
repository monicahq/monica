{{-- What somebody sees when they repeat the same request too often in a short time. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
<x-error-page
  :title="__('Too many attempts')"
  :heading="__('That was too many attempts in a short time.')"
  :line="__('Wait a moment, then try again.')"
>
  <x-button :href="url()->previous(route('home.index'))">{{ __('Go back') }}</x-button>
</x-error-page>
