{{-- The strip at the foot of the card holding the address to paste when the button does not work. --}}
{{--
  SPDX-FileCopyrightText: Taylor Otwell
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: MIT AND AGPL-3.0-or-later
--}}
<tr>
<td class="email-strip">
{{ Illuminate\Mail\Markdown::parse($slot) }}
</td>
</tr>
