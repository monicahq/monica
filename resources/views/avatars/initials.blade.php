{{-- The picture of a contact without one: their initials on their colour, answered by the API. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var string $initials
  @var string $colour
--}}
<svg xmlns="http://www.w3.org/2000/svg" width="256" height="256" viewBox="0 0 256 256" role="img" aria-label="{{ $initials }}"><rect width="256" height="256" fill="{{ $colour }}"/><text x="128" y="128" dy=".35em" text-anchor="middle" font-family="system-ui, -apple-system, sans-serif" font-size="104" font-weight="700" fill="#ffffff">{{ $initials }}</text></svg>
