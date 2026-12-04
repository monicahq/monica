{{-- The sentences after the action and the sign off, set quieter than the ones before it. --}}
{{--
  SPDX-FileCopyrightText: Taylor Otwell
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: MIT AND AGPL-3.0-or-later
--}}
<div class="email-closing">
{{ Illuminate\Mail\Markdown::parse($slot) }}
</div>
