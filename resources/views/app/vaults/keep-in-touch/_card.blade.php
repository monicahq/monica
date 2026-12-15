{{-- One person on the Keep in touch board: when you were last in touch, and where their rhythm stands. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var \App\ViewModels\Vaults\KeepInTouchCard $card
  @var \App\ViewModels\Vaults\KeepInTouchBoardViewModel $viewModel
  @var string $targets
--}}
@php
  $data = ['id' => $card->id(), 'lane' => $card->lane()->value, 'url' => $card->moveUrl(), 'warning' => $card->removalWarning()];
  $badge = $card->badge();
@endphp
<div
  draggable="true"
  @dragstart="start($event, @js($data))"
  @dragend="stop()"
  :class="dragging && dragging.id === {{ $card->id() }} && 'opacity-45'"
  class="flex cursor-grab flex-col gap-2 rounded-md border border-hairline bg-canvas p-2.5 shadow-panel transition-colors duration-(--duration-fast) hover:border-hairline-strong active:cursor-grabbing"
>
  <div class="flex items-center gap-2.5">
    <x-contact-avatar :name="$card->name()" :url="$card->avatarUrl()" :size="28" alt="" />

    <div class="flex min-w-0 flex-1 flex-col">
      <a href="{{ $card->url() }}" data-turbo="true" class="rounded-sm text-sm break-words font-semibold text-ink no-underline focus-ring">{{ $card->name() }}</a>
      <span class="text-xs text-muted">{{ $card->since() }}</span>
    </div>

    @include('app.vaults.keep-in-touch._move-menu', ['card' => $card, 'data' => $data, 'viewModel' => $viewModel, 'targets' => $targets])
  </div>

  @if ($badge)
    <div class="flex">
      <x-badge :tone="$badge['tone']">{{ $badge['label'] }}</x-badge>
    </div>
  @endif
</div>
