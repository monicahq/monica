{{-- The dimmed page behind the open navigation drawer, which closes the drawer when pressed. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
<div
  x-cloak
  x-show="navOpen"
  x-transition.opacity.duration.150ms
  @click="navOpen = false"
  @keydown.escape.window="navOpen = false"
  class="fixed print:hidden inset-0 z-30 bg-scrim lg:hidden"
  aria-hidden="true"
></div>
