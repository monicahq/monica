{{-- The quiet line under the card: a small mark and the copyright. --}}
{{--
  SPDX-FileCopyrightText: Taylor Otwell
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: MIT AND AGPL-3.0-or-later
--}}
<tr>
<td class="email-footer">
<table cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td class="email-footer-mark">
<img class="email-mark-light" src="{{ asset('images/email/mark-light.png') }}" width="16" height="15" alt="">
<img class="email-mark-dark" src="{{ asset('images/email/mark-dark.png') }}" width="16" height="15" alt="">
</td>
<td>
{{ Illuminate\Mail\Markdown::parse($slot) }}
</td>
</tr>
</table>
</td>
</tr>
