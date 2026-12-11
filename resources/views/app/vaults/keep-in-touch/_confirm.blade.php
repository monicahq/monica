{{-- The question asked before a move to Not decided yet removes somebody's rhythm. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var string $targets --}}
<x-modal.warning
  :title="__('Stop keeping in touch?')"
  :confirm="__('Stop keeping in touch')"
  :cancel="__('Keep the rhythm')"
  method="put"
  x-bind:action="pending ? pending.url : ''"
  x-target.nofocus="{{ $targets }}"
  @submit="open = false"
>
  <x-slot:trigger>
    <span hidden @keep-in-touch-confirm.window="open = true"></span>
  </x-slot:trigger>

  <x-slot:fields>
    <input type="hidden" name="lane" value="{{ \App\Enums\KeepInTouchLaneEnum::Undecided->value }}" />
    <input type="hidden" name="query" x-bind:value="pending ? pending.query : ''" />
  </x-slot:fields>

  <p x-text="pending ? pending.warning : ''"></p>
</x-modal.warning>
