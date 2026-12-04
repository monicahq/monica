{{-- A row of tabs sitting on a rule that runs the whole width. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
<div role="tablist" {{ $attributes->class(['flex items-end gap-0.5 overflow-x-auto [scrollbar-width:none] shadow-[inset_0_-1px_0_var(--color-hairline)]']) }}>
  {{ $slot }}
</div>
