{{-- A numbered run of steps, counted by the browser so a step never carries its own number. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
<ol role="list" {{ $attributes->class('flex flex-col [counter-reset:step]') }}>
  {{ $slot }}
</ol>
