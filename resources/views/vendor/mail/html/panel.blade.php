{{-- A sentence set apart in a sunken block, usually what to do if this was not you. --}}
{{--
  SPDX-FileCopyrightText: Taylor Otwell
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: MIT AND AGPL-3.0-or-later
--}}
<table class="email-panel-table" width="100%" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td class="email-panel-wrapper">
<table width="100%" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td class="email-panel">
{{ Illuminate\Mail\Markdown::parse($slot) }}
</td>
</tr>
</table>
</td>
</tr>
</table>
